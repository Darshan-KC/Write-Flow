<?php

namespace App\Services\AI\Prompt;

class PromptRenderer
{
    public function render(string $prompt, array $values): string
    {
        return preg_replace_callback(
            '/\{\{\s*([a-zA-Z][a-zA-Z0-9_]*)\s*\}\}/',
            function ($matches) use ($values) {
                $variableName = $matches[1];

                return (string) ($values[$variableName] ?? '');
            },
            $prompt
        );
    }
}
