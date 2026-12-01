<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'description',
    ];

    /**
     * Cache key for all settings.
     */
    public const CACHE_KEY = 'app_settings';

    /**
     * Kategori pengeluaran default.
     */
    public const DEFAULT_EXPENSE_CATEGORIES = [
        'Material',
        'Packaging',
        'Marketing',
        'Refund',
        'Peralatan',
        'Finishing',
        'Operasional',
        'Lainnya',
    ];

    /**
     * Metode pembayaran & rekening pemasukan default.
     */
    public const DEFAULT_PAYMENT_METHODS = [
        'BCA',
        'Mandiri',
        'QRIS',
        'Tunai',
        'Transfer',
        'Lainnya',
    ];

    /**
     * Ambil seluruh settingan dalam bentuk pure array dari cache.
     * Mencegah issue __PHP_Incomplete_Class saat serialisasi cache.
     *
     * @return array<string, array{value: ?string, type: string, group: string}>
     */
    public static function allCached(): array
    {
        $cached = Cache::get(self::CACHE_KEY);

        // Jika cache corrupt, incomplete class, atau bukan array, ambil ulang dari database
        if (! is_array($cached)) {
            $cached = static::query()
                ->get(['key', 'value', 'type', 'group'])
                ->keyBy('key')
                ->map(fn ($item) => [
                    'value' => $item->value,
                    'type' => $item->type ?? 'string',
                    'group' => $item->group ?? 'general',
                ])
                ->all();

            Cache::forever(self::CACHE_KEY, $cached);
        }

        return $cached;
    }

    /**
     * Get a setting value by its key.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::allCached();

        if (! isset($settings[$key])) {
            return $default;
        }

        return static::castValue($settings[$key]['value'], $settings[$key]['type']);
    }

    /**
     * Set / update a setting value.
     */
    public static function set(
        string $key,
        mixed $value,
        string $group = 'general',
        ?string $type = null,
        ?string $description = null
    ): self {
        $type = $type ?? static::detectType($value);
        $storedValue = is_array($value) || is_object($value) ? json_encode($value) : (string) $value;

        $setting = static::updateOrCreate(
            ['key' => $key],
            array_filter([
                'value' => $storedValue,
                'group' => $group,
                'type' => $type,
                'description' => $description,
            ], fn ($val) => $val !== null)
        );

        Cache::forget(self::CACHE_KEY);

        return $setting;
    }

    /**
     * Get all settings in a specific group as key => value array.
     */
    public static function getGroup(string $group): array
    {
        $settings = static::allCached();
        $result = [];

        foreach ($settings as $key => $item) {
            if (($item['group'] ?? null) === $group) {
                $result[$key] = static::castValue($item['value'], $item['type']);
            }
        }

        return $result;
    }

    /**
     * Clear settings cache.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Ambil daftar kategori pengeluaran dinamis dari settings.
     *
     * @return array<int, string>
     */
    public static function getExpenseCategories(): array
    {
        $categories = static::get('finance_expense_categories');

        if (is_array($categories) && count($categories) > 0) {
            return array_values(array_filter(array_map('trim', $categories)));
        }

        return self::DEFAULT_EXPENSE_CATEGORIES;
    }

    /**
     * Ambil daftar metode pembayaran dinamis dari settings.
     *
     * @return array<int, string>
     */
    public static function getPaymentMethods(): array
    {
        $methods = static::get('finance_payment_methods');

        if (is_array($methods) && count($methods) > 0) {
            return array_values(array_filter(array_map('trim', $methods)));
        }

        return self::DEFAULT_PAYMENT_METHODS;
    }

    /**
     * Detect data type from value.
     */
    protected static function detectType(mixed $value): string
    {
        if (is_int($value)) {
            return 'integer';
        }
        if (is_float($value)) {
            return 'float';
        }
        if (is_bool($value)) {
            return 'boolean';
        }
        if (is_array($value) || is_object($value)) {
            return 'json';
        }

        return 'string';
    }

    /**
     * Cast string value from DB to appropriate PHP type.
     */
    protected static function castValue(?string $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'integer', 'int' => (int) $value,
            'float', 'decimal', 'numeric' => (float) $value,
            'boolean', 'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'json', 'array' => json_decode($value, true),
            default => $value,
        };
    }
}
