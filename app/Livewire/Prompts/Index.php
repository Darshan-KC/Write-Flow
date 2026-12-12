<?php

namespace App\Livewire\Prompts;

use App\Models\PromptTemplate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $category = '';
    public function render()
    {
        $templates = PromptTemplate::query()
            ->withCount('versions')
            ->when($this->search, function ($query) {
                $query->where(function($query){
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%')
                        ->orWhere('category', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->category, function ($query) {
                $query->where('category', $this->category);
            })
            ->latest()
            ->paginate(10);

        $categories = PromptTemplate::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        return view('livewire.prompts.index', [
            'templates' => $templates,
            'categories' => $categories,
        ]);
    }
}
