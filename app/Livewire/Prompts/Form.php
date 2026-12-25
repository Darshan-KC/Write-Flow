<?php

namespace App\Livewire\Prompts;

use App\Models\PromptTemplate;
use App\Services\AI\Prompt\PromptTemplateService;
use App\Services\AI\Prompt\PromptVersionManager;
use Illuminate\Validation\Rule;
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

    public function addVariable(): void
    {
        $this->variables[] = [
            'name' => '',
            'label' => '',
            'type' => 'text',
            'required' => true,
            'default' => null,
            'options' => [],
        ];
    }

    public function removeVariable(int $index): void
    {
        if (isset($this->variables[$index])) {
            unset($this->variables[$index]);

            $this->variables = array_values($this->variables);
        }
    }

    public function addOption(int $index): void
    {
        if (!isset($this->variables[$index])) {
            return;
        }

        $this->variables[$index]['options'][] = '';
    }

    public function removeOption(int $index, int $optionIndex): void
    {
        if (!isset($this->variables[$index]['options'][$optionIndex])) {
            return;
        }

        unset($this->variables[$index]['options'][$optionIndex]);

        $this->variables[$index]['options'] =
            array_values($this->variables[$index]['options']);
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'string', 'max:100'],
            'isActive' => ['boolean'],

            'systemPrompt' => ['nullable', 'string'],
            'userPrompt' => ['required', 'string'],

            'variables' => ['array'],
            'variables.*.name' => [
                'required',
                'string',
                'regex:/^[a-zA-Z][a-zA-Z0-9_]*$/',
                'distinct',
            ],
            'variables.*.label' => ['required', 'string', 'max:100'],
            'variables.*.type' => [
                'required',
                Rule::in(['text', 'textarea', 'select']),
            ],
            'variables.*.required' => ['boolean'],
            'variables.*.default' => ['nullable', 'string', 'max:2000'],
            'variables.*.options' => ['array'],
            'variables.*.options.*' => ['required', 'string', 'max:100'],
        ];
    }

    public function save(PromptTemplateService $promptTemplateService, PromptVersionManager $versionManager)
    {
        $validated = $this->validate();

        foreach($validated['variables'] as $index => $variable ){
            if($variable['type'] === 'select'){
                $this->validate([
                    "variables.$index.options" => [
                        'required',
                        'array',
                        'min:1'
                    ],
                ]);
            }
        }

        $data = [
            'name' => $validated['name'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'is_active' => $validated['isActive'],
        ];

        $promptData = [
            'system_prompt' => $validated['systemPrompt'],
            'user_prompt' => $validated['userPrompt'],
            'variables' => $validated['variables'],
        ];

        if ($this->templateId) {
            $template = PromptTemplate::findOrFail($this->templateId);

            $templateService->update($template, $data);

            $currentVersion = $template->activeVersion;

            $hasPromptChanged = !$currentVersion
                || $currentVersion->system_prompt !== $promptData['system_prompt']
                || $currentVersion->user_prompt !== $promptData['user_prompt']
                || $currentVersion->variables !== $promptData['variables'];

            if ($hasPromptChanged) {
                $newVersion = $versionManager->createVersion(
                    $template,
                    $promptData
                );

                $versionManager->activate($template, $newVersion);
            }

            session()->flash('success', 'Prompt template updated successfully.');
        } else {
            $template = $templateService->create($data, $promptData);

            session()->flash('success', 'Prompt template created successfully.');
        }

        return $this->redirectRoute('prompts.index');
    }
    public function render()
    {
        return view('livewire.prompts.form');
    }
}
