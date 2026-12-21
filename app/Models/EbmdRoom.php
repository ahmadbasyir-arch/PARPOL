<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EbmdRoom extends Model
{
    protected $fillable = [
        'code',
        'name',
        'building',
        'floor',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function employees(): HasMany
    {
        return $this->hasMany(EbmdEmployee::class, 'room_id');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(EbmdAsset::class, 'room_id');
    }

    public function kirInspections(): HasMany
    {
        return $this->hasMany(EbmdKirInspection::class, 'room_id');
    }
}
