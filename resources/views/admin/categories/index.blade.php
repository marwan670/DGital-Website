@extends('admin.master')

@section('categories-active', 'active')
@section('title', 'Categories')

@section('content')
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-3 ">
        <div class="mb-2">
            <h4 class="fw-bold py-3 mb-4 d-inline">Categories</h4>
            <button
                type="button"
                class="btn btn-primary btn-sm mb-2 mx-2"
                data-bs-toggle="modal"
                data-bs-target="#createModel">
                Add New
            </button>
        </div>

        @livewire('admin.categories.category-create')
        <div class="card mb-4">
            <div class="card-body ">
                @livewire('admin.categories.category-data')
            </div>
        </div>

        @livewire('admin.categories.category-show')
        @livewire('admin.categories.category-update')
        @livewire('admin.categories.category-delete')

    </div>
</div>
<!-- / Content -->
@endsection