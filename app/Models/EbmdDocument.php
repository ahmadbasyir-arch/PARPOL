<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EbmdDocument extends Model
{
    protected $fillable = [
        'asset_id',
        'loan_id',
        'uploaded_by',
        'title',
        'document_type',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(EbmdAsset::class, 'asset_id');
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(EbmdLoan::class, 'loan_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
