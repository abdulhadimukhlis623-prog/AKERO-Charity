@extends('frontend.master')

@section('home')

<!-- Professional & Advanced Policies Page -->
<div class="policies-page-advanced">
    <!-- Hero Section -->
    <div class="policies-hero-advanced">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-file-text-fill"></i> Governance
                    </div>
                    <h1 class="hero-title">Policies</h1>
                    <p class="hero-description">
                        Access our organizational policies, guidelines, and governance documents
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">{{ $policies->count() }}+</span>
                            <span class="stat-label">Active Policies</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">{{ $types->count() }}</span>
                            <span class="stat-label">Policy Categories</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">100%</span>
                            <span class="stat-label">Transparent</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
                <path fill="#f8f9fa" fill-opacity="1" d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"></path>
            </svg>
        </div>
    </div>

    <div class="container py-5">
        <!-- Section Header -->
        <div class="section-header text-center">
            <span class="section-badge">Our Governance</span>
            <h2 class="section-title">Policies & Guidelines</h2>
            <p class="section-description">
                Comprehensive policies and guidelines that govern our operations, ensuring transparency, 
                accountability, and adherence to the highest standards.
            </p>
            <div class="title-decoration">
                <span></span>
                <i class="bi bi-file-earmark-text-fill"></i>
                <span></span>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="search-filter-card">
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="search-wrapper">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" class="form-control search-input" 
                               placeholder="Search by policy title or description...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="filter-wrapper">
                        <i class="bi bi-funnel-fill"></i>
                        <select id="type" class="form-select filter-select">
                            <option value="">All Policy Types</option>
                            @foreach($types as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Policies Table -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="policy-table-advanced">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Policy Title</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Description</th>
                            <th>Document</th>
                        </tr>
                    </thead>
                    <tbody id="policyTable">
                        @foreach($policies as $policy)
                        <tr>
                            <td data-label="#">01</td>
                            <td data-label="Policy Title" class="policy-title">{{ $policy->title }}</td>
                            <td data-label="Type">
                                <span class="type-badge">{{ $policy->type }}</span>
                            </td>
                            <td data-label="Status">
                                <span class="status-badge {{ $policy->status == 'Public' ? 'status-public' : 'status-protected' }}">
                                    <i class="bi {{ $policy->status == 'Public' ? 'bi-unlock-fill' : 'bi-lock-fill' }}"></i>
                                    {{ $policy->status }}
                                </span>
                            </td>
                            <td data-label="Description">{{ Str::limit($policy->description, 90) }}</td>
                            <td data-label="Document">
                                @if($policy->document)
                                    <a href="{{ asset($policy->document) }}" target="_blank" class="doc-link">
                                        <i class="bi bi-file-pdf-fill"></i>
                                        View Document
                                        <i class="bi bi-arrow-right-short"></i>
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
            
            @if($policies->count() == 0)
            <div class="empty-state">
                <i class="bi bi-inbox-fill"></i>
                <h5>No policies found</h5>
                <p>Try adjusting your search or filter criteria</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Advanced Styling -->
<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.policies-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.policies-hero-advanced {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 80px 0 100px;
    color: white;
    overflow: hidden;
}

.policies-hero-advanced::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
    opacity: 0.1;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
    margin-bottom: 25px;
    color: white;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #ffffff 0%, #94a3b8 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-bottom: 20px;
}

.hero-description {
    font-size: 1.2rem;
    color: #cbd5e1;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.6;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 50px;
    margin-top: 40px;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 800;
    color: #ffc107;
}

.stat-label {
    font-size: 0.85rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    line-height: 0;
}

/* Section Header */
.section-header {
    margin-bottom: 50px;
}

.section-badge {
    display: inline-block;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.section-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 15px;
}

.section-description {
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.title-decoration {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 20px;
}

.title-decoration span {
    width: 40px;
    height: 2px;
    background: linear-gradient(90deg, #0d6efd, #86b7fe);
    border-radius: 2px;
}

.title-decoration i {
    color: #0d6efd;
    font-size: 1.2rem;
}

/* Search and Filter Card */
.search-filter-card {
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    margin-bottom: 35px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.search-wrapper {
    position: relative;
}

.search-wrapper i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    z-index: 1;
}

.search-input {
    padding-left: 45px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    height: 48px;
    font-size: 0.9rem;
}

.search-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    outline: none;
}

.filter-wrapper {
    position: relative;
}

.filter-wrapper i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    z-index: 1;
}

.filter-select {
    padding-left: 45px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    height: 48px;
    font-size: 0.9rem;
    background-color: white;
    cursor: pointer;
}

.filter-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    outline: none;
}

/* Table Card */
.table-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

/* Policy Table */
.policy-table-advanced {
    width: 100%;
    border-collapse: collapse;
}

.policy-table-advanced thead th {
    background: #f8fafc;
    padding: 18px 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #475569;
    border-bottom: 1px solid #eef2f6;
}

.policy-table-advanced tbody tr {
    transition: all 0.3s ease;
    border-bottom: 1px solid #f0f0f0;
}

.policy-table-advanced tbody tr:hover {
    background: #f8fafc;
}

.policy-table-advanced tbody td {
    padding: 18px 20px;
    font-size: 0.9rem;
    color: #334155;
    vertical-align: middle;
}

.policy-title {
    font-weight: 600;
    color: #0f172a;
}

.type-badge {
    display: inline-block;
    padding: 4px 12px;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 500;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-public {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.status-protected {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.doc-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 16px;
    background: #0d6efd;
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.doc-link:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
    color: white;
}

.doc-link i {
    font-size: 0.85rem;
}

.doc-link i:last-child {
    transition: transform 0.3s ease;
}

.doc-link:hover i:last-child {
    transform: translateX(3px);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-state h5 {
    color: #64748b;
    margin-bottom: 8px;
}

.empty-state p {
    color: #94a3b8;
}

/* Responsive Design */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-description {
        font-size: 1rem;
    }
    
    .section-title {
        font-size: 1.8rem;
    }
    
    .search-filter-card {
        padding: 20px;
    }
    
    .policy-table-advanced thead th {
        padding: 15px;
        font-size: 0.75rem;
    }
    
    .policy-table-advanced tbody td {
        padding: 15px;
        font-size: 0.85rem;
    }
}

@media (max-width: 768px) {
    .policies-hero-advanced {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 1.8rem;
    }
    
    .hero-description {
        font-size: 0.9rem;
        padding: 0 20px;
    }
    
    .hero-stats {
        gap: 25px;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .section-title {
        font-size: 1.5rem;
    }
    
    /* Make table responsive - stack on mobile */
    .policy-table-advanced thead {
        display: none;
    }
    
    .policy-table-advanced tbody tr {
        display: block;
        margin-bottom: 15px;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        padding: 15px;
    }
    
    .policy-table-advanced tbody td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border: none;
    }
    
    .policy-table-advanced tbody td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #0f172a;
        font-size: 0.8rem;
        margin-right: 15px;
        min-width: 100px;
    }
    
    .policy-table-advanced tbody td:last-child {
        border-bottom: none;
    }
    
    .type-badge, .status-badge {
        padding: 3px 10px;
    }
    
    .doc-link {
        padding: 4px 12px;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.75rem;
        padding: 6px 16px;
    }
    
    .hero-title {
        font-size: 1.5rem;
    }
    
    .section-badge {
        font-size: 0.7rem;
    }
    
    .section-title {
        font-size: 1.3rem;
    }
    
    .search-filter-card {
        padding: 15px;
    }
    
    .search-input, .filter-select {
        height: 42px;
        font-size: 0.8rem;
    }
    
    .policy-table-advanced tbody td::before {
        min-width: 80px;
        font-size: 0.75rem;
    }
    
    .doc-link {
        font-size: 0.7rem;
        padding: 3px 10px;
    }
}

/* Container Fix */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Bootstrap Icons fallback */
.bi {
    display: inline-block;
}
</style>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- AJAX Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const typeSelect = document.getElementById('type');
    
    function fetchPolicies() {
        const search = searchInput.value;
        const type = typeSelect.value;
        
        fetch(`{{ route('policies.filter') }}?search=${encodeURIComponent(search)}&type=${encodeURIComponent(type)}`)
            .then(res => res.json())
            .then(data => {
                let html = '';
                if (data.length === 0) {
                    document.querySelector('.policy-table-advanced tbody').innerHTML = `
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 60px 20px;">
                                <div class="empty-state">
                                    <i class="bi bi-inbox-fill"></i>
                                    <h5>No policies found</h5>
                                    <p>Try adjusting your search or filter criteria</p>
                                </div>
                            </td>
                        </tr>
                    `;
                    return;
                }
                
                data.forEach((policy, index) => {
                    const statusClass = policy.status === 'Public' ? 'status-public' : 'status-protected';
                    const statusIcon = policy.status === 'Public' ? 'bi-unlock-fill' : 'bi-lock-fill';
                    
                    html += `
                        <tr>
                            <td data-label="#">${String(index + 1).padStart(2, '0')}</td>
                            <td data-label="Policy Title" class="policy-title">${escapeHtml(policy.title)}</td>
                            <td data-label="Type">
                                <span class="type-badge">${escapeHtml(policy.type)}</span>
                            </td>
                            <td data-label="Status">
                                <span class="status-badge ${statusClass}">
                                    <i class="bi ${statusIcon}"></i>
                                    ${escapeHtml(policy.status)}
                                </span>
                            </td>
                            <td data-label="Description">${escapeHtml(policy.description.substring(0, 90))}${policy.description.length > 90 ? '...' : ''}</td>
                            <td data-label="Document">
                                ${policy.document ? 
                                    `<a href="/${policy.document}" target="_blank" class="doc-link">
                                        <i class="bi bi-file-pdf-fill"></i>
                                        View Document
                                        <i class="bi bi-arrow-right-short"></i>
                                    </a>` : 
                                    '<span class="text-muted">N/A</span>'
                                }
                            </td>
                        </tr>
                    `;
                });
                
                document.querySelector('.policy-table-advanced tbody').innerHTML = html;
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
    
    searchInput.addEventListener('input', fetchPolicies);
    typeSelect.addEventListener('change', fetchPolicies);
});
</script>

@endsection