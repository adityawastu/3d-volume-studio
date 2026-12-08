<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    public const SOURCE_SHOPEE = 'shopee';

    public const SOURCE_BANK_TRANSFER = 'transfer_bank';

    public const SOURCE_LEGACY_MANUAL = 'manual';

    public const ENTRY_SOURCES = [
        self::SOURCE_SHOPEE => 'Shopee',
        self::SOURCE_BANK_TRANSFER => 'Transfer Bank',
    ];

    public const SOURCE_LABELS = [
        ...self::ENTRY_SOURCES,
        self::SOURCE_LEGACY_MANUAL => 'Manual (Data Lama)',
    ];

    protected $fillable = [
        'income_date',
        'amount',
        'source',
        'notes',
    ];

    protected $casts = [
        'income_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function sourceLabel(): string
    {
        return self::SOURCE_LABELS[$this->source] ?? $this->source;
    }
}
