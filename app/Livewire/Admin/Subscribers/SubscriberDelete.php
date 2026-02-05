<?php

namespace App\Livewire\Admin\Subscribers;

use App\Models\Subscriber;
use Livewire\Component;

class SubscriberDelete extends Component
{
    public $subscriber;

    protected $listeners = [
        'SubscriberDelete'
    ]; 

    public function SubscriberDelete($id){
        $this->subscriber = Subscriber::find($id);
        $this->dispatch('deleteModelToggle');        
    }

    public function submit(){
        $this->subscriber->delete();
        $this->reset('subscriber');
        $this->dispatch('deleteModelToggle');
        $this->dispatch('refreshData')->to(SubscriberData::class);
    }

    public function render()
    {
        return view('admin.subscribers.subscriber-delete');
    }
}
