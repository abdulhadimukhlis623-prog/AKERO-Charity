@extends('admin.dashboard')

@section('content')
<div class="container">

<div class="card">
<div class="card-body">

<div class="row">
<div class="col-md-4">
@if($leader->image)
<img src="{{ asset('uploads/leaders/'.$leader->image) }}" class="img-fluid rounded">
@endif
</div>

<div class="col-md-8">
<h3>{{ $leader->name }}</h3>
<h5>{{ $leader->position }}</h5>
<p><strong>Group:</strong> {{ $leader->group->name }}</p>
<p><strong>Email:</strong> {{ $leader->email }}</p>
<p><strong>Phone:</strong> {{ $leader->phone }}</p>
<hr>
<p>{{ $leader->biography }}</p>
</div>
</div>

</div>
</div>

</div>
@endsection