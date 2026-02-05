<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Category;
use App\Models\Project;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProjectUpdate extends Component
{
    use WithFileUploads;
    
    public $project, $name, $description, $link, $image, $category_id, $categories;

    public function mount(){
        $this->categories = Category::all();
    }

    protected $listeners = [
        'ProjectUpdate'
    ];

    public function ProjectUpdate($id){
        $this->project = Project::find($id);
        $this->name = $this->project->name;
        $this->description = $this->project->description;
        $this->link = $this->project->link;
        $this->image = $this->project->image;
        $this->category_id = $this->project->category_id;
        $this->resetValidation();
        $this->dispatch('updateModelToggle'); 
    }

    public function rules(){
        return [
            'name' => 'required|string',
            'description' => 'required|string',
            'link' => 'nullable',
            'image' => 'nullable',
            'category_id' => 'required|numeric',
        ];
    }

    public function attribute(){
        return [
            'category_id' => 'Category'
        ];
    }

    public function submit(){
        $data = $this->validate($this->rules(), [], $this->attribute());
        // check if project has image -> deletes previous image
        if($this->image) {
            unlink($this->project->image);
            $imageName = time() . '.' . $this->image->getClientOriginalExtension();
            $this->image->storeAs('images', $imageName, 'public');
            $data['image'] = 'storage/images/'.$imageName;
        } else {
            unset($data['image']);
        }
        $this->project->update($data);
        $this->reset(['name', 'description', 'link', 'image', 'category_id']);
        $this->dispatch('updateModelToggle');
        $this->dispatch('refreshData')->to(ProjectData::class);
    }

    public function render()
    {
        return view('admin.projects.project-update');
    }
}
