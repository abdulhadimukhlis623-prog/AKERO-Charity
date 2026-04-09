@extends('frontend.master')

@section('home')

<link rel="stylesheet" href="{{ asset('frontend/css/project/category.css') }}">


<!-- HERO SECTION -->
<section class="category-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="breadcrumb-custom">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <span>What We Do</span>
                </li>
                <li class="breadcrumb-item active">
                    {{ $category->name }}
                </li>
            </ol>
        </nav>

        <h1 class="hero-title">{{ $category->name }}</h1>
        <p class="hero-desc">
            {{ $category->description }}
        </p>
    </div>
</section>


<section class="container py-5">

    <!-- STATISTICS -->
    <div class="row g-4 mb-5">

        <div class="col-lg-4 col-md-6">
            <div class="modern-stat-card">
                <div class="stat-icon bg-primary">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <h2>{{ $totalProjects }}+</h2>
                <p>Total Projects Implemented</p>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="modern-stat-card">
                <div class="stat-icon bg-success">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <h2>{{ $categoryProjectsCount }}</h2>
                <p>Projects in {{ $category->name }}</p>
            </div>
        </div>

        <div class="col-lg-4 col-md-12">
            <div class="modern-stat-card">
                <div class="stat-icon bg-warning">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h2>{{ number_format($totalBeneficiaries) }}</h2>
                <p>Beneficiaries Reached</p>
            </div>
        </div>

    </div>


    <div class="row g-4">

        <!-- SIDEBAR -->
        <div class="col-lg-3">

            <div class="sidebar-card">

                <input type="text" id="search"
                       class="form-control modern-input mb-4"
                       placeholder="Search project...">

                <h6 class="mb-3 fw-bold">Project Status</h6>

                <ul class="status-filter">
                    <li><a href="#" class="filter active" data-status="all">All</a></li>
                    <li><a href="#" class="filter" data-status="completed">Completed</a></li>
                    <li><a href="#" class="filter" data-status="ongoing">Ongoing</a></li>
                    <li><a href="#" class="filter" data-status="planned">Planned</a></li>
                </ul>

            </div>

        </div>


        <!-- PROJECT TABLE -->
        <div class="col-lg-9">

            <div class="table-card">

                <div class="table-responsive">
                    <table class="table modern-table align-middle"
                           id="projectsTable">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Donor</th>
                                <th>Duration</th>
                                <th>Beneficiaries</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($projects as $project)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $project->title }}
                                </td>
                                <td>{{ $project->donor->name }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($project->start_date)->format('M Y') }}
                                    -
                                    {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M Y') : 'Ongoing' }}
                                </td>
                                <td>
                                    {{ number_format($project->beneficiaries) }}
                                </td>
                                <td>
                                    <span class="status-badge {{ $project->status }}">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('project.details',$project->slug) }}"
                                       class="btn-view">
                                       View →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

            </div>

        </div>

    </div>

</section>
<!-- AJAX SEARCH -->
<script>

document.getElementById('search').addEventListener('keyup',function(){
    fetchData();
});

document.querySelectorAll('.filter').forEach(btn=>{
    btn.addEventListener('click',function(e){
        e.preventDefault();
        document.querySelectorAll('.filter').forEach(b=>b.classList.remove('active'));
        this.classList.add('active');
        fetchData(this.dataset.status);
    });
});

function fetchData(status='all'){
    let search = document.getElementById('search').value;

    fetch("{{ route('category.search',$category->slug) }}?search="+search+"&status="+status)
    .then(res=>res.json())
    .then(data=>{
        let table='';
        data.forEach(project=>{
            table+=`
            <tr>
                <td class="fw-semibold">${project.title}</td>
                <td>${project.donor.name}</td>
                <td>${project.start_date} - ${project.end_date ?? 'Ongoing'}</td>
                <td>${project.beneficiaries}</td>
                <td><span class="status-badge ${project.status}">${project.status}</span></td>
                <td><a href="/project/${project.slug}" class="btn-view">View →</a></td>
            </tr>
            `;
        });
        document.querySelector('#projectsTable tbody').innerHTML=table;
    });
}

</script>

@endsection