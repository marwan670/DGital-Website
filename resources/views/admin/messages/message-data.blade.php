<div class="card">
    <div class="mb-3">
        <input type="text" class="form-control w-25" wire:model.live='search' placeholder="Search">
    </div>
    <div class="table-responsive text-nowrap">
        @if(count($data) > 0 )
        <table class="table">
            <thead>
                <tr>
                    <th width='45%'>#</th>
                    <th width='45%'>Name</th>
                    <th width='45%'>Email</th>
                    <th width='45%'>Subject</th>
                    <th width='45%'>Message</th>
                    <th width='45%'>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach($data as $index => $message )
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $message->name }}</td>
                    <td>{{ $message->email }}</td>
                    <td>{{ $message->subject }}</td>
                    <td>{{ $message->message }}</td>
                    <td class="text-primary fw-bold">{{ $message->status == 0 ? 'Inactive' : 'Active' }}</td>
                    <td>
                        <div>
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="#" wire:click.prevent='$dispatch("messageShow", { id: {{$message->id}} })' ><i class="bx bx-show me-1"></i> Show</a>
                                <a class="dropdown-item" href="#" wire:click.prevent='$dispatch("messageUpdate", { id: {{$message->id}} })' ><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                <a class="dropdown-item" href="#" wire:click.prevent='$dispatch("messageDelete", { id: {{$message->id}} })' ><i class="bx bx-trash me-1"></i> Delete</a>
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