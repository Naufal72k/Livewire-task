<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;

class Index extends Component
{
    public $task;

    public function mount()
    {
        $this->task = Task::all();
    }
    public function render()
    {
        return view('livewire.index');
    }
}
