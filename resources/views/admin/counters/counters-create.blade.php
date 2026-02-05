<x-model.create-model title="Add New Counter">
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" placeholder="Counter Name" wire:model='name' />
        </div>
    </div>
    @include('admin.error', ['property' => 'name'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Count</label>
            <input type="text" class="form-control" placeholder="10" wire:model='count' />
        </div>
    </div>
    @include('admin.error', ['property' => 'count'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Icon</label>
            <input type="text" class="form-control" placeholder="Icon" wire:model='icon' />
        </div>
    </div>
    @include('admin.error', ['property' => 'icon'])
</x-model.create-model>