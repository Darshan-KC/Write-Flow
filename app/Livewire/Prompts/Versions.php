<?php

namespace App\Livewire\Prompts;

use App\Models\PromptTemplate;
use App\Services\AI\Prompt\PromptVersionManager;
use Livewire\Component;

class Versions extends Component
{
    public PromptTemplate $template;

    public function mount(PromptTemplate $template): void
    {
        $this->template = $template;
    }

    public function activateVersion(
        int $versionId,
        PromptVersionManager $versionManager
    ): void {
        // Only allow a version belonging to this template.
        $version = $this->template
            ->versions()
            ->findOrFail($versionId);

        $versionManager->activate($this->template, $version);

        session()->flash(
            'success',
            "Version {$version->version_number} is now active."
        );
    }

    public function render()
    {
        $versions = $this->template
            ->versions()
            ->orderByDesc('version_number')
            ->get();

        return view('livewire.prompts.versions', [
            'versions' => $versions,
        ]);
    }
}
