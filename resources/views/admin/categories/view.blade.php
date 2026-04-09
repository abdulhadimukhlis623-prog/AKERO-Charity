@extends('admin.dashboard')

@section('content')
<div class="container py-4">

<div class="card shadow-sm">
<div class="card-header bg-info text-white">
<h5><i class="fas fa-eye"></i> Category Details</h5>
</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 text-center">
@if($category->image)
<img src="{{ asset('storage/'.$category->image) }}"
class="img-fluid rounded">
@else
<p>No Image</p>
@endif
</div>

<div class="col-md-8">
<h4>{{ $category->name }}</h4>

<p class="text-muted">
{{ $category->description ?? 'No description' }}
</p>

<p>
Status:
@if($category->status)
<span class="badge bg-success">Active</span>
@else
<span class="badge bg-secondary">Inactive</span>
@endif
</p>

<a href="{{ route('categories.index') }}" class="btn btn-secondary">
Back
</a>
</div>

</div>

</div>
</div>

</div>
@endsection