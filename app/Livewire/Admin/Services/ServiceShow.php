<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Livewire\Component;

class ServiceShow extends Component
{
    public $name, $description, $icon;

    protected $listeners = [
        'ServiceShow'
    ];

    public function ServiceShow($id){
        // fill $skill with the eloquent model of the same id
        $data = Service::find($id);
        $this->name = $data->name;
        $this->description = $data->description;
        $this->icon = $data->icon;
        $this->dispatch('showModelToggle');        
    }

    public function render()
    {
        return view('admin.services.service-show');
    }
}
