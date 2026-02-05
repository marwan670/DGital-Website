<?php

namespace App\Livewire\Admin\Counters;

use App\Models\Counter;
use Livewire\Component;

class CountersDelete extends Component
{
    public $counter;

    protected $listeners = [
        'CounterDelete'
    ];

    public function CounterDelete($id){
        $this->counter = Counter::find($id);
        $this->dispatch('deleteModelToggle');        
    }

    public function submit(){
        $this->counter->delete();
        $this->reset('counter');
        $this->dispatch('deleteModelToggle');
        $this->dispatch('refreshData')->to(CountersData::class);
    }
    
    public function render()
    {
        return view('admin.counters.counters-delete');
    }
}
