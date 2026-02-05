<x-model.show-model title="Show Counter">
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" disabled wire:model='name' />
        </div>
    </div>

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Count</label>
            <input type="text" class="form-control" disabled wire:model='count' />
        </div>
    </div>

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Icon</label>
            <input type="text" class="form-control" disabled wire:model='icon' />
        </div>
    </div>
</x-model.show-model>