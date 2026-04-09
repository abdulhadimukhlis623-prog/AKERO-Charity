@extends('admin.dashboard')

@section('content')

<div class="container py-4">

<div class="card shadow-sm border-0">

<div class="card-header d-flex justify-content-between align-items-center">

<h5 class="mb-0">Hero Slider</h5>

<a href="{{ route('hero.create') }}" class="btn btn-primary btn-sm">
+ Add Slider
</a>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">

<tr>
<th>ID</th>
<th>Title</th>
<th>Image</th>
<th>Status</th>
<th width="180">Action</th>
</tr>

</thead>

<tbody>

@foreach($sliders as $slider)

<tr>

<td>{{ $slider->id }}</td>

<td>{{ $slider->title }}</td>

<td>
<img src="{{ asset('storage/'.$slider->image) }}" 
class="img-fluid rounded" 
style="max-width:120px; max-height:70px; width:auto; height:auto;">
</td>

<td>

@if($slider->status)
<span class="badge bg-success">Active</span>
@else
<span class="badge bg-secondary">Inactive</span>
@endif

</td>

<td>

<a href="{{ route('hero.edit',$slider->id) }}" class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('hero.destroy',$slider->id) }}" 
method="POST" 
class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this slider?')">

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