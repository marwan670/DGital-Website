<x-model.update-model title="Edit Category">
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" placeholder="Name" wire:model='name' />
        </div>
    </div>
    @include('admin.error', ['property' => 'name'])
</x-model.update-model>