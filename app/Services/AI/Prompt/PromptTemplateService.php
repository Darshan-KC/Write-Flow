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
        // return new PromptTemplate($data);
        return DB::transaction(function () use ($data){
            $template = PromptTemplate::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'description' => $data['description'] ?? null,
                'category' => $data['category'] ?? 'General',
                'is_active' => true
            ]);

            $template->versions()->create([
                'version_number' => 1,
                'system_prompt' => $data['system_prompt'] ?? null,
                'user_prompt' => $data['user_prompt'] ?? null,
                'variables' => $data['variables'] ?? [],
                'is_active' => true
            ]);

            return $template;
        });
    }

    public function update(PromptTemplate $template, array $data): PromptTemplate
    {
        $template->update([
            'name' => $data['name'] ?? $template->name,
            'slug' => Str::slug($data['name'] ?? $template->name),
            'description' => $data['description'] ?? $template->description,
            'category' => $data['category'] ?? $template->category,
        ]);
        return $template->refresh();
    }

    public function delete(PromptTemplate $template): bool
    {
        return DB::transaction(function () use ($template) {
            $template->versions()->delete();
            return $template->delete();
        });
    }
}
