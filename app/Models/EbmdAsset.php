<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EbmdAsset extends Model
{
    protected $fillable = [
        'name',
        'asset_code',
        'category',
        'location',
        'tax_due_date',
    ];

    protected function casts(): array
    {
        return [
            'tax_due_date' => 'date',
        ];
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(EbmdMaintenance::class, 'asset_id');
    }
}
