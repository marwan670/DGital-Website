<?php

use App\Models\Setting;
use Livewire\Component;

new class extends Component
{
    public $settings;
    
    public function mount(){
        $this->settings = Setting::find(1);
    }

    public function rules(){
        return [
            'settings.name' => 'required|string',
            'settings.email' => 'required|email',
            'settings.address' => 'required|string',
            'settings.phone' => 'required|string',
            'settings.facebook' => 'nullable|url',
            'settings.twitter' => 'nullable|url',
            'settings.linkedin' => 'nullable|url',
            'settings.instagram' => 'nullable|url',
        ];
    }

    public function submit(){
        dd($this->validate());
        $this->validate();
        
        $this->settings->save();
        session()->flash('message', 'Settings Updated Successfully');
    }
};
?>

<form class="row" wire:submit.prevent='submit'>
    @if(session()->has('message'))
        <div class="alert alert-primary my-success-alert">
            {{session('message')}}
        </div>
    @endif
    <div class="col-md-6 mt-2">
        <label class="form-label">Name</label>
        <input
            type="text"
            class="form-control"
            placeholder="Name"
            aria-describedby="defaultFormControlHelp" wire:model='settings.name'/>
    </div>
    @error('settings.name')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="col-md-6 mt-2">
        <label class="form-label">Email</label>
        <input
            type="text"
            class="form-control"
            placeholder="Email"
            aria-describedby="defaultFormControlHelp" wire:model='settings.email'/>
    </div>
    @error('settings.email')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="col-md-6 mt-2">
        <label class="form-label">Address</label>
        <input
            type="text"
            class="form-control"
            placeholder="Address"
            aria-describedby="defaultFormControlHelp" wire:model='settings.address'/>
    </div>
    @error('settings.address')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="col-md-6 mt-2">
        <label class="form-label">Phone</label>
        <input
            type="text"
            class="form-control"
            placeholder="Phone"
            aria-describedby="defaultFormControlHelp" wire:model='settings.phone'/>
    </div>
    @error('settings.phone')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="col-md-6 mt-2">
        <label class="form-label">FaceBook</label>
        <input
            type="text"
            class="form-control"
            placeholder="FaceBook"
            aria-describedby="defaultFormControlHelp" wire:model='settings.facebook'/>
    </div>
    @error('settings.facebook')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="col-md-6 mt-2">
        <label class="form-label">Twitter</label>
        <input
            type="text"
            class="form-control"
            placeholder="Twitter"
            aria-describedby="defaultFormControlHelp" wire:model='settings.twitter'/>
    </div>
    @error('settings.twitter')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="col-md-6 mt-2">
        <label class="form-label">Linkedin</label>
        <input
            type="text"
            class="form-control"
            placeholder="linkedin"
            aria-describedby="defaultFormControlHelp" wire:model='settings.linkedin'/>
    </div>
    @error('settings.linkedin')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="col-md-6 mt-2">
        <label class="form-label">Instagram</label>
        <input
            type="text"
            class="form-control"
            placeholder="Instagram"
            aria-describedby="defaultFormControlHelp" wire:model='settings.instagram'/>
    </div>
    @error('settings.instagram')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="col-md-12 mt-4">
        <button class="btn btn-primary">Submit</button>
    </div>
</form>