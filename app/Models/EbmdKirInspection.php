<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EbmdKirInspection extends Model
{
    protected $fillable = [
        'document_number',
        'room_id',
        'inspected_by',
        'inspection_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'inspection_date' => 'date',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(EbmdRoom::class, 'room_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(EbmdKirInspectionItem::class, 'inspection_id');
    }
}
