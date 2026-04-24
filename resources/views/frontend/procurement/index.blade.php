@extends('frontend.master')
@section('home')
{{-- Advanced Styling for a Clean, People-Friendly Procurement Page --}}
<style>
    :root {
        --primary-soft: #2c7da0;    /* Trustworthy blue */
        --primary-light: #e9f2f5;   /* Very light background tint */
        --neutral-100: #f8fafc;
        --neutral-200: #eef2f6;
        --neutral-600: #475569;
        --neutral-900: #0f172a;
        --accent-success: #10b981;
        --accent-warning: #f59e0b;
        --accent-danger: #ef4444;
        --card-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
        --hover-shadow: 0 25px 30px -12px rgba(0, 0, 0, 0.1);
    }

    .procurement-header h1 {
        background: linear-gradient(135deg, var(--neutral-900) 0%, var(--primary-soft) 100%);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
        letter-spacing: -0.02em;
    }

    .procurement-header hr {
        height: 4px;
        background: linear-gradient(90deg, var(--primary-soft), #a9d6e5, transparent);
        opacity: 0.6;
        border: 0;
    }

    .procurement-card {
        border-radius: 1.25rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(0px);
        border: 1px solid rgba(0, 0, 0, 0.03);
        box-shadow: var(--card-shadow);
    }

    .procurement-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--hover-shadow);
        border-color: rgba(44, 125, 160, 0.15);
    }

    .category-badge {
        background: var(--primary-light);
        color: var(--primary-soft);
        font-weight: 500;
        letter-spacing: 0.01em;
        border-radius: 40px;
        padding: 0.35rem 1rem;
        font-size: 0.75rem;
        border: 1px solid rgba(44, 125, 160, 0.2);
    }

    .status-badge {
        border-radius: 40px;
        padding: 0.35rem 1rem;
        font-weight: 500;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-open {
        background: #d1fae5;
        color: #065f46;
    }

    .status-closed {
        background: #fee2e2;
        color: #991b1b;
    }

    .info-row {
        border-bottom: 1px dashed var(--neutral-200);
        padding-bottom: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .info-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }

    .btn-proposal {
        background: linear-gradient(95deg, var(--primary-soft) 0%, #1f6392 100%);
        border: none;
        border-radius: 60px;
        padding: 0.7rem 1rem;
        font-weight: 600;
        transition: all 0.25s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .btn-proposal:hover {
        transform: scale(0.98);
        background: linear-gradient(95deg, #246e8f 0%, #1a546d 100%);
        box-shadow: 0 4px 12px rgba(44,125,160,0.25);
    }

    .btn-disabled {
        background: var(--neutral-200);
        border: none;
        border-radius: 60px;
        color: var(--neutral-600);
        font-weight: 500;
        cursor: not-allowed;
    }

    /* Pagination custom */
    .pagination .page-link {
        color: var(--primary-soft);
        border-radius: 50px;
        margin: 0 4px;
        border: 1px solid var(--neutral-200);
        transition: all 0.2s;
    }

    .pagination .page-item.active .page-link {
        background: var(--primary-soft);
        border-color: var(--primary-soft);
        color: white;
    }

    .pagination .page-link:hover {
        background: var(--primary-light);
        color: var(--primary-soft);
        transform: translateY(-1px);
    }

    /* empty state */
    .empty-state-icon {
        font-size: 4rem;
        background: var(--neutral-100);
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 60px;
        margin: 0 auto 1.5rem;
        color: var(--neutral-600);
    }

    /* alert modern */
    .alert-modern {
        border: none;
        border-radius: 1rem;
        backdrop-filter: blur(8px);
        background: rgba(255,255,255,0.95);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    @media (max-width: 768px) {
        .procurement-header h1 {
            font-size: 1.8rem;
        }
        .procurement-card {
            margin-bottom: 0.5rem;
        }
    }
</style>

<div class="container py-4 py-lg-5">
    {{-- Header Section with elegant gradient --}}
    <div class="row mb-4 mb-lg-5 procurement-header">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold mb-3">Procurement Opportunities</h1>
            <p class="lead text-secondary-emphasis fw-normal">Browse open requests & submit your proposals</p>
            <hr class="w-25 mx-auto">
        </div>
    </div>
    
    {{-- Alert Messages with fresh design --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show alert-modern shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show alert-modern shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    {{-- Cards Grid --}}
    <div class="row g-4">
        @forelse($items as $item)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 procurement-card border-0">
                <div class="card-body p-4">
                    {{-- Top badges row --}}
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <span class="category-badge">
                            <i class="bi bi-tag-fill me-1" style="font-size: 0.7rem;"></i> {{ $item->category }}
                        </span>
                        <span class="status-badge {{ $item->deadline->isPast() ? 'status-closed' : 'status-open' }}">
                            @if(!$item->deadline->isPast() && $item->status == 'published')
                                <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> Open
                            @else
                                <i class="bi bi-lock-fill me-1" style="font-size: 0.65rem;"></i> Closed
                            @endif
                        </span>
                    </div>
                    
                    {{-- Title & Description --}}
                    <h5 class="card-title fw-bold text-dark mb-2">{{ $item->title }}</h5>
                    <p class="card-text text-secondary small lh-base mb-3">{{ Str::limit($item->description, 90) }}</p>
                    
                    {{-- Details with neat rows --}}
                    <div class="mt-3 mb-4">
                        <div class="info-row d-flex justify-content-between align-items-center">
                            <span class="text-secondary small"><i class="bi bi-cube me-1"></i> Quantity:</span>
                            <strong class="text-dark">{{ number_format($item->quantity_required) }} {{ $item->unit }}</strong>
                        </div>
                        <div class="info-row d-flex justify-content-between align-items-center">
                            <span class="text-secondary small"><i class="bi bi-calendar-event me-1"></i> Deadline:</span>
                            <strong class="{{ $item->deadline->isPast() ? 'text-danger' : 'text-dark' }}">
                                {{ $item->deadline->format('F d, Y') }}
                                @if($item->deadline->isPast())
                                    <span class="badge bg-danger-subtle text-danger ms-1">Expired</span>
                                @endif
                            </strong>
                        </div>
                        @if($item->estimated_budget)
                        <div class="info-row d-flex justify-content-between align-items-center">
                            <span class="text-secondary small"><i class="bi bi-currency-dollar me-1"></i> Est. Budget:</span>
                            <strong class="text-dark">${{ number_format($item->estimated_budget, 2) }}</strong>
                        </div>
                        @endif
                        @if($item->delivery_location)
                        <div class="info-row d-flex justify-content-between align-items-center">
                            <span class="text-secondary small"><i class="bi bi-geo-alt me-1"></i> Location:</span>
                            <strong class="text-dark">{{ Str::limit($item->delivery_location, 25) }}</strong>
                        </div>
                        @endif
                    </div>
                    
                    {{-- Action Button --}}
                    @if(!$item->deadline->isPast() && $item->status == 'published')
                        <a href="{{ route('frontend.procurement.show', $item) }}" class="btn btn-proposal w-100 text-white">
                            <i class="bi bi-send-fill me-2"></i> Submit Proposal
                        </a>
                    @else
                        <button class="btn btn-disabled w-100" disabled>
                            <i class="bi bi-x-circle me-2"></i> Closed for Proposals
                        </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        {{-- Enhanced Empty State --}}
        <div class="col-12">
            <div class="text-center py-5 my-5">
                <div class="empty-state-icon mx-auto">
                    <i class="bi bi-inbox"></i>
                </div>
                <h4 class="fw-semibold text-dark mt-3">No Open Procurement Requests</h4>
                <p class="text-secondary px-3 px-md-5">We're preparing new opportunities for you. Check back soon or subscribe to get notified.</p>
                <button class="btn btn-outline-secondary mt-3 rounded-pill px-4" onclick="window.location.reload();">
                    <i class="bi bi-arrow-repeat me-2"></i> Refresh
                </button>
            </div>
        </div>
        @endforelse
    </div>
    
    {{-- Pagination with modern styling --}}
    @if($items->hasPages())
    <div class="row mt-5 pt-3">
        <div class="col-12 d-flex justify-content-center">
            {{ $items->onEachSide(1)->links() }}
        </div>
    </div>
    @endif
</div>
@endsection