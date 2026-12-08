<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use App\Models\Setting;
use App\TablePagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CalculatorController extends Controller
{
    public function index(): View
    {
        $calculations = Calculation::latest('id')->paginate(TablePagination::PER_PAGE);
        $shopeeUnitPrice = (float) Setting::get('calculator_shopee_unit_price', 600);

        return view('calculator.index', compact('calculations', 'shopeeUnitPrice'));
    }

    public function create(Request $request): View
    {
        $previousToken = $request->old('submission_token');

        return view('calculator.create', [
            'submissionToken' => is_string($previousToken) && Str::isUuid($previousToken) ? $previousToken : (string) Str::uuid(),
            'canRecalculate' => true,
        ]);
    }

    public function show(Calculation $calculation): View
    {
        return view('calculator.create', [
            'calculation' => $calculation,
            'submissionToken' => $calculation->submission_token,
            'canRecalculate' => $calculation->submission_token !== null && $calculation->status === Calculation::STATUS_PENDING,
            'weight' => (float) $calculation->weight,
            'hours' => $calculation->hours,
            'minutes' => $calculation->minutes,
            'totalMinutes' => $calculation->total_minutes,
            'ratio' => (float) $calculation->ratio,
            'method' => $calculation->method,
            'basePrice' => (float) $calculation->base_price,
            'fee' => (float) $calculation->fee,
            'fixedCost' => (float) $calculation->fixed_cost,
            'pricePerItem' => (float) $calculation->price_per_item,
            'totalPrice' => (float) $calculation->total_price,
            'shopeeUnitPrice' => (float) Setting::get('calculator_shopee_unit_price', 600),
            'ratioLimit' => (float) Setting::get('calculator_ratio_limit', 2.5),
            'pricePerGram' => (float) Setting::get('calculator_price_per_gram', 600),
            'pricePerHour' => (float) Setting::get('calculator_price_per_hour', 25000),
        ]);
    }

    public function calculate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'submission_token' => ['required', 'uuid'],
            'weight' => ['required', 'numeric', 'min:0.01'],
            'hours' => ['required', 'integer', 'min:0'],
            'minutes' => ['required', 'integer', 'min:0', 'max:59'],
            // 'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $pricePerGram = (float) Setting::get('calculator_price_per_gram', 600);
        $pricePerHour = (float) Setting::get('calculator_price_per_hour', 25000);
        $feePercentage = (float) Setting::get('calculator_fee_percentage', 8.25);
        $fixedCost = (float) Setting::get('calculator_fixed_cost', 3750);
        $ratioLimit = (float) Setting::get('calculator_ratio_limit', 2.5);
        $weight = (float) $validated['weight'];
        $hours = (int) $validated['hours'];
        $minutes = (int) $validated['minutes'];

        $totalMinutes = ($hours * 60) + $minutes;
        $ratio = $totalMinutes / $weight;

        if ($ratio < $ratioLimit) {
            $method = 'Harga per Gram';
            $basePrice = $weight * $pricePerGram;
        } else {
            $method = 'Harga Berdasarkan Waktu';
            $basePrice = ($totalMinutes / 60) * $pricePerHour;
        }

        $fee = $basePrice * ($feePercentage / 100);
        $pricePerItem = round($basePrice + $fee + $fixedCost);
        // $totalPrice = $pricePerItem * $quantity;
        $totalPrice = $pricePerItem;

        $data = [
            'weight' => $weight,
            'hours' => $hours,
            'minutes' => $minutes,
            'total_minutes' => $totalMinutes,
            'ratio' => $ratio,
            'method' => $method,
            'base_price' => $basePrice,
            'fee' => $fee,
            'fixed_cost' => $fixedCost,
            'price_per_item' => $pricePerItem,
            // 'quantity' => $quantity,
            'total_price' => $totalPrice,
        ];

        $submissionToken = $validated['submission_token'];
        $calculation = DB::transaction(function () use ($data, $submissionToken): Calculation {
            $calculation = Calculation::query()->createOrFirst(
                ['submission_token' => $submissionToken],
                $data + ['reference_no' => 'ORD-'.Str::uuid(), 'status' => Calculation::STATUS_PENDING],
            );

            if ($calculation->wasRecentlyCreated) {
                $reference = 'ORD-'.$calculation->created_at->format('Ymd').'-'.str_pad((string) $calculation->id, 4, '0', STR_PAD_LEFT);
                $calculation->update(['reference_no' => $reference]);

                return $calculation;
            }

            Calculation::query()->whereKey($calculation->id)
                ->where('status', Calculation::STATUS_PENDING)
                ->update($data);

            return $calculation->refresh();
        }, attempts: 3);

        if ($calculation->status !== Calculation::STATUS_PENDING) {
            return redirect()->route('calculator.index')->with('error', 'Keputusan cetak sudah disimpan. Buat perhitungan baru untuk mengubah harga.');
        }

        return redirect()->route('calculator.show', $calculation);
    }
}
