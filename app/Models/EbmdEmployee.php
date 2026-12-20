<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EbmdEmployee extends Model
{
    protected $fillable = [
        'employee_number',
        'name',
        'position',
        'email',
        'phone',
        'room_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(EbmdRoom::class, 'room_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(EbmdLoan::class, 'employee_id');
    }

    public function assetResponsibilities(): HasMany
    {
        return $this->hasMany(EbmdAssetResponsibility::class, 'employee_id');
    }
}
