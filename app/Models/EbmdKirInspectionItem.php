<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EbmdKirInspectionItem extends Model
{
    protected $fillable = [
        'inspection_id',
        'asset_id',
        'asset_code',
        'asset_name',
        'brand',
        'register_number',
        'condition_before',
        'is_checked',
        'is_found',
        'condition_after',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_checked' => 'boolean',
            'is_found' => 'boolean',
        ];
    }

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(EbmdKirInspection::class, 'inspection_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(EbmdAsset::class, 'asset_id');
    }
}
