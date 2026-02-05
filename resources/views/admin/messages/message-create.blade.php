<x-model.create-model title="Add New Message">
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" placeholder="Name" wire:model='name' />
        </div>
    </div>
    @include('admin.error', ['property' => 'name'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Email</label>
            <input type="text" class="form-control" placeholder="xxx@xxx.xxx" wire:model='email' />
        </div>
    </div>
    @include('admin.error', ['property' => 'email'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Subject</label>
            <input type="text" class="form-control" placeholder="Subject" wire:model='subject' />
        </div>
    </div>
    @include('admin.error', ['property' => 'subject'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Message</label>
            <input type="text" class="form-control" placeholder="Message" wire:model='message' />
        </div>
    </div>
    @include('admin.error', ['property' => 'message'])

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
    @include('admin.error', ['property' => 'status'])
</x-model.create-model>