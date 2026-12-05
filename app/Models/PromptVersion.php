<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
        'prompt_template_id',
        'version_number',
        'system_prompt',
        'user_prompt',
        'variables',
        'is_active',
    ])]
class PromptVersion extends Model
{
    public function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'variables' => 'array',
        ];
    }

    public function promptTemplate(): BelongsTo
    {
        return $this->belongsTo(PromptTemplate::class, 'prompt_template_id', 'id');
    }

    public function activePromptTemplate(): ?PromptTemplate
    {
        return $this->promptTemplate()->where('is_active', true)->first();
    }
}
