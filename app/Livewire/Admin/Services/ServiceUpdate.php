<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Livewire\Component;

class ServiceUpdate extends Component
{
    public $service, $name, $description, $icon;

    protected $listeners = [
        'ServiceUpdate'
    ];

    public function ServiceUpdate($id){
        $this->service = Service::find($id);
        $this->name = $this->service->name;
        $this->description = $this->service->description;
        $this->icon = $this->service->icon;
        $this->resetValidation();
        $this->dispatch('updateModelToggle'); 
    }

    public function rules(){
        return [
            'name' => 'required|string',
            'description' => 'required|string',
            'icon' => 'required|string',
        ];
    }

    public function submit(){
        $data = $this->validate();
        $this->service->update($data);
        $this->dispatch('updateModelToggle');
        $this->dispatch('refreshData')->to(ServiceData::class);
    }

    public function render()
    {
        return view('admin.services.service-update');
    }
}
