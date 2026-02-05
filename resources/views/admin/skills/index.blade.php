@extends('admin.master')

@section('skills-active','active')
@section('title' , 'Skills')

@section('content')
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-3 ">
        <div class="mb-2">
            <h4 class="fw-bold py-3 mb-4 d-inline">Skills</h4>
            <button
                type="button"
                class="btn btn-primary btn-sm mb-2 mx-2"
                data-bs-toggle="modal"
                data-bs-target="#createModel">
                Add New
            </button>
        </div>

        @livewire('admin.skills.skills-create')

        <div class="card mb-4">
            <div class="card-body ">
                @livewire('admin.skills.skills-data')
            </div>
        </div>

        @livewire('admin.skills.skills-update')
        @livewire('admin.skills.skills-delete')
        @livewire('admin.skills.skills-show')
    </div>
    <!-- / Content -->
    @endsection