<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Livewire\Component;

class ServiceDelete extends Component
{
    public $service;

    protected $listeners = [
        'ServiceDelete'
    ];

    public function ServiceDelete($id){
        $this->service = Service::find($id);
        $this->dispatch('deleteModelToggle');        
    }

    public function submit(){
        $this->service->delete();
        $this->reset('service');
        $this->dispatch('deleteModelToggle');
        $this->dispatch('refreshData')->to(ServiceData::class);
    }

    public function render()
    {
        return view('admin.services.service-delete');
    }
}
