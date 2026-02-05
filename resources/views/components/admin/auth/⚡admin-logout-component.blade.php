<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

new class extends Component
{
    public function logout(){
        Auth::guard('admin')->logout();
        session()->forget('guard:admin');
        session()->regenerateToken();
        return to_route('admin.login');
    }  
};
?>


<li>
    <a class="dropdown-item" href="#" wire:click='logout'>
        <i class="bx bx-power-off me-2"></i>
        <span class="align-middle">Log Out</span>
    </a>
</li>