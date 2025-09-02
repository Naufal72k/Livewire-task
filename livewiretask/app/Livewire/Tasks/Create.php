<?php

namespace App\Livewire\Tasks;

use App\Models\Task;
use Livewire\Component;

class Create extends Component
{
    public $title;
    public $description;

    public function save()
    {

        Task::create(
            $this->all()
        );



        return $this->redirect('/index');
    }
    public function render()
    {
        return view('livewire.tasks.create');
    }
}
