<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryData extends Component
{
    use WithPagination;
    public $search;

    public function updatedSearch(){
        $this->resetPage();
    }

    protected $listeners = ['refreshData' => '$refresh'];
    
    public function render()
    {
        return view('admin.categories.category-data',
        [
            'data' => Category::where('name','like','%'.$this->search.'%')->paginate(7)
        ]);
    }

}
