<?php

namespace App\Livewire\Admin\Skills;
 
use App\Models\Skill;
use Livewire\Component;

class SkillsCreate extends Component
{
    public $name, $progress;

    public function rules(){
        return [
            'name' => 'required|string',
            'progress' => 'required|numeric|min:1|max:100'
        ];
    }

    public function submit(){
        $data = $this->validate();
        // save data in database
        Skill::create($data);
        $this->reset(['name', 'progress']);
        // hide model
        $this->dispatch('createModelToggle');
        // refresh page component
        $this->dispatch('refreshData')->to(SkillsData::class);

    }

    public function render()
    {
        return view('admin.skills.skills-create');
    }
}
