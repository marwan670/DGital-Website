<?php

namespace App\Livewire\Admin\Counters;

use App\Models\Counter;
use Livewire\Component;

class CountersShow extends Component
{
    public $name, $count, $icon;

    protected $listeners = [
        'CounterShow'
    ];

    public function CounterShow($id){
        // fill $skill with the eloquent model of the same id
        $data = Counter::find($id);
        $this->name = $data->name;
        $this->count = $data->count;
        $this->icon = $data->icon;
        $this->dispatch('showModelToggle');        
    }

    public function render()
    {
        return view('admin.counters.counters-show');
    }
}
