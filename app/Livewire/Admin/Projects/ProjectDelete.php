<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use Livewire\Component;

class ProjectDelete extends Component
{
    public $project;

    protected $listeners = [
        'ProjectDelete'
    ];

    public function ProjectDelete($id){
        $this->project = Project::find($id);
        $this->dispatch('deleteModelToggle');        
    }

    public function submit(){
        unlink($this->project->image);
        $this->project->delete();
        $this->reset('project');
        $this->dispatch('deleteModelToggle');
        $this->dispatch('refreshData')->to(ProjectData::class);
    }

    public function render()
    {
        return view('admin.projects.project-delete');
    }
}
