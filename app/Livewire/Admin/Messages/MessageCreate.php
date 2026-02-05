<?php

namespace App\Livewire\Admin\Messages;

use App\Models\Message;
use Livewire\Component;

class MessageCreate extends Component
{
    public $name, $email, $subject, $message, $status;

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
        Message::create($data);
        $this->dispatch('createModelToggle');
        $this->dispatch('refreshData')->to(MessageData::class);
    }

    public function render()
    {
        return view('admin.messages.message-create');
    }
}
