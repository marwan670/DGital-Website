@extends('admin.master')

@section('messages-active', 'active')
@section('title', 'Messages')

@section('content')
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-3 ">
        <div class="mb-2">
            <h4 class="fw-bold py-3 mb-4 d-inline">Messages</h4>
            <button
                type="button"
                class="btn btn-primary btn-sm mb-2 mx-2"
                data-bs-toggle="modal"
                data-bs-target="#createModel">
                Add New
            </button>
        </div>

        @livewire('admin.messages.message-create')

        <div class="card mb-4">
            <div class="card-body ">
               @livewire('admin.messages.message-data')
            </div>
        </div>

        @livewire('admin.messages.message-update')
        @livewire('admin.messages.message-show')
        @livewire('admin.messages.message-delete')

    </div>
</div>
<!-- / Content -->
@endsection