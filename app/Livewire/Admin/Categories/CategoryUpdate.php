<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Component;

class CategoryUpdate extends Component
{
    public $category, $name;

    protected $listeners = [
        'CategoryUpdate'
    ];

    public function CategoryUpdate($id){
        $this->category = Category::find($id);
        $this->name = $this->category->name;
        $this->resetValidation();
        $this->dispatch('updateModelToggle'); 
    }

    public function rules(){
        return [
            'name' => 'required|string',
        ];
    }

    public function submit(){
        $data = $this->validate();
        $this->category->update($data);
        $this->dispatch('updateModelToggle');
        $this->dispatch('refreshData')->to(CategoryData::class);
    }

    public function render()
    {
        return view('admin.categories.category-update');
    }
}
