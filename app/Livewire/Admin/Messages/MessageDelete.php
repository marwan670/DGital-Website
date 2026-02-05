<?php

namespace App\Livewire\Admin\Messages;

use App\Models\Message;
use Livewire\Component;

class MessageDelete extends Component
{
    public $message;

    protected $listeners = [
        'messageDelete'
    ];

    public function messageDelete($id){
        $this->message = Message::find($id);
        $this->dispatch('deleteModelToggle');        
    }

    public function submit(){
        $this->message->delete();
        $this->reset('message');
        $this->dispatch('deleteModelToggle');
        $this->dispatch('refreshData')->to(MessageData::class);
    }

    public function render()
    {
        return view('admin.messages.message-delete');
    }
}
