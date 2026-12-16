<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EbmdBkuTransaction extends Model
{
    protected $fillable = [
        'bku_number',
        'transaction_date',
        'description',
        'expense_category',
        'asset_id',
        'amount',
        'receipt_number',
        'receipt_path',
        'payment_status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'paid_at' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(EbmdAsset::class, 'asset_id');
    }
}
