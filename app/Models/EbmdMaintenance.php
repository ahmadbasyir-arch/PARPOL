<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EbmdMaintenance extends Model
{
    protected $fillable = [
        'asset_id',
        'item_name',
        'reporter_name',
        'reporter_phone',
        'description',
        'reported_at',
        'status',
        'cost',
        'payment_status',
        'paid_at',
        'service_type',
        'complaint',
        'action_taken',
        'technician',
        'bku_number',
        'receipt_number',
        'receipt_path',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'date',
            'paid_at' => 'date',
            'cost' => 'decimal:2',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(EbmdAsset::class, 'asset_id');
    }

    public function getAssetNameAttribute(): string
    {
        return $this->asset?->name ?? $this->item_name ?? 'Aset tidak disebutkan';
    }
}
