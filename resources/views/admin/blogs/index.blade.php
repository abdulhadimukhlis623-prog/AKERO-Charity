@extends('admin.dashboard')

@section('content')

<div class="container-fluid py-4">

<div class="d-flex justify-content-between mb-3">
    <h4><i class="fas fa-blog"></i> Blogs</h4>
    <button class="btn btn-primary" id="addBtn">
        <i class="fas fa-plus"></i> Add Blog
    </button>
</div>

<div class="card">
<div class="card-body table-responsive">

<table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Image</th>
<th>Title</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>

<tbody id="blogTable">
@foreach($blogs as $blog)
<tr id="row-{{ $blog->id }}">

<td>{{ $loop->iteration }}</td>

<td>
@if($blog->image)
<img src="{{ asset('storage/'.$blog->image) }}" width="60">
@endif
</td>

<td class="blog-title">{{ $blog->title }}</td>

<td>{{ \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') }}</td>

<td>
                                <a href="{{ route('admin.blogs.show',$blog) }}" class="btn btn-sm btn-info">View</a>

<button class="btn btn-warning btn-sm editBtn"
data-id="{{ $blog->id }}">
<i class="fas fa-edit"></i>
</button>

<button class="btn btn-danger btn-sm"
onclick="deleteBlog({{ $blog->id }})">
<i class="fas fa-trash"></i>
</button>
</td>

</tr>
@endforeach
</tbody>

</table>

</div>
</div>
</div>

{{-- MODAL --}}
<div class="modal fade" id="blogModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5 id="modalTitle">Add Blog</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form id="blogForm">
<input type="hidden" id="blog_id">

<input type="text" id="title" class="form-control mb-2" placeholder="Title">

<input type="date" id="published_at" class="form-control mb-2">

<textarea id="content" class="form-control mb-2" placeholder="Content"></textarea>

<input type="file" id="image" class="form-control">

</form>

</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<button class="btn btn-success" id="saveBtn">Save</button>
</div>

</div>
</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const modal = new bootstrap.Modal(document.getElementById('blogModal'));

    // OPEN ADD
    document.getElementById('addBtn').onclick = () => {
        document.getElementById('blogForm').reset();
        document.getElementById('blog_id').value = '';
        document.getElementById('modalTitle').innerText = 'Add Blog';
        modal.show();
    };

    // SAVE
    document.getElementById('saveBtn').onclick = () => {

        let id = document.getElementById('blog_id').value;
        let title = document.getElementById('title').value.trim();
        let content = document.getElementById('content').value.trim();
        let date = document.getElementById('published_at').value;
        let image = document.getElementById('image').files[0];

        if (title === '') return showError("Title is required");
        if (content.length < 10) return showError("Content must be at least 10 characters");
        if (date === '') return showError("Date is required");

        let duplicate = false;
        document.querySelectorAll('.blog-title').forEach(el => {
            if (el.innerText.toLowerCase() === title.toLowerCase() && id == '') {
                duplicate = true;
            }
        });

        if (duplicate) return showError("Blog title already exists");

        let formData = new FormData();
        formData.append('title', title);
        formData.append('content', content);
        formData.append('published_at', date);

        if (image) formData.append('image', image);
        if (id) formData.append('_method', 'PUT');

        let url = id ? `/admin/blogs/${id}` : `/admin/blogs`;

        fetch(url, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                modal.hide();
                showSuccess(data.message);
                setTimeout(() => location.reload(), 800);
            } else {
                showError(data.message);
            }
        })
        .catch(() => showError("Server Error"));
    };

    // EDIT
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.onclick = function(){
            let id = this.dataset.id;

            fetch(`/admin/blogs/${id}/edit`)
            .then(res => res.json())
            .then(data => {

                document.getElementById('blog_id').value = data.id;
                document.getElementById('title').value = data.title;
                document.getElementById('content').value = data.content;
let date = data.published_at.split('T')[0]; // FIX
document.getElementById('published_at').value = date;
                document.getElementById('modalTitle').innerText = 'Edit Blog';

                modal.show();
            });
        };
    });

});

// DELETE (outside is OK)
function deleteBlog(id) {
    Swal.fire({
        title: 'Are you sure?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {

        if (result.isConfirmed) {

            fetch(`/admin/blogs/${id}`, {
                method: 'DELETE',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
            })
            .then(res => res.json())
            .then(data => {
                showSuccess(data.message);
                document.getElementById('row-' + id).remove();
            });

        }
    });
}

// ALERTS
function showSuccess(message) {
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: message,
        timer: 1500,
        showConfirmButton: false
    });
}

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: message
    });
}
</script>

@endsection