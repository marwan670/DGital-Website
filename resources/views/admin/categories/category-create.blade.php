<x-model.create-model title="Add New Category">
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" placeholder="Name" wire:model='name' />
        </div>
    </div>
    @include('admin.error', ['property' => 'name'])
</x-model.create-model>