<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Component;

class CategoryDelete extends Component
{
     public $category;

    protected $listeners = [
        'CategoryDelete'
    ]; 

    public function CategoryDelete($id){
        $this->category = Category::find($id);
        $this->dispatch('deleteModelToggle');        
    }

    public function submit(){
        $this->category->delete();
        $this->reset('category');
        $this->dispatch('deleteModelToggle');
        $this->dispatch('refreshData')->to(CategoryData::class);
    }

    public function render()
    {
        return view('admin.categories.category-delete');
    }
}
