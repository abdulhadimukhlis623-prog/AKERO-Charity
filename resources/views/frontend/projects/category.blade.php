@extends('frontend.master')

@section('home')

<!-- ================= HERO SECTION ================= -->
<section class="category-hero">
    <div class="container">
      

        <div class="hero-content text-center mt-4">
            <span class="ellipse-title">Our Programs</span>
            <h1 class="hero-title display-3 fw-bold mt-3">{{ $category->name }}</h1>
            <p class="hero-desc lead mx-auto">
                {{ $category->description }}
            </p>
            <div class="title-divider"></div>
        </div>
    </div>
</section>

<!-- ================= STATISTICS SECTION ================= -->
<section class="statistics-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="modern-stat-card">
                    <div class="stat-icon-wrapper">
                        <div class="stat-icon bg-primary">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                    </div>
                    <div class="stat-content">
                        <h2 class="stat-number">{{ $totalProjects }}+</h2>
                        <p class="stat-label">Total Projects Implemented</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="modern-stat-card">
                    <div class="stat-icon-wrapper">
                        <div class="stat-icon bg-success">
                            <i class="bi bi-folder2-open"></i>
                        </div>
                    </div>
                    <div class="stat-content">
                        <h2 class="stat-number">{{ $categoryProjectsCount }}</h2>
                        <p class="stat-label">Projects in {{ $category->name }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="modern-stat-card">
                    <div class="stat-icon-wrapper">
                        <div class="stat-icon bg-warning">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <div class="stat-content">
                        <h2 class="stat-number">{{ number_format($totalBeneficiaries) }}</h2>
                        <p class="stat-label">Beneficiaries Reached</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= PROJECTS SECTION ================= -->
<section class="projects-section">
    <div class="container">
        <div class="row g-4">

            <!-- SIDEBAR -->
            <div class="col-lg-3">
                <div class="sidebar-card">
                    <div class="sidebar-header">
                        <i class="bi bi-funnel-fill"></i>
                        <h5>Filter Projects</h5>
                    </div>

                    <div class="search-wrapper mb-4">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" id="search" class="form-control modern-input" placeholder="Search project by title...">
                    </div>

                    <h6 class="filter-title">Project Status</h6>
                    <ul class="status-filter">
                        <li><a href="#" class="filter active" data-status="all">All Projects</a></li>
                        <li><a href="#" class="filter" data-status="completed">Completed</a></li>
                        <li><a href="#" class="filter" data-status="ongoing">Ongoing</a></li>
                        <li><a href="#" class="filter" data-status="planned">Planned</a></li>
                    </ul>

                    <div class="sidebar-footer">
                        <i class="bi bi-info-circle"></i>
                        <small>{{ $categoryProjectsCount }} projects found</small>
                    </div>
                </div>
            </div>

            <!-- PROJECT TABLE -->
            <div class="col-lg-9">
                <div class="table-card">
                    <div class="table-header">
                        <div class="header-left">
                            <i class="bi bi-table"></i>
                            <span>Projects List</span>
                        </div>
                        <div class="header-right">
                            <span class="record-count">Showing {{ $projects->count() }} records</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table modern-table align-middle" id="projectsTable">
                            <thead>
                                <tr>
                                    <th>Project Title</th>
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
                                    <td class="fw-semibold project-title">
                                        <div class="title-wrapper">
                                            <i class="bi bi-folder-fill"></i>
                                            {{ $project->title }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="donor-name">
                                            <i class="bi bi-building"></i>
                                            {{ $project->donor->name }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="duration-info">
                                            <i class="bi bi-calendar3"></i>
                                            {{ \Carbon\Carbon::parse($project->start_date)->format('M Y') }}
                                            -
                                            {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M Y') : 'Ongoing' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="beneficiary-count">
                                            <i class="bi bi-people-fill"></i>
                                            {{ number_format($project->beneficiaries->count()) }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $project->status }}">
                                            @if($project->status == 'completed')
                                                <i class="bi bi-check-circle-fill"></i>
                                            @elseif($project->status == 'ongoing')
                                                <i class="bi bi-play-circle-fill"></i>
                                            @else
                                                <i class="bi bi-clock-fill"></i>
                                            @endif
                                            {{ ucfirst($project->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('project.details', $project->slug) }}" class="btn-view">
                                            View Details <i class="bi bi-arrow-right-short"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($projects->count() == 0)
                    <div class="empty-state">
                        <i class="bi bi-inbox-fill"></i>
                        <h5>No projects found</h5>
                        <p>Try adjusting your search or filter criteria</p>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= CUSTOM STYLES ================= -->
<style>
    /* ===== GLOBAL RESET ===== */
    .category-hero, .statistics-section, .projects-section {
        padding: 60px 0;
        overflow-x: hidden;
    }

    @media (max-width: 768px) {
        .category-hero, .statistics-section, .projects-section {
            padding: 40px 0;
        }
    }

    /* ===== HERO SECTION ===== */
    .category-hero {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        position: relative;
    }

    .breadcrumb-custom {
        margin-bottom: 20px;
    }

    .breadcrumb-custom .breadcrumb-item a {
        color: #0d6efd;
        text-decoration: none;
        font-weight: 500;
    }

    .breadcrumb-custom .breadcrumb-item.active {
        color: #6c757d;
    }

    .ellipse-title {
        display: inline-block;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .hero-title {
        background: linear-gradient(135deg, #1e2a3a, #0d6efd);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
    }

    .hero-desc {
        max-width: 800px;
        color: #4a5568;
        font-size: 1.1rem;
        line-height: 1.7;
    }

    .title-divider {
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, #0d6efd, #86b7fe);
        margin: 20px auto 0;
        border-radius: 3px;
    }

    /* ===== STATISTICS CARDS ===== */
    .modern-stat-card {
        background: white;
        border-radius: 24px;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
    }

    .modern-stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
    }

    .stat-icon-wrapper {
        flex-shrink: 0;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        font-size: 1.8rem;
        color: white;
    }

    .stat-icon.bg-primary {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
    }

    .stat-icon.bg-success {
        background: linear-gradient(135deg, #198754, #157347);
    }

    .stat-icon.bg-warning {
        background: linear-gradient(135deg, #ffc107, #ff9f00);
    }

    .stat-content {
        flex: 1;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: #1e2a3a;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #6c757d;
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    /* ===== SIDEBAR ===== */
    .sidebar-card {
        background: white;
        border-radius: 24px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 20px;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .sidebar-header i {
        font-size: 1.3rem;
        color: #0d6efd;
    }

    .sidebar-header h5 {
        margin: 0;
        font-weight: 700;
        color: #1e2a3a;
    }

    .search-wrapper {
        position: relative;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
        z-index: 1;
    }

    .modern-input {
        padding-left: 45px;
        border-radius: 50px;
        border: 1px solid #e0e4e8;
        background: #f8f9fa;
        transition: all 0.3s ease;
    }

    .modern-input:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        background: white;
    }

    .filter-title {
        font-weight: 700;
        margin-bottom: 15px;
        color: #1e2a3a;
    }

    .status-filter {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .status-filter li {
        margin-bottom: 10px;
    }

    .status-filter li a {
        display: block;
        padding: 10px 15px;
        color: #4a5568;
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .status-filter li a:hover {
        background: #f8f9fa;
        color: #0d6efd;
    }

    .status-filter li a.active {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: white;
    }

    .sidebar-footer {
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #6c757d;
        font-size: 0.85rem;
    }

    /* ===== TABLE CARD ===== */
    .table-card {
        background: white;
        border-radius: 24px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
        flex-wrap: wrap;
        gap: 10px;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .header-left i {
        font-size: 1.3rem;
        color: #0d6efd;
    }

    .header-left span {
        font-weight: 600;
        color: #1e2a3a;
    }

    .record-count {
        background: #f8f9fa;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        color: #6c757d;
    }

    /* Modern Table */
    .modern-table {
        margin-bottom: 0;
    }

    .modern-table thead th {
        background: #f8f9fa;
        padding: 15px;
        font-weight: 600;
        color: #1e2a3a;
        border-bottom: 2px solid #e0e4e8;
        font-size: 0.9rem;
    }

    .modern-table tbody td {
        padding: 16px 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    .project-title .title-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .project-title .title-wrapper i {
        color: #0d6efd;
        font-size: 1.1rem;
    }

    .donor-name {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .donor-name i {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .duration-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }

    .duration-info i {
        color: #6c757d;
    }

    .beneficiary-count {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .beneficiary-count i {
        color: #ffc107;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .status-badge.completed {
        background: rgba(25, 135, 84, 0.1);
        color: #198754;
    }

    .status-badge.ongoing {
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }

    .status-badge.planned {
        background: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }

    /* View Button */
    .btn-view {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 16px;
        background: transparent;
        border: 1px solid #dee2e6;
        border-radius: 50px;
        color: #1e2a3a;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-view:hover {
        background: #0d6efd;
        border-color: #0d6efd;
        color: white;
    }

    .btn-view:hover i {
        transform: translateX(3px);
    }

    .btn-view i {
        transition: transform 0.3s ease;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 50px 20px;
    }

    .empty-state i {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 15px;
    }

    .empty-state h5 {
        color: #6c757d;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #adb5bd;
        margin-bottom: 0;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .modern-stat-card {
            padding: 20px;
        }
        
        .stat-number {
            font-size: 1.5rem;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-desc {
            font-size: 1rem;
        }
        
        .sidebar-card {
            position: relative;
            top: 0;
        }
        
        .table-card {
            padding: 20px;
        }
        
        .modern-table thead th {
            font-size: 0.8rem;
            padding: 12px;
        }
        
        .modern-table tbody td {
            padding: 12px;
            font-size: 0.85rem;
        }
        
        .btn-view {
            padding: 4px 12px;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 576px) {
        .modern-stat-card {
            flex-direction: column;
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.8rem;
        }
        
        .table-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .modern-table thead {
            display: none;
        }
        
        .modern-table tbody tr {
            display: block;
            margin-bottom: 20px;
            border: 1px solid #f0f0f0;
            border-radius: 16px;
            padding: 15px;
        }
        
        .modern-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: none;
            padding: 8px 0;
        }
        
        .modern-table tbody td:before {
            content: attr(data-label);
            font-weight: 600;
            margin-right: 15px;
            color: #1e2a3a;
        }
    }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modern-stat-card {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
    }

    .modern-stat-card:nth-child(1) { animation-delay: 0.1s; }
    .modern-stat-card:nth-child(2) { animation-delay: 0.2s; }
    .modern-stat-card:nth-child(3) { animation-delay: 0.3s; }

    .sidebar-card {
        animation: fadeInUp 0.6s ease forwards;
        animation-delay: 0.1s;
        opacity: 0;
    }

    .table-card {
        animation: fadeInUp 0.6s ease forwards;
        animation-delay: 0.2s;
        opacity: 0;
    }
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- AJAX SEARCH SCRIPT -->
<script>
document.getElementById('search').addEventListener('keyup', function() {
    fetchData();
});

document.querySelectorAll('.filter').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.filter').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        fetchData(this.dataset.status);
    });
});

function fetchData(status = 'all') {
    let search = document.getElementById('search').value;
    let categorySlug = '{{ $category->slug }}';
    
    fetch("{{ url('/category') }}/" + categorySlug + "/search?search=" + encodeURIComponent(search) + "&status=" + status)
    .then(res => res.json())
    .then(data => {
        let table = '';
        if (data.length === 0) {
            document.querySelector('#projectsTable tbody').innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="empty-state-mini">
                            <i class="bi bi-inbox-fill"></i>
                            <p>No projects found</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }
        
        data.forEach(project => {
            let statusBadge = '';
            let statusIcon = '';
            
            if (project.status === 'completed') {
                statusIcon = '<i class="bi bi-check-circle-fill"></i>';
                statusBadge = 'completed';
            } else if (project.status === 'ongoing') {
                statusIcon = '<i class="bi bi-play-circle-fill"></i>';
                statusBadge = 'ongoing';
            } else {
                statusIcon = '<i class="bi bi-clock-fill"></i>';
                statusBadge = 'planned';
            }
            
            table += `
                <tr>
                    <td data-label="Project Title" class="fw-semibold project-title">
                        <div class="title-wrapper">
                            <i class="bi bi-folder-fill"></i>
                            ${escapeHtml(project.title)}
                        </div>
                    </td>
                    <td data-label="Donor">
                        <span class="donor-name">
                            <i class="bi bi-building"></i>
                            ${escapeHtml(project.donor.name)}
                        </span>
                    </td>
                    <td data-label="Duration">
                        <div class="duration-info">
                            <i class="bi bi-calendar3"></i>
                            ${project.start_date} - ${project.end_date || 'Ongoing'}
                        </div>
                    </td>
                    <td data-label="Beneficiaries">
                        <div class="beneficiary-count">
                            <i class="bi bi-people-fill"></i>
                            ${Number(project.beneficiaries).toLocaleString()}
                        </div>
                    </td>
                    <td data-label="Status">
                        <span class="status-badge ${statusBadge}">
                            ${statusIcon} ${project.status.charAt(0).toUpperCase() + project.status.slice(1)}
                        </span>
                    </td>
                    <td data-label="Action">
                        <a href="/project/${project.slug}" class="btn-view">
                            View Details <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </td>
                </tr>
            `;
        });
        document.querySelector('#projectsTable tbody').innerHTML = table;
        
        // Update record count
        document.querySelector('.record-count').textContent = `Showing ${data.length} records`;
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

@endsection