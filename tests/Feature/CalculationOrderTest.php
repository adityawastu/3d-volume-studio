<?php

namespace Tests\Feature;

use App\Models\Calculation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CalculationOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculating_price_opens_the_result_before_print_confirmation_in_history(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $calculation = $this->calculate();

        $this->get("/calculator/{$calculation->id}")
            ->assertOk()
            ->assertSeeTextInOrder(['Hasil Perhitungan', 'Download Quotation', 'Kembali ke Riwayat'])
            ->assertSee('href="'.url('/calculator').'"', false);

        $this->get('/calculator')
            ->assertOk()
            ->assertSee($calculation->reference_no)
            ->assertSeeTextInOrder(['Konfirmasi Print', 'Ya', 'Tidak']);

        $this->get('/orders')->assertOk()->assertDontSee($calculation->reference_no);
    }

    public function test_confirming_print_moves_only_that_calculation_into_orders(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $accepted = $this->calculate();
        $pending = $this->calculate();
        $this->freezeTime();

        $this->patch("/orders/{$accepted->id}/fix")->assertRedirect('/orders');
        $confirmedAt = $accepted->refresh()->fixed_at;

        $this->travel(1)->minutes();
        $this->patch("/orders/{$accepted->id}/fix")->assertRedirect('/orders');

        $this->assertNotNull($confirmedAt);
        $this->assertTrue($accepted->refresh()->fixed_at->equalTo($confirmedAt));
        $this->get('/orders')
            ->assertOk()
            ->assertSee($accepted->reference_no)
            ->assertDontSee($pending->reference_no);
        $this->get('/orders?q='.$pending->reference_no)
            ->assertOk()
            ->assertSee('Tidak ada order dengan referensi tersebut.');
        $this->get('/calculator')
            ->assertOk()
            ->assertSee($accepted->reference_no)
            ->assertSee('Dikonfirmasi');
    }

    public function test_declining_print_keeps_it_in_history_and_rejects_a_stale_confirmation(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $calculation = $this->calculate();

        $this->patch("/orders/{$calculation->id}/cancel")->assertRedirect('/calculator');
        $this->patch("/orders/{$calculation->id}/fix")
            ->assertRedirect('/calculator')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('calculations', [
            'id' => $calculation->id,
            'status' => 'cancelled',
            'fixed_at' => null,
        ]);
        $this->get('/calculator')
            ->assertOk()
            ->assertSee($calculation->reference_no)
            ->assertSee('Tidak Dicetak');
        $this->get('/orders')->assertOk()->assertDontSee($calculation->reference_no);
    }

    public function test_resubmitting_calculation_can_update_a_draft_and_keeps_the_confirmed_price(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $token = (string) Str::uuid();
        $calculation = $this->calculate($token, 50);
        $this->calculate($token, 75);
        $this->assertDatabaseHas('calculations', ['id' => $calculation->id, 'weight' => 75]);

        $this->patch("/orders/{$calculation->id}/fix")->assertRedirect('/orders');
        $this->patch("/orders/{$calculation->id}/cancel")->assertSessionHas('error');
        $this->post('/calculator', [
            'submission_token' => $token,
            'weight' => 120,
            'hours' => 0,
            'minutes' => 30,
        ])->assertRedirect('/calculator')->assertSessionHas('error');

        $this->assertDatabaseCount('calculations', 1);
        $this->assertDatabaseHas('calculations', ['id' => $calculation->id, 'status' => 'fixed', 'weight' => 75]);
    }

    public function test_a_legacy_calculation_can_be_viewed_and_confirmed(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $calculation = $this->calculate();
        $calculation->update(['submission_token' => null]);

        $this->get("/calculator/{$calculation->id}")
            ->assertOk()
            ->assertSee('Download Quotation')
            ->assertDontSee('id="calculate-button"', false);

        $this->patch("/orders/{$calculation->id}/fix")->assertRedirect('/orders');
        $this->get('/orders')->assertOk()->assertSee($calculation->reference_no);
    }

    public function test_confirmed_order_starts_queued_and_its_print_status_can_be_updated(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $calculation = $this->calculate();
        $this->patch("/orders/{$calculation->id}/fix")->assertRedirect('/orders');

        $this->assertSame('queued', $calculation->refresh()->print_status);
        $confirmedAt = $calculation->fixed_at;
        $this->get('/orders')
            ->assertOk()
            ->assertSeeTextInOrder(['Print Status', 'Queued', 'In Progress', 'Completed'])
            ->assertSeeInOrder(['value="queued"', 'aria-pressed="true"'], false);

        $url = "/orders/{$calculation->id}/print-status";
        $this->patch($url, ['print_status' => 'in_progress'])->assertRedirect('/orders');
        $this->assertSame('in_progress', $calculation->refresh()->print_status);

        $filteredOrders = '/orders?q='.$calculation->reference_no;
        $this->from($filteredOrders)->patch($url, ['print_status' => 'completed'])
            ->assertRedirect($filteredOrders)
            ->assertSessionHas('success');

        $this->assertSame('completed', $calculation->refresh()->print_status);
        $this->assertTrue($calculation->fixed_at->equalTo($confirmedAt));
        $this->get($filteredOrders)->assertOk()
            ->assertSeeInOrder(['value="completed"', 'aria-pressed="true"'], false);

        $this->patch($url, ['print_status' => 'queued'])->assertRedirect();
        $this->assertSame('queued', $calculation->refresh()->print_status);
    }

    public function test_print_status_cannot_be_changed_for_unconfirmed_calculations(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $calculation = $this->calculate();
        $url = "/orders/{$calculation->id}/print-status";

        $this->patch($url, ['print_status' => 'completed'])->assertNotFound();
        $this->patch("/orders/{$calculation->id}/cancel")->assertRedirect('/calculator');
        $this->patch($url, ['print_status' => 'completed'])->assertNotFound();

        $this->assertDatabaseHas('calculations', [
            'id' => $calculation->id,
            'status' => 'cancelled',
            'print_status' => 'queued',
        ]);
    }

    public function test_invalid_print_status_is_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $calculation = $this->calculate();
        $this->patch("/orders/{$calculation->id}/fix")->assertRedirect('/orders');

        $this->from('/orders')->patch("/orders/{$calculation->id}/print-status", ['print_status' => 'invalid'])
            ->assertRedirect('/orders')
            ->assertSessionHasErrors('print_status');

        $this->assertSame('queued', $calculation->refresh()->print_status);
    }

    private function calculate(?string $token = null, int $weight = 50): Calculation
    {
        $token ??= (string) Str::uuid();

        $response = $this->post('/calculator', [
            'submission_token' => $token,
            'weight' => $weight,
            'hours' => 0,
            'minutes' => 30,
        ]);

        $calculation = Calculation::where('submission_token', $token)->firstOrFail();
        $response->assertRedirect("/calculator/{$calculation->id}");

        return $calculation;
    }
}
