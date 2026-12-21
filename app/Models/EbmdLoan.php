<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EbmdLoan extends Model
{
    protected $fillable = [
        'employee_id',
        'asset_id',
        'recorded_by',
        'borrowed_at',
        'due_at',
        'returned_at',
        'purpose',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date',
            'due_at' => 'date',
            'returned_at' => 'date',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(EbmdEmployee::class, 'employee_id');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(EbmdAsset::class, 'asset_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(EbmdDocument::class, 'loan_id');
    }
}
