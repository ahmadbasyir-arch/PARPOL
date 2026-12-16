<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EbmdVehicleTax extends Model
{
    protected $fillable = [
        'asset_id',
        'tax_type',
        'due_date',
        'paid_at',
        'amount',
        'bku_number',
        'receipt_number',
        'receipt_path',
        'payment_status',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_at' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(EbmdAsset::class, 'asset_id');
    }
}
