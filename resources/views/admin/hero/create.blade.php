@extends('admin.dashboard')

@section('content')

<div class="container py-4">

<div class="row justify-content-center">
<div class="col-lg-8 col-md-10">

<div class="card shadow-sm border-0">
<div class="card-header bg-primary text-white">
<h5 class="mb-0">Create Hero Slider</h5>
</div>

<div class="card-body">

<form action="{{ route('hero.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="mb-3">
<label class="form-label">Title</label>
<input type="text" name="title" class="form-control" placeholder="Enter title" required>
</div>

<div class="mb-3">
<label class="form-label">Subtitle</label>
<input type="text" name="subtitle" class="form-control" placeholder="Enter subtitle">
</div>

<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="3" placeholder="Enter description"></textarea>
</div>

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Button Text</label>
<input type="text" name="button_text" class="form-control" placeholder="Example: Learn More">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Button Link</label>
<input type="text" name="button_link" class="form-control" placeholder="Example: /about">
</div>

</div>

<div class="mb-3">
<label class="form-label">Image</label>
<input type="file" name="image" class="form-control" required>
</div>

<div class="mb-4">
<label class="form-label">Status</label>
<select name="status" class="form-select">
<option value="1">Active</option>
<option value="0">Inactive</option>
</select>
</div>

<div class="d-flex justify-content-between">

<a href="{{ url()->previous() }}" class="btn btn-secondary">
Back
</a>

<button type="submit" class="btn btn-success">
Create Slider
</button>

</div>

</form>

</div>
</div>

</div>
</div>

</div>

@endsection