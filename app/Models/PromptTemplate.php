<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Prompts\Prompt;

#[Fillable(['name', 'slug', 'description', 'category', 'is_active'])]
class PromptTemplate extends Model
{
    public function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function versions(): HasMany
    {
        return $this->hasMany(PromptVersion::class, 'prompt_template_id', 'id');
    }

    public function activeVersion(): ?PromptVersion
    {
        return $this->versions()->where('is_active', true)->first();
    }
}
