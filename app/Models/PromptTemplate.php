<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'description', 'category', 'is_active'])]
class PromptTemplate extends Model
{
    public function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
