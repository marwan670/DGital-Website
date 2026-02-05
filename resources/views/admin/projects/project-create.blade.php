<x-model.create-model title="Add New Project">
    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" placeholder="Name" wire:model='name' />
        </div>
    </div>
    @include('admin.error', ['property' => 'name'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Link</label>
            <input type="text" class="form-control" placeholder="Link" wire:model='link' />
        </div>
    </div>
    @include('admin.error', ['property' => 'link'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Category</label>
            <select class="form-control" wire:model='category_id'>
                <option>Select Category</option>
                @if(count($categories) > 0 )
                @foreach($categories as $category)
                <option value="{{$category->id}}" wire:key="category-{{$category->id}}">{{$category->name}}</option>
                @endforeach
                @else
                <option value="">No Category</option>
                @endif
            </select>
        </div>
    </div>
    @include('admin.error', ['property' => 'category'])

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Image</label>
            <input type="file" class="form-control" placeholder="Image" wire:model='image' />
        </div>
    </div>
    @include('admin.error', ['property' => 'image'])

    @if($image)
    <img src="{{ $image->temporaryUrl() }}" width="70px" height="100px">
    @endif

    <div class="row g-2">
        <div class="col mb-0">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" placeholder="Description" wire:model='description' />
        </div>
    </div>
    @include('admin.error', ['property' => 'description'])

</x-model.create-model>