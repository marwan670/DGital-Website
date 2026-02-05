@extends('admin.master')

@section('counters-active', 'active')
@section('title', 'Counters')

@section('content')
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-3 ">
        <div class="mb-2">
            <h4 class="fw-bold py-3 mb-4 d-inline">Counters</h4>
            <button
                type="button"
                class="btn btn-primary btn-sm mb-2 mx-2"
                data-bs-toggle="modal"
                data-bs-target="#createModel">
                Add New
            </button>
        </div>

        @livewire('admin.counters.counters-create')

        <div class="card mb-4">
            <div class="card-body ">
               @livewire('admin.counters.counters-data')
            </div>
        </div>

        @livewire('admin.counters.counters-update')
        @livewire('admin.counters.counters-show')
        @livewire('admin.counters.counters-delete')

    </div>
</div>
<!-- / Content -->
@endsection