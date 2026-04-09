@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="fas fa-home me-2"></i>
            Villages
        </h4>

        <a href="{{ route('villages.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add Village
        </a>
    </div>

    {{-- Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Province</th>
                            <th>District</th>
                            <th>Village Name</th>
                            <th>Status</th>
                            <th class="text-center text-nowrap" width="220">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($villages as $village)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($village->image)
                                    <img src="{{ asset('storage/'.$village->image) }}"
                                         class="rounded border"
                                         width="60"
                                         height="60"
                                         style="object-fit:cover;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>

                            <td>{{ $village->district->province->name ?? '-' }}</td>
                            <td>{{ $village->district->name ?? '-' }}</td>
                            <td>{{ $village->name }}</td>

                            <td>
                                @if($village->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td class="text-center text-nowrap">
                                <a href="{{ route('villages.show', $village->id) }}"
                                   class="btn btn-sm btn-info me-1"
                                   title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('villages.edit', $village->id) }}"
                                   class="btn btn-sm btn-warning me-1"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('villages.destroy', $village->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this village?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No villages found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3 d-flex justify-content-end">
                {{ $villages->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
