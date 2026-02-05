<x-model.show-model title="Show Message">
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" disabled wire:model='name' />
        </div>
    </div>
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Email</label>
            <input type="text" class="form-control" disabled wire:model='email' />
        </div>
    </div>

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Subject</label>
            <input type="text" class="form-control" disabled wire:model='subject' />
        </div>
    </div>


    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Message</label>
            <input type="text" class="form-control" disabled wire:model='message' />
        </div>
    </div>


    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Status</label>
            <select wire:model="status" class="form-select">
                <option value="" disabled>Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
    </div>

</x-model.show-model>