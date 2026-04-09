@extends('frontend.master')

@section('home')
<div style="margin-top: 20px;">
<div class="container py-5">

<div class="row">

{{-- LEFT CONTENT --}}
<div class="col-lg-8">

<h1 class="fw-bold mb-3">Procurement</h1>

<p class="text-muted fs-5">
We are committed to transparent and fair procurement processes that create
opportunities for local businesses and strengthen our communities across Afghanistan.
</p>

</div>


{{-- RIGHT STATISTICS --}}
<div class="col-lg-4">

<div class="stats-card">

<h5 class="fw-bold mb-3">Statistics</h5>
<small class="text-muted">From last year till now</small>

<div class="stats-grid mt-3">

<div class="stat-box">
<h4>{{ $stats['total'] }}</h4>
<p>Total Tenders</p>
</div>

<div class="stat-box">
<h4>{{ $stats['RFP'] }}</h4>
<p>RFP</p>
</div>

<div class="stat-box">
<h4>{{ $stats['RFQ'] }}</h4>
<p>RFQ</p>
</div>

<div class="stat-box">
<h4>{{ $stats['ITB'] }}</h4>
<p>ITB</p>
</div>

<div class="stat-box">
<h4>{{ $stats['EOI'] }}</h4>
<p>EOI</p>
</div>

<div class="stat-box">
<h4>{{ $stats['OTHER'] }}</h4>
<p>OTHER</p>
</div>

</div>

</div>

</div>

</div>


<hr class="my-5">


{{-- SEARCH BAR --}}
<div class="procurement-search-container">

<div class="search-group">

<div class="search-input-wrapper">

<i class="bi bi-search search-icon"></i>

<input
type="text"
id="searchInput"
class="search-input"
placeholder="Search tenders by title or reference...">

</div>


<div class="dropdown-wrapper">

<i class="bi bi-filter filter-icon"></i>

<select id="typeFilter" class="search-dropdown">

<option value="">All Types</option>

@foreach($types as $type => $count)

<option value="{{ $type }}">
{{ $type }} ({{ $count }})
</option>

@endforeach

</select>

</div>

</div>

</div>


{{-- TABLE --}}

<div class="table-responsive mt-4">

<table class="table procurement-table">

<thead>
<tr>

<th>Reference</th>
<th>Title</th>
<th>Type</th>
<th>Publish Date</th>
<th>Closing Date</th>
<th>Status</th>
<th>Actions</th>

</tr>
</thead>

<tbody id="procurementTable">
@forelse($procurements as $p)

<tr>

<td>{{ $p->reference }}</td>

<td>

<strong>{{ $p->title }}</strong>



</td>

<td>

<span class="badge bg-info">
{{ $p->type }}
</span>

</td>

<td>{{ $p->publish_date->format('M, d, Y') }}</td>

<td>{{ $p->closing_date->format('M, d, Y') }}</td>

<td>

@if($p->computed_status == 'Open')

<span class="badge bg-success">Open</span>

@else

<span class="badge bg-danger">Closed</span>

@endif

</td>

<td>

@if($p->pdf_file)

<a href="{{ asset('storage/'.$p->pdf_file) }}"
class="download-btn"
target="_blank">

<i class="bi bi-download"></i>

</a>

@endif

</td>

</tr>

@empty

<tr>

<td colspan="7" class="text-center text-muted py-4">

No procurements available

</td>

</tr>

@endforelse

</tbody>

</table>

</div>


<div class="mt-4">
{{ $procurements->withQueryString()->links() }}
</div>


</div>
</div>

{{-- STYLE --}}

<style>
.stats-card{

background:white;
padding:25px;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
transition:.3s;

}

.stats-card:hover{

transform:translateY(-5px);
box-shadow:0 10px 30px rgba(0,0,0,0.12);

}

.stats-grid{

display:grid;
grid-template-columns:repeat(2,1fr);
gap:15px;

}

.stat-box{

background:#f8f9fa;
padding:15px;
border-radius:10px;
text-align:center;
transition:.3s;

}

.stat-box:hover{

background:#e9f2ff;
transform:scale(1.05);

}

.search-box{

display:flex;
gap:10px;
flex-wrap:wrap;

}

.search-box input{

flex:2;

}

.search-box select{

flex:1;

}

.procurement-table{

background:white;
border-radius:10px;
overflow:hidden;
box-shadow:0 5px 20px rgba(0,0,0,0.06);

}

.procurement-table thead{

background:#0d6efd;
color:white;

}

.procurement-table th{

padding:14px;

}

.procurement-table td{

vertical-align:middle;
padding:14px;

}

.procurement-table tbody tr{

transition:.2s;

}

.procurement-table tbody tr:hover{

background:#f8f9fa;

}

.download-btn{

background:#0d6efd;
color:white;
padding:8px 12px;
border-radius:6px;
transition:.2s;

}

.download-btn:hover{

background:#084298;
color:white;
transform:scale(1.1);

}

@media(max-width:768px){

.stats-grid{

grid-template-columns:1fr 1fr;

}

.search-box{

flex-direction:column;

}

}


/* SEARCH CONTAINER */

.procurement-search-container{

background:#ffffff;
padding:25px;
border-radius:12px;
box-shadow:0 8px 25px rgba(0,0,0,0.08);
margin-bottom:25px;

}


/* SEARCH GROUP */

.search-group{

display:flex;
gap:15px;
align-items:center;
flex-wrap:wrap;

}


/* INPUT WRAPPER */

.search-input-wrapper{

position:relative;
flex:2;

}


/* SEARCH ICON */

.search-icon{

position:absolute;
top:50%;
left:16px;
transform:translateY(-50%);
color:#6c757d;
font-size:18px;

}


/* INPUT STYLE */

.search-input{

width:100%;
padding:14px 18px 14px 45px;
border-radius:10px;
border:1px solid #dee2e6;
font-size:15px;
background:#f9fafb;
transition:all .25s ease;

}


/* INPUT HOVER */

.search-input:hover{

border-color:#0d6efd;
background:white;

}


/* INPUT FOCUS */

.search-input:focus{

outline:none;
border-color:#0d6efd;
box-shadow:0 0 0 3px rgba(13,110,253,0.15);
background:white;

}


/* DROPDOWN WRAPPER */

.dropdown-wrapper{

position:relative;
flex:1;

}


/* FILTER ICON */

.filter-icon{

position:absolute;
top:50%;
left:15px;
transform:translateY(-50%);
color:#6c757d;
font-size:18px;

}


/* DROPDOWN */

.search-dropdown{

width:100%;
padding:14px 18px 14px 45px;
border-radius:10px;
border:1px solid #dee2e6;
background:#f9fafb;
font-size:15px;
cursor:pointer;
transition:all .25s ease;

}


/* DROPDOWN HOVER */

.search-dropdown:hover{

border-color:#0d6efd;
background:white;

}


/* DROPDOWN FOCUS */

.search-dropdown:focus{

outline:none;
border-color:#0d6efd;
box-shadow:0 0 0 3px rgba(13,110,253,0.15);
background:white;

}


/* MOBILE */

@media(max-width:768px){

.search-group{

flex-direction:column;

}

.search-input-wrapper,
.dropdown-wrapper{

width:100%;

}

}

</style>


<script>


let debounceTimer;

document.getElementById("searchInput").addEventListener("keyup",function(){

clearTimeout(debounceTimer);

debounceTimer = setTimeout(function(){

loadProcurements();

},350);

});

let timer;

function loadProcurements(){

let search = document.getElementById('searchInput').value;
let type = document.getElementById('typeFilter').value;

fetch(`/procurements/search?search=${search}&type=${type}`)

.then(response => response.json())

.then(data => {

let html = '';

if(data.length === 0){

html = `<tr>
<td colspan="7" class="text-center py-4">
No procurements found
</td>
</tr>`;

}else{

data.forEach(item => {

let status = '';

let today = new Date();
let closing = new Date(item.closing_date);

if(closing >= today){

status = `<span class="badge bg-success">Open</span>`;

}else{

status = `<span class="badge bg-danger">Closed</span>`;

}

let pdf = '';

if(item.pdf_file){

pdf = `<a href="/storage/${item.pdf_file}" class="download-btn" target="_blank">
<i class="bi bi-download"></i>
</a>`;

}

html += `
<tr>

<td>${item.reference}</td>

<td>
<strong>${item.title}</strong>
<p class="small text-muted">
${item.description.substring(0,120)}...
</p>
</td>

<td>
<span class="badge bg-info">${item.type}</span>
</td>

<td>${item.publish_date}</td>

<td>${item.closing_date}</td>

<td>${status}</td>

<td>${pdf}</td>

</tr>
`;

});

}

document.getElementById('procurementTable').innerHTML = html;

});

}

document.getElementById('searchInput').addEventListener('keyup',function(){

clearTimeout(timer);

timer = setTimeout(loadProcurements,400);

});

document.getElementById('typeFilter').addEventListener('change',loadProcurements);

</script>

@endsection