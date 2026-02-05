<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Component;

class CategoryShow extends Component
{
    public $name;

    protected $listeners = [
        'CategoryShow'
    ];

    public function CategoryShow($id){
        $data = Category::find($id);
        $this->name = $data->name;
        $this->dispatch('showModelToggle');        
    }

    public function render()
    {
        return view('admin.categories.category-show');
    }
}
