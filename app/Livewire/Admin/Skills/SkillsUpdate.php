<?php

namespace App\Livewire\Admin\Skills;

use App\Models\Skill;
use Livewire\Component;

class SkillsUpdate extends Component
{
    public $skill, $name, $progress;

    protected $listeners = [
        'skillUpdate'
    ];

    public function skillUpdate($id){
        // fill $skill with the eloquent model of the same id
        $this->skill = Skill::find($id);
        // show edit model
        $this->name = $this->skill->name;
        $this->progress = $this->skill->progress;
        $this->resetValidation();
        $this->dispatch('updateModelToggle');        
    }

    public function rules(){
        return [
            'name' => 'required|string',
            'progress' => 'required|numeric|min:1|max:100'
        ];
    }

    public function submit(){
        $data = $this->validate();
        // save data in database
        $this->skill->update($data);
        // hide model
        $this->dispatch('updateModelToggle');
        // refresh page component
        $this->dispatch('refreshData')->to(SkillsData::class);

    }

    public function render()
    {
        return view('admin.skills.skills-update');
    }
}
