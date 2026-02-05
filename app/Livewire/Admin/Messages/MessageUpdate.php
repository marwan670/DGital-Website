<?php

namespace App\Livewire\Admin\Messages;

use App\Models\Message;
use Livewire\Component;

class MessageUpdate extends Component
{
    public $messageModel, $name, $email, $subject, $message, $status;

    protected $listeners = [
        'messageUpdate'
    ];

    public function messageUpdate($id){
        $this->messageModel = Message::find($id);
        $this->name = $this->messageModel->name;
        $this->email = $this->messageModel->email;
        $this->subject = $this->messageModel->subject;
        $this->message = $this->messageModel->message;
        $this->status = $this->messageModel->status;
        $this->resetValidation();
        $this->dispatch('updateModelToggle'); 
    }

    public function rules(){
        return [
            'name' => 'required|string',
            'email' => 'required|string|email',
            'subject' => 'required|string',
            'message' => 'required|string',
            'status' => 'required|in:0,1',
        ];
    }

    public function submit(){
        $data = $this->validate();
        $this->messageModel->update($data);
        $this->dispatch('updateModelToggle');
        $this->dispatch('refreshData')->to(MessageData::class);
    }

    public function render()
    {
        return view('admin.messages.message-update');
    }
}
