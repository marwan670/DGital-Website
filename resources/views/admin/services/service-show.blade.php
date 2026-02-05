<x-model.show-model title="Show Services">
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" disabled" wire:model='name' />
        </div>
    </div>

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" disabled wire:model='description' />
        </div>
    </div>

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Icon</label>
            <input type="text" class="form-control" disabled wire:model='icon' />
        </div>
    </div>
</x-model.show-model>