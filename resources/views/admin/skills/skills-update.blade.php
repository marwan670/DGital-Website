<x-model.update-model title="Edit Skill">
    <div class="col-md-6 mb-0">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" placeholder="Name" wire:model='name' />
    </div>
    @include('admin.error', ['property' => 'name'])

    <div class="col-md-6 mb-0">
        <label class="form-label">Progress</label>
        <input type="number" class="form-control" placeholder="10"
            wire:model='progress' />
    </div>
    @include('admin.error', ['property' => 'progress'])
</x-model.update-model>
