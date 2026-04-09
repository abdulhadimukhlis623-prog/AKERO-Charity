@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <div class="row mb-3">
        <div class="col">
            <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-1"></i> Add Staff
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="fas fa-users me-2"></i>
                Staff List
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table id="example" class="table table-bordered table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Province</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th width="220">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($staff as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($item->photo)
                                    <img src="{{ asset('storage/'.$item->photo) }}"
                                         class="rounded"
                                         width="60">
                                @endif
                            </td>

                            <td>{{ $item->first_name }} {{ $item->last_name }}</td>
                            <td>{{ $item->position }}</td>
                            <td>{{ $item->province->name ?? '' }}</td>
                            <td>{{ $item->salary }}</td>
                            <td>
                                @if($item->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.staff.show',$item->id) }}"
                                   class="btn btn-info btn-sm">
                                    Show
                                </a>

                                <a href="{{ route('admin.staff.edit',$item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.staff.destroy',$item->id) }}"
                                      method="POST"
                                      style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

        
    </div>

</div>
@endsection
