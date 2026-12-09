<?php

namespace App\Services\AI\Prompt;

use App\Models\PromptTemplate;
use App\Models\PromptVersion;
use Illuminate\Support\Facades\DB;

class PromptVersionManager
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createVersion(PromptTemplate $template, array $data): PromptVersion
    {
        return DB::transaction(function () use ($template, $data) {
            $nextVersionNumber = ($template->versions()->max('version_number') ?? 0) + 1;
            $version = $template->versions()->create([
                'version_number' => $nextVersionNumber,
                'system_prompt' => $data['system_prompt'] ?? null,
                'user_prompt' => $data['user_prompt'] ?? null,
                'variables' => $data['variables'] ?? [],
                'is_active' => true
            ]);
            return $version;

        });
    }

    public function activate(PromptTemplate $template, PromptVersion $version): bool
    {
        if ($version->prompt_template_id !== $template->id) {
            throw new \InvalidArgumentException(
                'This version does not belong to the selected template.'
            );
        }
        return DB::transaction(function () use ($template, $version) {
            // Deactivate all other versions
            $template->versions()->where('id', '!=', $version->id)->update(['is_active' => false]);
            // Activate the selected version
            return $version->update(['is_active' => true]);
        });
    }
}
