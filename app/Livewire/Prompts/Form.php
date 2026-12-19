<?php

namespace App\Livewire\Prompts;

use App\Models\PromptTemplate;
use Livewire\Component;

class Form extends Component
{
    public ?int $templateId = null;

    public string $name = '';

    public string $description = '';

    public string $category = 'General';

    public bool $isActive = true;

    public string $systemPrompt = '';

    public string $userPrompt = '';

    public array $variables = [];
    
    public function mount(?PromptTemplate $template = null): void
    {
        if (!$template?->exists){
            return;
        }

        $this->templateId = $template->id;
        $this->name = $template->name;
        $this->description = $template->description ?? '';
        $this->category = $template->category;
        $this->isActive = $template->is_active;

        $version = $template->activeVersion;

        if ($version) {
            $this->systemPrompt = $version->system_prompt ?? '';
            $this->userPrompt = $version->user_prompt;
            $this->variables = $version->variables ?? [];
        }
    }

    public function rules(){
        return;
    }
    public function render()
    {
        return view('livewire.prompts.form');
    }
}
