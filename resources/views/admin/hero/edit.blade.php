@extends('admin.dashboard')

@section('content')

<div class="container py-4">

<div class="row justify-content-center">
<div class="col-lg-8 col-md-10">

<div class="card shadow-sm border-0">

<div class="card-header bg-primary text-white">
<h5 class="mb-0">Edit Hero Slider</h5>
</div>

<div class="card-body">

<form action="{{ route('hero.update',$slider->id) }}" method="POST" enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="mb-3">
<label class="form-label">Title</label>
<input type="text" name="title" value="{{ $slider->title }}" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Subtitle</label>
<input type="text" name="subtitle" value="{{ $slider->subtitle }}" class="form-control">
</div>

<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="3">{{ $slider->description }}</textarea>
</div>

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Button Text</label>
<input type="text" name="button_text" value="{{ $slider->button_text }}" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Button Link</label>
<input type="text" name="button_link" value="{{ $slider->button_link }}" class="form-control">
</div>

</div>

<div class="mb-3">
<label class="form-label">Current Image</label>

<div class="mt-2">
<img src="{{ asset('storage/'.$slider->image) }}" 
class="img-fluid rounded shadow-sm" 
style="max-width:200px;">
</div>

</div>

<div class="mb-4">
<label class="form-label">Change Image</label>
<input type="file" name="image" class="form-control">
</div>

<div class="d-flex justify-content-between">

<a href="{{ url()->previous() }}" class="btn btn-secondary">
Back
</a>

<button type="submit" class="btn btn-success">
Update Slider
</button>

</div>

</form>

</div>

</div>

</div>
</div>

</div>

@endsection