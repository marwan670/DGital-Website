<x-model.create-model title="Add New Services">
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" placeholder="Counter Name" wire:model='name' />
        </div>
    </div>
    @include('admin.error', ['property' => 'name'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" placeholder="Description" wire:model='description' />
        </div>
    </div>
    @include('admin.error', ['property' => 'description'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Icon</label>
            <input type="text" class="form-control" placeholder="Icon" wire:model='icon' />
        </div>
    </div>
    @include('admin.error', ['property' => 'icon'])
</x-model.create-model>