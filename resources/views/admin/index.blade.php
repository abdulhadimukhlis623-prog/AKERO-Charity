@extends('admin.dashboard')

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --card-shadow: 0 10px 40px rgba(0,0,0,0.05);
        --card-hover-shadow: 0 20px 60px rgba(0,0,0,0.1);
    }

    .stat-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 1.5rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
        height: 100%;
        border: 1px solid rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--card-hover-shadow);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-info {
        flex: 1;
    }

    .stat-info h3 {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0 0 0.25rem 0;
        color: #1a2c3e;
        line-height: 1.2;
    }

    .stat-info p {
        color: #6c757d;
        font-size: 0.875rem;
        margin: 0;
        font-weight: 500;
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        margin-left: 1rem;
        flex-shrink: 0;
    }

    /* Individual icon background colors */
    .stat-icon.bg-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .stat-icon.bg-success {
        background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
    }
    
    .stat-icon.bg-info {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        color: #333;
    }
    
    .stat-icon.bg-warning {
        background: linear-gradient(135deg, #ffe259 0%, #ffa751 100%);
    }
    
    .stat-icon.bg-danger {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
    }
    
    .stat-icon.bg-secondary {
        background: linear-gradient(135deg, #868f96 0%, #596164 100%);
    }

    .chart-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 1.5rem;
        box-shadow: var(--card-shadow);
        height: 100%;
        transition: all 0.3s ease;
    }

    .chart-card:hover {
        box-shadow: var(--card-hover-shadow);
    }

    .chart-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a2c3e;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .chart-title i {
        color: #667eea;
        font-size: 1.25rem;
    }

    .section-header {
        margin-bottom: 1.5rem;
        margin-top: 2rem;
    }

    .section-header:first-of-type {
        margin-top: 0;
    }

    .section-header h2 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1a2c3e;
        position: relative;
        padding-left: 1rem;
        margin-bottom: 0;
    }

    .section-header h2::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 20px;
        background: var(--primary-gradient);
        border-radius: 2px;
    }

    /* Chart Container Styles */
    .chart-container {
        position: relative;
        height: 280px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    canvas {
        max-height: 100%;
        width: auto !important;
    }

    @media (max-width: 768px) {
        .stat-info h3 {
            font-size: 1.25rem;
        }
        
        .stat-icon {
            width: 44px;
            height: 44px;
            font-size: 1.25rem;
        }
        
        .stat-card {
            padding: 1rem;
        }
        
        .chart-container {
            height: 220px;
        }
    }
</style>

<div class="container-fluid px-4 py-4">
    {{-- Welcome Section --}}
    <div class="backend-header mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="fw-bold mb-1" style="font-size: 1.75rem; color: #1a2c3e;">Dashboard Overview</h1>
                <p class="text-muted mb-0">Welcome back! Here's what's happening with your organization.</p>
            </div>
            <div class="d-flex gap-2">
                <span class="badge bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                    <i class="fas fa-calendar-alt me-1"></i> {{ now()->format('F j, Y') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Row 1: Core Metrics (Most Important) --}}
    <div class="section-header">
        <h2>Core Metrics</h2>
    </div>
    <div class="row g-4 mb-4">
        <!-- Total Projects -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $projects->total() }}</h3>
                    <p>Total Projects</p>
                </div>
                <div class="stat-icon bg-primary">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Donors -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $donors->count() }}</h3>
                    <p>Total Donors</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Staff -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $staff->count() }}</h3>
                    <p>Total Staff</p>
                </div>
                <div class="stat-icon bg-info">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Categories -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $categories->count() }}</h3>
                    <p>Total Categories</p>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="fas fa-tags"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2: Project Status & Activity Metrics --}}
    <div class="section-header">
        <h2>Project & Activity Status</h2>
    </div>
    <div class="row g-4 mb-4">
        <!-- Ongoing Projects -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $projects->where('status', 'ongoing')->count() }}</h3>
                    <p>Ongoing Projects</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-play-circle"></i>
                </div>
            </div>
        </div>
        
        <!-- Completed Projects -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $projects->where('status', 'completed')->count() }}</h3>
                    <p>Completed Projects</p>
                </div>
                <div class="stat-icon bg-info">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        
        <!-- Planned Projects -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $projects->where('status', 'planned')->count() }}</h3>
                    <p>Planned Projects</p>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="fas fa-calendar-alt"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Jobs -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $totalJobs }}</h3>
                    <p>Total Jobs</p>
                </div>
                <div class="stat-icon bg-primary">
                    <i class="fas fa-briefcase"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 3: Active Statuses --}}
    <div class="section-header">
        <h2>Active Statuses</h2>
    </div>
    <div class="row g-4 mb-4">
        <!-- Active Categories -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $categories->where('status', 1)->count() }}</h3>
                    <p>Active Categories</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        
        <!-- Active Staff -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $staff->where('status', 1)->count() }}</h3>
                    <p>Active Staff</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
        
        <!-- Active Donors -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $donors->where('status', 1)->count() }}</h3>
                    <p>Active Donors</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
        
        <!-- Active Leaders -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $activeLeadersCount }}</h3>
                    <p>Active Leaders</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 4: Inactive Statuses --}}
    <div class="section-header">
        <h2>Inactive Statuses</h2>
    </div>
    <div class="row g-4 mb-4">
        <!-- Inactive Categories -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $categories->where('status', 0)->count() }}</h3>
                    <p>Inactive Categories</p>
                </div>
                <div class="stat-icon bg-secondary">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        
        <!-- Inactive Staff -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $staff->where('status', 0)->count() }}</h3>
                    <p>Inactive Staff</p>
                </div>
                <div class="stat-icon bg-secondary">
                    <i class="fas fa-user-clock"></i>
                </div>
            </div>
        </div>
        
        <!-- Inactive Donors -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $donors->where('status', 0)->count() }}</h3>
                    <p>Inactive Donors</p>
                </div>
                <div class="stat-icon bg-secondary">
                    <i class="fas fa-user-clock"></i>
                </div>
            </div>
        </div>
        
        <!-- Inactive Leaders -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $inactiveLeadersCount }}</h3>
                    <p>Inactive Leaders</p>
                </div>
                <div class="stat-icon bg-secondary">
                    <i class="fas fa-user-clock"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 5: Procurement & Communications --}}
    <div class="section-header">
        <h2>Procurement & Communications</h2>
    </div>
    <div class="row g-4 mb-4">
        <!-- Total Procurement Requests -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $procurementItems->total() }}</h3>
                    <p>Procurement Requests</p>
                </div>
                <div class="stat-icon bg-primary">
                    <i class="fas fa-clipboard-list"></i>
                </div>
            </div>
        </div>
        
        <!-- Published Procurement -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $procurementItems->where('status', 'published')->count() }}</h3>
                    <p>Published Tenders</p>
                </div>
                <div class="stat-icon bg-info">
                    <i class="fas fa-megaphone"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Proposals -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $procurementItems->sum('proposals_count') }}</h3>
                    <p>Total Proposals</p>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="fas fa-envelope-paper"></i>
                </div>
            </div>
        </div>
        
        <!-- Purchased Items -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $procurementItems->where('is_purchased', true)->count() }}</h3>
                    <p>Purchased Items</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-cart-check"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 6: Messages & Applications --}}
    <div class="row g-4 mb-4">
        <!-- Total Messages -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $totalMessages }}</h3>
                    <p>Total Messages</p>
                </div>
                <div class="stat-icon bg-primary">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
        </div>
        
        <!-- Unread Messages -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $unreadMessages }}</h3>
                    <p>Unread Messages</p>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="fas fa-envelope-open"></i>
                </div>
            </div>
        </div>
        
        <!-- Replied Messages -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $repliedMessages }}</h3>
                    <p>Replied Messages</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-reply-all"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Applications -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $totalApplications }}</h3>
                    <p>Job Applications</p>
                </div>
                <div class="stat-icon bg-info">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 7: Job Applications Status --}}
    <div class="section-header">
        <h2>Job Applications Status</h2>
    </div>
    <div class="row g-4 mb-4">
        <!-- Pending Applications -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $applications->where('status', 'pending')->count() }}</h3>
                    <p>Pending Applications</p>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        
        <!-- Accepted Applications -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $applications->where('status', 'accepted')->count() }}</h3>
                    <p>Accepted Applications</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        
        <!-- Rejected Applications -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $applications->where('status', 'rejected')->count() }}</h3>
                    <p>Rejected Applications</p>
                </div>
                <div class="stat-icon bg-danger">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>
        
        <!-- Active Jobs -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $activeJobs }}</h3>
                    <p>Active Jobs</p>
                </div>
                <div class="stat-icon bg-success">
                    <i class="fas fa-briefcase"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 8: Leaders & Departments --}}
    <div class="section-header">
        <h2>Leadership & Departments</h2>
    </div>
    <div class="row g-4 mb-4">
        <!-- Total Leaders -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $totalLeaders }}</h3>
                    <p>Total Leaders</p>
                </div>
                <div class="stat-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        
        <!-- Departments -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $departments->count() }}</h3>
                    <p>Departments</p>
                </div>
                <div class="stat-icon bg-info">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
        </div>
        
        <!-- Expiring Soon Jobs -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $expiringSoon }}</h3>
                    <p>Jobs Expiring Soon</p>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        
        <!-- Leadership Groups -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>{{ $leadershipGroups->count() }}</h3>
                    <p>Leadership Groups</p>
                </div>
                <div class="stat-icon bg-secondary">
                    <i class="fas fa-flag-checkered"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="section-header">
        <h2>Analytics Overview</h2>
    </div>
    <div class="row g-4 mb-4">
        <!-- Project Status Distribution Chart -->
        <div class="col-xl-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="fas fa-chart-pie"></i>
                    <span>Project Status Distribution</span>
                </div>
                <div class="chart-container">
                    <canvas id="projectStatusChart" width="400" height="280"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Active vs Inactive Users Chart -->
        <div class="col-xl-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="fas fa-chart-bar"></i>
                    <span>Active vs Inactive (Staff, Donors, Leaders)</span>
                </div>
                <div class="chart-container">
                    <canvas id="userActivityChart" width="500" height="280"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Job Applications Status Chart -->
        <div class="col-xl-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="fas fa-chart-line"></i>
                    <span>Job Applications Overview</span>
                </div>
                <div class="chart-container">
                    <canvas id="applicationsChart" width="400" height="280"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Procurement Status Chart -->
        <div class="col-xl-6">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="fas fa-chart-donut"></i>
                    <span>Procurement Status</span>
                </div>
                <div class="chart-container">
                    <canvas id="procurementChart" width="400" height="280"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Project Status Chart - Slim Doughnut
        const projectCtx = document.getElementById('projectStatusChart').getContext('2d');
        new Chart(projectCtx, {
            type: 'doughnut',
            data: {
                labels: ['Ongoing', 'Completed', 'Planned'],
                datasets: [{
                    data: [
                        {{ $projects->where('status', 'ongoing')->count() }},
                        {{ $projects->where('status', 'completed')->count() }},
                        {{ $projects->where('status', 'planned')->count() }}
                    ],
                    backgroundColor: ['#28a745', '#17a2b8', '#ffc107'],
                    borderWidth: 0,
                    cutout: '65%',
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 11,
                                weight: '500'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 10,
                        titleFont: {
                            size: 12
                        },
                        bodyFont: {
                            size: 11
                        },
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10
                    }
                }
            }
        });
        
        // User Activity Chart - Slim Bar Chart with Thin Bars
        const userCtx = document.getElementById('userActivityChart').getContext('2d');
        new Chart(userCtx, {
            type: 'bar',
            data: {
                labels: ['Staff', 'Donors', 'Leaders'],
                datasets: [
                    {
                        label: 'Active',
                        data: [
                            {{ $staff->where('status', 1)->count() }},
                            {{ $donors->where('status', 1)->count() }},
                            {{ $activeLeadersCount }}
                        ],
                        backgroundColor: '#28a745',
                        borderRadius: 6,
                        barPercentage: 0.55,
                        categoryPercentage: 0.7,
                        borderWidth: 0,
                    },
                    {
                        label: 'Inactive',
                        data: [
                            {{ $staff->where('status', 0)->count() }},
                            {{ $donors->where('status', 0)->count() }},
                            {{ $inactiveLeadersCount }}
                        ],
                        backgroundColor: '#dc3545',
                        borderRadius: 6,
                        barPercentage: 0.55,
                        categoryPercentage: 0.7,
                        borderWidth: 0,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'rectRounded',
                            padding: 15,
                            font: {
                                size: 11,
                                weight: '500'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.raw}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: true,
                            color: 'rgba(0,0,0,0.04)',
                            drawBorder: false,
                            lineWidth: 1,
                        },
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 10
                            },
                            padding: 8
                        },
                        title: {
                            display: false
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                size: 11,
                                weight: '500'
                            },
                            padding: 8
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10,
                        left: 5,
                        right: 5
                    }
                }
            }
        });
        
        // Applications Chart - Slim Pie Chart
        const appCtx = document.getElementById('applicationsChart').getContext('2d');
        new Chart(appCtx, {
            type: 'pie',
            data: {
                labels: ['Pending', 'Accepted', 'Rejected'],
                datasets: [{
                    data: [
                        {{ $applications->where('status', 'pending')->count() }},
                        {{ $applications->where('status', 'accepted')->count() }},
                        {{ $applications->where('status', 'rejected')->count() }}
                    ],
                    backgroundColor: ['#ffc107', '#28a745', '#dc3545'],
                    borderWidth: 0,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 11,
                                weight: '500'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10
                    }
                }
            }
        });
        
        // Procurement Chart - Slim Doughnut
        const procCtx = document.getElementById('procurementChart').getContext('2d');
        new Chart(procCtx, {
            type: 'doughnut',
            data: {
                labels: ['Published', 'Purchased', 'Other'],
                datasets: [{
                    data: [
                        {{ $procurementItems->where('status', 'published')->count() }},
                        {{ $procurementItems->where('is_purchased', true)->count() }},
                        {{ $procurementItems->total() - $procurementItems->where('status', 'published')->count() }}
                    ],
                    backgroundColor: ['#17a2b8', '#28a745', '#6c757d'],
                    borderWidth: 0,
                    cutout: '65%',
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 11,
                                weight: '500'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10
                    }
                }
            }
        });
    });
</script>
@endsection