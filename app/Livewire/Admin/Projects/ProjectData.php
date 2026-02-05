<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectData extends Component
{
    use WithPagination;
    public $search;

    public function updatedSearch(){
        $this->resetPage();
    }
    
    protected $listeners = ['refreshData' => '$refresh'];

    public function render()
    {
        return view('admin.projects.project-data',[
            'data' => Project::where('name','like','%'.$this->search.'%')->paginate(7)
        ]);
    }
    
}
