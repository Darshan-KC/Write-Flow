<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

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
}
