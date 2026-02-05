<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Livewire\Component;
use Livewire\WithPagination;

class ServiceData extends Component
{
    use WithPagination;
    public $search;

    public function updatedSearch(){
        $this->resetPage();
    }
    
    protected $listeners = ['refreshData' => '$refresh'];

    public function render()
    {
        return view('admin.services.service-data',[
            'data' => Service::where('name','like','%'.$this->search.'%')->paginate(7)
        ]);
    }
}
