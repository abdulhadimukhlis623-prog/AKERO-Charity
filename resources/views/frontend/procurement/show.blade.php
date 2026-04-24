@extends('frontend.master')
@section('home')
{{-- Advanced Styling for Procurement Detail Page --}}
<style>
    :root {
        --primary-soft: #2c7da0;
        --primary-light: #e9f2f5;
        --primary-lighter: #f4f9fc;
        --neutral-100: #f8fafc;
        --neutral-200: #eef2f6;
        --neutral-600: #475569;
        --neutral-700: #334155;
        --neutral-900: #0f172a;
        --accent-success: #10b981;
        --card-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
        --hover-shadow: 0 25px 30px -12px rgba(0, 0, 0, 0.1);
    }

    .detail-card {
        border-radius: 1.5rem;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        transition: all 0.3s ease;
        background: white;
    }

    .detail-header {
        background: linear-gradient(135deg, #ffffff 0%, var(--primary-lighter) 100%);
        border-bottom: 1px solid rgba(44, 125, 160, 0.1);
    }

    .category-badge {
        background: var(--primary-light);
        color: var(--primary-soft);
        font-weight: 600;
        border-radius: 40px;
        padding: 0.4rem 1.2rem;
        font-size: 0.8rem;
        border: 1px solid rgba(44, 125, 160, 0.2);
    }

    .info-box {
        background: var(--neutral-100);
        border-radius: 1rem;
        padding: 1.25rem;
        transition: all 0.2s;
        border: 1px solid var(--neutral-200);
    }

    .info-box:hover {
        background: white;
        border-color: rgba(44, 125, 160, 0.2);
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }

    .info-box h6 {
        color: var(--primary-soft);
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-size: 1rem;
        font-weight: 700;
        color: var(--neutral-900);
    }

    .requirements-list {
        list-style: none;
        padding-left: 0;
    }
    .requirements-list li {
        padding: 0.5rem 0;
        padding-left: 1.5rem;
        position: relative;
        border-bottom: 1px dashed var(--neutral-200);
    }
    .requirements-list li:last-child {
        border-bottom: none;
    }
    .requirements-list li:before {
        content: "✓";
        color: var(--primary-soft);
        position: absolute;
        left: 0;
        font-weight: bold;
    }

    .form-control, .form-select {
        border-radius: 0.75rem;
        border: 1px solid var(--neutral-200);
        padding: 0.7rem 1rem;
        transition: all 0.2s;
        background: white;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-soft);
        box-shadow: 0 0 0 3px rgba(44, 125, 160, 0.1);
        outline: none;
    }
    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
        color: var(--neutral-700);
    }
    .btn-submit {
        background: linear-gradient(95deg, var(--primary-soft) 0%, #1f6392 100%);
        border: none;
        border-radius: 60px;
        padding: 0.8rem 2rem;
        font-weight: 600;
        transition: all 0.25s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(44,125,160,0.3);
        background: linear-gradient(95deg, #246e8f 0%, #1a546d 100%);
    }
    .btn-secondary-custom {
        border-radius: 60px;
        padding: 0.8rem 2rem;
        background: white;
        border: 1px solid var(--neutral-200);
        color: var(--neutral-600);
        font-weight: 500;
        transition: all 0.2s;
    }
    .btn-secondary-custom:hover {
        background: var(--neutral-100);
        border-color: var(--neutral-300);
        color: var(--neutral-900);
    }
    .breadcrumb-custom {
        background: transparent;
        padding: 0;
    }
    .breadcrumb-custom .breadcrumb-item a {
        color: var(--neutral-600);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }
    .breadcrumb-custom .breadcrumb-item a:hover {
        color: var(--primary-soft);
    }
    .breadcrumb-custom .breadcrumb-item.active {
        color: var(--primary-soft);
        font-weight: 500;
    }
    .alert-modern {
        border: none;
        border-radius: 1rem;
        backdrop-filter: blur(4px);
        background: rgba(255,255,255,0.96);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        padding: 1rem 1.25rem;
    }
    hr.divider-light {
        background: linear-gradient(90deg, transparent, var(--neutral-200), transparent);
        height: 1px;
        border: 0;
    }
    @media (max-width: 768px) {
        .info-box {
            margin-bottom: 1rem;
        }
        .btn-submit, .btn-secondary-custom {
            width: 100%;
            margin: 0.25rem 0;
        }
        .detail-card .card-body {
            padding: 1.25rem;
        }
    }
</style>

<div class="container py-4 py-lg-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            {{-- Main Card --}}
            <div class="card detail-card shadow-sm">
                {{-- Card Header with Breadcrumb --}}
                <div class="card-header detail-header py-3 px-4 px-lg-5">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-custom mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('frontend.procurement.index') }}"><i class="bi bi-grid-3x3-gap-fill me-1"></i> Procurement</a></li>
                            <li class="breadcrumb-item active truncate" style="max-width: 300px;">{{ Str::limit($procurement->title, 50) }}</li>
                        </ol>
                    </nav>
                </div>
                
                {{-- Card Body --}}
                <div class="card-body p-4 p-lg-5">
                    {{-- Header Info --}}
                    <div class="mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                            <span class="category-badge">
                                <i class="bi bi-folder2-open me-1"></i> {{ $procurement->category }}
                            </span>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> Posted: {{ $procurement->created_at->format('M d, Y') }}</small>
                        </div>
                        
                        <h2 class="fw-bold mb-3 text-dark">{{ $procurement->title }}</h2>
                        <p class="lead text-secondary-emphasis">{{ $procurement->description }}</p>
                        
                        {{-- Details Row (Two columns with modern info boxes) --}}
                        <div class="row g-4 mt-2">
                            {{-- Left Column --}}
                            <div class="col-md-6">
                                <div class="info-box h-100">
                                    <h6 class="fw-bold text-uppercase small mb-3"><i class="bi bi-clipboard-check me-2"></i> REQUIREMENTS</h6>
                                    <hr class="divider-light mt-0 mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-1 border-bottom border-light">
                                        <span class="text-muted"><i class="bi bi-box-seam me-2"></i>Quantity Required:</span>
                                        <strong class="info-value">{{ number_format($procurement->quantity_required) }} {{ $procurement->unit }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-1 border-bottom border-light">
                                        <span class="text-muted"><i class="bi bi-hourglass-split me-2"></i>Submission Deadline:</span>
                                        <strong class="info-value {{ $procurement->deadline->isPast() ? 'text-danger' : '' }}">
                                            {{ $procurement->deadline->format('F d, Y h:i A') }}
                                            @if($procurement->deadline->isPast())
                                                <span class="badge bg-danger-subtle text-danger ms-2 small">Expired</span>
                                            @endif
                                        </strong>
                                    </div>
                                    @if($procurement->estimated_budget)
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted"><i class="bi bi-cash-stack me-2"></i>Estimated Budget:</span>
                                        <strong class="info-value">${{ number_format($procurement->estimated_budget, 2) }}</strong>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            {{-- Right Column --}}
                            <div class="col-md-6">
                                <div class="info-box h-100" style="background: rgba(44,125,160,0.02);">
                                    <h6 class="fw-bold text-uppercase small mb-3"><i class="bi bi-info-circle-fill me-2"></i> GUIDELINES</h6>
                                    <hr class="divider-light mt-0 mb-3">
                                    <ul class="requirements-list mb-0">
                                        <li>All proposals must be submitted before the deadline</li>
                                        <li>Include detailed specifications of your product</li>
                                        <li>Mention delivery timeline clearly</li>
                                        <li>Prices should be in USD, FOB or CIF basis</li>
                                        <li>Attach relevant certifications if any</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Proposal Form or Blocked Messages --}}
                    @if(!$procurement->deadline->isPast() && $procurement->status == 'published')
                        <div class="mt-5 pt-3">
                            <div class="border-top pt-4">
                                <h4 class="fw-bold mb-1">Submit Your Proposal</h4>
                                <p class="text-muted small mb-4">Complete the form below to express your interest. All fields marked with <span class="text-danger">*</span> are required.</p>
                            </div>
                            
                            @if($errors->any())
                                <div class="alert alert-danger alert-modern mb-4">
                                    <i class="bi bi-exclamation-octagon-fill me-2"></i> Please correct the errors below:
                                    <ul class="mb-0 mt-2 ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            <form action="{{ route('frontend.procurement.submit', $procurement) }}" method="POST" id="proposalForm">
                                @csrf
                                <div class="row g-4">
                                    {{-- Column 1 --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                            <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name') }}" placeholder="Enter your registered company name" required>
                                            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Contact Person <span class="text-danger">*</span></label>
                                            <input type="text" name="contact_person" class="form-control @error('contact_person') is-invalid @enderror" value="{{ old('contact_person') }}" placeholder="Full name" required>
                                            @error('contact_person')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="contact@company.com" required>
                                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="+1234567890" required>
                                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    
                                    {{-- Column 2 --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                            <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror" value="{{ old('product_name') }}" placeholder="Product / Service name" required>
                                            @error('product_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Quantity Offered <span class="text-danger">*</span></label>
                                            <input type="number" name="quantity_offered" class="form-control @error('quantity_offered') is-invalid @enderror" value="{{ old('quantity_offered') }}" placeholder="Number of units" required>
                                            @error('quantity_offered')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Unit Price (USD) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" name="unit_price" class="form-control @error('unit_price') is-invalid @enderror" value="{{ old('unit_price') }}" placeholder="0.00" required>
                                            @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Delivery Time <span class="text-danger">*</span></label>
                                            <input type="text" name="delivery_time" class="form-control @error('delivery_time') is-invalid @enderror" placeholder="e.g., 10 days, 2 weeks" value="{{ old('delivery_time') }}" required>
                                            @error('delivery_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    
                                    {{-- Full width fields --}}
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Product Description <span class="text-danger">*</span></label>
                                            <textarea name="product_description" class="form-control @error('product_description') is-invalid @enderror" rows="3" placeholder="Describe your product/service in detail..." required>{{ old('product_description') }}</textarea>
                                            @error('product_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Detailed Specifications</label>
                                            <textarea name="specifications" class="form-control @error('specifications') is-invalid @enderror" rows="3" placeholder="Technical specs, quality standards, certifications, compliance details...">{{ old('specifications') }}</textarea>
                                            @error('specifications')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Warranty Period</label>
                                            <input type="text" name="warranty_period" class="form-control" placeholder="e.g., 1 year, 6 months" value="{{ old('warranty_period') }}">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Additional Terms & Conditions</label>
                                            <textarea name="terms_conditions" class="form-control" rows="2" placeholder="Any special terms, delivery conditions, payment terms...">{{ old('terms_conditions') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-5 d-flex flex-wrap gap-3 justify-content-between align-items-center">
                                    <button type="submit" class="btn btn-submit text-white px-5">
                                        <i class="bi bi-send-fill me-2"></i> Submit Proposal
                                    </button>
                                    <a href="{{ route('frontend.procurement.index') }}" class="btn btn-secondary-custom">
                                        <i class="bi bi-arrow-left me-2"></i> Back to Opportunities
                                    </a>
                                </div>
                            </form>
                        </div>
                    @elseif($procurement->deadline->isPast())
                        <div class="alert alert-warning alert-modern mt-5 d-flex align-items-center">
                            <i class="bi bi-clock-history fs-4 me-3"></i>
                            <div>
                                <strong class="d-block">Deadline Passed</strong>
                                This procurement request has passed its submission deadline and is no longer accepting proposals.
                            </div>
                        </div>
                    @elseif($procurement->status != 'published')
                        <div class="alert alert-secondary alert-modern mt-5 d-flex align-items-center">
                            <i class="bi bi-eye-slash fs-4 me-3"></i>
                            <div>
                                <strong class="d-block">Not Open</strong>
                                This request is currently not open for proposals. Please check our active opportunities.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Optional: Auto-hide alerts after 5 seconds --}}
@if(session('success') || session('error') || $errors->any())
<script>
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert-modern');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>
@endif
@endsection