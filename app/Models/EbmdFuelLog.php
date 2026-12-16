<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EbmdFuelLog extends Model
{
    protected $fillable = [
        'asset_id',
        'filled_at',
        'fuel_type',
        'liters',
        'cost',
        'bku_number',
        'receipt_number',
        'receipt_path',
        'payment_status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'filled_at' => 'date',
            'paid_at' => 'date',
            'liters' => 'decimal:2',
            'cost' => 'decimal:2',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(EbmdAsset::class, 'asset_id');
    }
}
