<?php

namespace App\Services;

use App\Models\EbmdActivity;
use Illuminate\Database\Eloquent\Model;

class EbmdActivityLogger
{
    public function record(string $action, string $description, ?Model $subject = null, array $metadata = []): EbmdActivity
    {
        return EbmdActivity::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'metadata' => $metadata === [] ? null : $metadata,
        ]);
    }
}
