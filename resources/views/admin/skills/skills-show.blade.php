<x-model.show-model title="Show Skill">
    <div class="col-md-6 mb-0">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" disabled wire:model='name' />
    </div>

    <div class="col-md-6 mb-0">
        <label class="form-label">Progress</label>
        <input type="number" class="form-control" disabled
            wire:model='progress' />
    </div>
</x-model.show-model>

