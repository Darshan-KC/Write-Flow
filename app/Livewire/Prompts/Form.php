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
    }

    public function rules(){
        return;
    }
    public function render()
    {
        return view('livewire.prompts.form');
    }
}
