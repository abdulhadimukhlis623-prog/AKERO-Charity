@extends('frontend.master')
@section('home')

<style>
/* HERO */
.policy-hero {
    background: linear-gradient(135deg, #0d6efd, #002855);
    color: #fff;
    padding: 90px 0;
}
.policy-hero h1 {
    font-size: 2.8rem;
    font-weight: 800;
}

/* SEARCH */
.policy-search {
    background: #ffffff;
    padding: 30px;
    border-radius: 18px;
    margin-top: -45px;
    box-shadow: 0 25px 50px rgba(0,0,0,.1);
}

/* TABLE */
.policy-table {
    border-radius: 16px;
    overflow: hidden;
}
.policy-table th {
    background: #f0f4ff;
    text-transform: uppercase;
    font-size: 13px;
}
.policy-table tr {
    transition: .3s;
}
.policy-table tr:hover {
    background: #f9fbff;
}

/* BADGES */
.badge-public {
    background: #198754;
}
.badge-protected {
    background: #dc3545;
}

/* DOC BTN */
.doc-btn {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
}

/* MOBILE */
@media(max-width:768px){
    .policy-hero h1 { font-size: 2rem; }
}
</style>

<!-- HERO -->
<section class="policy-hero text-center">
    <div class="container">
        <h1>Policies</h1>
        <p class="lead mt-3">
            Access our organizational policies, guidelines, and governance documents
        </p>
    </div>
</section>

<!-- SEARCH -->
<section class="container">
    <div class="policy-search">
        <div class="row g-3">
            <div class="col-md-8">
                <input type="text" id="search" class="form-control"
                       placeholder="Search policy...">
            </div>
            <div class="col-md-4">
                <select id="type" class="form-select">
                    <option value="">All Types</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</section>

<!-- TABLE -->
<section class="container mt-5">
    <div class="table-responsive">
        <table class="table table-bordered policy-table align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Description</th>
                    <th>Document</th>
                </tr>
            </thead>
            <tbody id="policyTable">
                @foreach($policies as $policy)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $policy->title }}</td>
                    <td>{{ $policy->type }}</td>
                    <td>
                        <span class="badge {{ $policy->status == 'Public' ? 'badge-public' : 'badge-protected' }}">
                            {{ $policy->status }}
                        </span>
                    </td>
                    <td>{{ Str::limit($policy->description, 90) }}</td>
                    <td>
                        @if($policy->document)
                            <a href="{{ asset($policy->document) }}"
                               target="_blank"
                               class="btn btn-primary btn-sm doc-btn">
                                View
                            </a>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<!-- AJAX -->
<script>
['search','type'].forEach(id=>{
    document.getElementById(id).addEventListener('input', fetchPolicies);
});

function fetchPolicies(){
    fetch(`{{ route('policies.filter') }}?search=${search.value}&type=${type.value}`)
        .then(r=>r.json())
        .then(data=>{
            let html='';
            data.forEach((p,i)=>{
                html+=`
                <tr>
                    <td>${i+1}</td>
                    <td class="fw-semibold">${p.title}</td>
                    <td>${p.type}</td>
                    <td>
                        <span class="badge ${p.status=='Public'?'badge-public':'badge-protected'}">
                            ${p.status}
                        </span>
                    </td>
                    <td>${p.description.substring(0,90)}...</td>
                    <td>
                        ${p.document
                        ? `<a href="/${p.document}" target="_blank" class="btn btn-sm btn-primary doc-btn">View</a>`
                        : 'N/A'}
                    </td>
                </tr>`;
            });
            policyTable.innerHTML = html;
        });
}
</script>

@endsection