<?php

namespace App\Services\AI\Prompt;

use App\Models\PromptTemplate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PromptTemplateService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function create(array $data): PromptTemplate
    {
        // Logic will return letter;
        return new PromptTemplate($data);
    }
}
