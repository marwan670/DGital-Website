@extends('admin.master')

@section('services-active', 'active')
@section('title', 'Services')

@section('content')
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-3 ">
        <div class="mb-2">
            <h4 class="fw-bold py-3 mb-4 d-inline">Services</h4>
            <button
                type="button"
                class="btn btn-primary btn-sm mb-2 mx-2"
                data-bs-toggle="modal"
                data-bs-target="#createModel">
                Add New
            </button>
        </div>

        @livewire('admin.services.service-create')

        <div class="card mb-4">
            <div class="card-body ">
               @livewire('admin.services.service-data')
            </div>
        </div>

        @livewire('admin.services.service-update')
        @livewire('admin.services.service-show')
        @livewire('admin.services.service-delete')

    </div>
</div>
<!-- / Content -->
@endsection