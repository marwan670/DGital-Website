<?php

namespace App\Livewire\Admin\Skills;

use App\Models\Skill;
use Livewire\Component;

class SkillsDelete extends Component
{

    public $skill;

    protected $listeners = [
        'skillDelete'
    ];

    public function skillDelete($id){
        // fill $skill with the eloquent model of the same id
        $this->skill = Skill::find($id);
        $this->dispatch('deleteModelToggle');        
    }

    public function submit(){
        // delete data in database
        $this->skill->delete();
        $this->reset('skill');
        // hide model
        $this->dispatch('deleteModelToggle');
        // refresh page component
        $this->dispatch('refreshData')->to(SkillsData::class);
    }

    public function render()
    {
        return view('admin.skills.skills-delete');
    }
}
