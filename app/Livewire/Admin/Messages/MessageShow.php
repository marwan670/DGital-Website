<?php

namespace App\Livewire\Admin\Messages;

use App\Models\Message;
use Livewire\Component;

class MessageShow extends Component
{
    public $messageModel, $name, $email, $subject, $message, $status;

    protected $listeners = [
        'messageShow'
    ];

    public function messageShow($id){
        // fill $skill with the eloquent model of the same id
        $this->messageModel = Message::find($id);
        $this->name = $this->messageModel->name;
        $this->email = $this->messageModel->email;
        $this->subject = $this->messageModel->subject;
        $this->message = $this->messageModel->message;
        $this->status = $this->messageModel->status;
        $this->dispatch('showModelToggle');        
    }
    public function render()
    {
        return view('admin.messages.message-show');
    }
}
