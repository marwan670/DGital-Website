<div class="card">
    <div class="mb-3">
        <input type="text" class="form-control w-25" wire:model.live='search' placeholder="Search">
    </div>
    <div class="table-responsive text-nowrap">
        @if(count($data) > 0 )
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th width='40%'>Name</th>
                    <th width='25%'>Image</th>
                    <th width='45%'>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach($data as $index => $project )
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $project->name }}</td>
                    <td>
                        <img src="{{asset($project->image)}}" width="50px" height="50px" alt="xxx">
                    </td>
                    <td>{{ $project->category?->name }}</td>
                    <td>
                        <div>
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#" wire:click.prevent='$dispatch("ProjectShow", { id: {{$project->id}} })' ><i class="bx bx-show me-1"></i> Show</a>
                                <a class="dropdown-item" href="#" wire:click.prevent='$dispatch("ProjectUpdate", { id: {{$project->id}} })' ><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                <a class="dropdown-item" href="#" wire:click.prevent='$dispatch("ProjectDelete", { id: {{$project->id}} })' ><i class="bx bx-trash me-1"></i> Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{$data->links()}}
        @else
        <span class="text-danger">No Result Found</span>
        @endif
    </div>
</div>