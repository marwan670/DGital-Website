<?php

namespace App\Livewire\Admin\Skills;

use App\Models\Skill;
use Livewire\Component;

class SkillsShow extends Component
{
    public $name, $progress;

    protected $listeners = [
        'skillShow'
    ];

    public function skillShow($id){
        // fill $skill with the eloquent model of the same id
        $data = Skill::find($id);
        $this->name = $data->name;
        $this->progress = $data->progress;
        $this->dispatch('showModelToggle');        
    }

    public function render()
    {
        return view('admin.skills.skills-show');
    }
}
