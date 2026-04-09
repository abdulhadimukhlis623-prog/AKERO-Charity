@extends('admin.dashboard')

@section('content')

<div class="container-fluid">

<div class="card shadow-sm">

<div class="card-header d-flex justify-content-between">
    <h5>Our Policies</h5>
    <button class="btn btn-primary btn-sm" id="addBtn">Add Policy</button>
</div>

<div class="card-body table-responsive">

<table class="table table-bordered" id="example">
<thead>
<tr>
<th>#</th>
<th>Title</th>
<th>Type</th>
<th>Status</th>
<th>Document</th>
<th>Action</th>
</tr>
</thead>

<tbody>
@foreach($policies as $policy)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $policy->title }}</td>
<td>{{ $policy->type }}</td>
<td>
<span class="badge bg-{{ $policy->status=='Public'?'success':'danger' }}">
{{ $policy->status }}
</span>
</td>
<td>
@if($policy->document)
<a href="{{ asset($policy->document) }}" target="_blank">Download</a>
@endif
</td>
<td>
    <a href="{{ route('admin.policies.show',$policy) }}" class="btn btn-sm btn-primary">View</a>
<button class="btn btn-warning btn-sm editBtn" data-id="{{ $policy->id }}">Edit</button>
<button class="btn btn-danger btn-sm deleteBtn" data-id="{{ $policy->id }}">Delete</button>
</td>
</tr>
@endforeach
</tbody>

</table>

{{ $policies->links() }}

</div>
</div>
</div>

<!-- MODAL -->
<div class="modal fade" id="modal">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
<h5>Policy Form</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form id="form">
@csrf
<input type="hidden" id="id">

<div class="row">

<div class="col-md-6">
<label>Title</label>
<input type="text" id="title" name="title" class="form-control">
</div>

<div class="col-md-6">
<label>Type</label>
<input type="text" id="type" name="type" class="form-control">
</div>

<div class="col-md-6 mt-2">
<label>Status</label>
<select id="status" name="status" class="form-control">
<option value="Public">Public</option>
<option value="Protected">Protected</option>
</select>
</div>

<div class="col-md-6 mt-2">
<label>Document</label>
<input type="file" name="document" class="form-control">
</div>

<div class="col-12 mt-2">
<label>Description</label>
<textarea id="description" name="description" class="form-control"></textarea>
</div>

</div>

<button class="btn btn-success mt-3 w-100">Save</button>

</form>

</div>
</div>
</div>
</div>

<script>

$(document).ready(function(){

    let modal = new bootstrap.Modal(document.getElementById('modal'));
    let isEdit = false;

    // CSRF
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // ADD
    $('#addBtn').on('click', function(){
        isEdit = false;
        $('#form')[0].reset();
        $('#id').val('');
        modal.show();
    });

    // SUBMIT
    $('#form').on('submit', function(e){
        e.preventDefault();

        let id = $('#id').val();
        let url = isEdit ? '/admin/policies/'+id : '/admin/policies';

        let data = new FormData(this);

        if(isEdit){
            data.append('_method','PUT');
        }

        $.ajax({
            url: url,
            type: "POST",
            data: data,
            processData:false,
            contentType:false,

            success: function(res){

                modal.hide();

                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: res.message,
                    timer: 1500,             // ✅ auto close
                    showConfirmButton: false
                });

                setTimeout(() => {
                    location.reload();
                }, 1500);

            },

            error: function(xhr){

                let errors = xhr.responseJSON?.errors || ['Something went wrong'];

                Swal.fire({
                    icon:'error',
                    title:'Validation Error',
                    html: errors.join('<br>'),
                    timer: 2500,             // ✅ auto close
                    showConfirmButton: false
                });

            }
        });

    });

    // EDIT
    $(document).on('click','.editBtn', function(){

        let id = $(this).data('id');

        $.get('/admin/policies/'+id+'/edit', function(data){

            isEdit = true;

            $('#id').val(data.id);
            $('#title').val(data.title);
            $('#type').val(data.type);
            $('#status').val(data.status);
            $('#description').val(data.description);

            modal.show();

        });

    });

    // DELETE
    $(document).on('click','.deleteBtn', function(){

        let id = $(this).data('id');

        Swal.fire({
            title:'Are you sure?',
            text:'This action cannot be undone!',
            icon:'warning',
            showCancelButton:true,
            confirmButtonColor:'#d33',
            cancelButtonColor:'#3085d6',
            confirmButtonText:'Yes, delete it!'
        }).then((result)=>{

            if(result.isConfirmed){

                $.ajax({
                    url:'/admin/policies/'+id,
                    type:'POST',
                    data:{
                        _method:'DELETE',
                        _token:$('meta[name="csrf-token"]').attr('content')
                    },

                    success:function(res){

                        Swal.fire({
                            icon:'success',
                            title:'Deleted!',
                            text:res.message,
                            timer:1500,          // ✅ auto close
                            showConfirmButton:false
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 1500);

                    },

                    error:function(){

                        Swal.fire({
                            icon:'error',
                            title:'Error',
                            text:'Delete failed!',
                            timer:2000,
                            showConfirmButton:false
                        });

                    }

                });

            }

        });

    });

});

</script>


@endsection