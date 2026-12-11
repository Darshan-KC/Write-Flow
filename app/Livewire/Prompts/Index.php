<?php

namespace App\Livewire\Prompts;

use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $category = '';
    public function render()
    {
        return view('livewire.prompts.index');
    }
}
