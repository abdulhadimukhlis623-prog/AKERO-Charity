@extends('frontend.master')

@section('home')
@php
    use App\Models\SiteSetting;
    
    // Fetch site settings
    $siteSettings = SiteSetting::first();
    
    // Get current URL for sharing
    $currentUrl = url()->current();
    $procurementTitle = urlencode($procurement->title ?? 'Procurement Opportunity');
    
    // Contact info from database
    $contactEmail = $siteSettings->email ?? 'procurement@company.org';
    $contactPhone = $siteSettings->phone ?? '+93 700 123 456';
@endphp
<!-- Professional & Advanced Procurement Detail Page -->
<div class="procurement-detail-page-advanced">
    <!-- Hero Section -->
    <div class="procurement-detail-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-badge">
                        <i class="bi bi-briefcase-fill"></i> {{ $procurement->category }}
                    </div>
                    <h1 class="hero-title">{{ $procurement->title }}</h1>
                    <div class="hero-meta">
                        <span><i class="bi bi-building"></i> Procurement Notice</span>
                        <span><i class="bi bi-calendar3"></i> Posted: {{ $procurement->created_at->format('M d, Y') }}</span>
                        <span><i class="bi bi-clock"></i> Deadline: {{ $procurement->deadline->format('M d, Y h:i A') }}</span>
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
        <div class="row g-5" id="mainContentRow">
            <!-- Main Content (Left Column) -->
            <div class="col-lg-8" id="leftColumn">
                <!-- Back Button -->
                <a href="{{ route('frontend.procurement.index') }}" class="back-btn-advanced">
                    <i class="bi bi-arrow-left-short"></i> Back to Opportunities
                </a>

                <!-- Description Section - FIXED TEXT WRAPPING -->
                <div class="detail-card-advanced">
                    <div class="detail-card-header">
                        <div class="header-icon">
                            <i class="bi bi-file-text-fill"></i>
                        </div>
                        <h3>Opportunity Description</h3>
                    </div>
                    <div class="detail-card-body">
                        <div class="description-text">
                            {{ $procurement->description }}
                        </div>
                    </div>
                </div>

                <!-- Requirements & Info Section -->
                <div class="row g-4 mt-2">
                    <div class="col-md-6">
                        <div class="info-card-advanced">
                            <div class="info-card-header">
                                <i class="bi bi-clipboard-check"></i>
                                <h6>Requirements</h6>
                            </div>
                            <div class="info-card-body">
                                <div class="info-row">
                                    <span><i class="bi bi-box-seam"></i> Quantity Required:</span>
                                    <strong>{{ number_format($procurement->quantity_required) }} {{ $procurement->unit }}</strong>
                                </div>
                                <div class="info-row">
                                    <span><i class="bi bi-hourglass-split"></i> Submission Deadline:</span>
                                    <strong class="{{ $procurement->deadline->isPast() ? 'text-danger' : '' }}">
                                        {{ $procurement->deadline->format('F d, Y h:i A') }}
                                    </strong>
                                </div>
                                @if($procurement->estimated_budget)
                                <div class="info-row">
                                    <span><i class="bi bi-cash-stack"></i> Estimated Budget:</span>
                                    <strong>${{ number_format($procurement->estimated_budget, 2) }}</strong>
                                </div>
                                @endif
                                @if($procurement->delivery_location)
                                <div class="info-row">
                                    <span><i class="bi bi-geo-alt"></i> Delivery Location:</span>
                                    <strong>{{ $procurement->delivery_location }}</strong>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card-advanced">
                            <div class="info-card-header">
                                <i class="bi bi-info-circle"></i>
                                <h6>Guidelines</h6>
                            </div>
                            <div class="info-card-body">
                                <ul class="guidelines-list">
                                    <li>All proposals must be submitted before the deadline</li>
                                    <li>Include detailed specifications of your product</li>
                                    <li>Mention delivery timeline clearly</li>
                                    <li>Prices should be in USD, FOB or CIF basis</li>
                                    <li>Attach relevant certifications if any</li>
                                    <li>Include company registration documents</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents Section -->
                @if($procurement->documents && $procurement->documents->count() > 0)
                <div class="detail-card-advanced mt-4">
                    <div class="detail-card-header">
                        <div class="header-icon">
                            <i class="bi bi-files"></i>
                        </div>
                        <h4>Attached Documents</h4>
                    </div>
                    <div class="detail-card-body">
                        <div class="documents-list">
                            @foreach($procurement->documents as $doc)
                            <a href="{{ asset('storage/'.$doc->file) }}" class="document-item" download>
                                <i class="bi bi-file-pdf-fill"></i>
                                <span>{{ $doc->name ?? 'Document ' . $loop->iteration }}</span>
                                <i class="bi bi-download"></i>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar (Right Column) - Sticky -->
            <div class="col-lg-4" id="rightColumn">
                <div class="procurement-sidebar-advanced" id="stickyCard">
                    <!-- Status Card -->
                    <div class="sidebar-widget">
                        <div class="status-card-advanced">
                            <div class="status-icon">
                                @if(!$procurement->deadline->isPast() && $procurement->status == 'published')
                                    <i class="bi bi-check-circle-fill"></i>
                                @else
                                    <i class="bi bi-x-circle-fill"></i>
                                @endif
                            </div>
                            <div class="status-info">
                                <h5>{{ !$procurement->deadline->isPast() && $procurement->status == 'published' ? 'Open for Proposals' : 'Closed' }}</h5>
                                <p>{{ !$procurement->deadline->isPast() && $procurement->status == 'published' ? 'Submit your proposal before the deadline' : 'This opportunity is no longer accepting proposals' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Info Widget -->
                    <div class="sidebar-widget">
                        <h4 class="widget-title">
                            <i class="bi bi-info-circle-fill"></i> Quick Information
                        </h4>
                        <div class="quick-info-list">
                            <div class="quick-info-item">
                                <span>Reference ID:</span>
                                <strong>#{{ str_pad($procurement->id, 6, '0', STR_PAD_LEFT) }}</strong>
                            </div>
                            <div class="quick-info-item">
                                <span>Category:</span>
                                <strong>{{ $procurement->category }}</strong>
                            </div>
                            <div class="quick-info-item">
                                <span>Posted Date:</span>
                                <strong>{{ $procurement->created_at->format('M d, Y') }}</strong>
                            </div>
                            <div class="quick-info-item">
                                <span>Days Remaining:</span>
                                <strong class="{{ $procurement->deadline->isPast() ? 'text-danger' : 'text-success' }}">
                                    @if(!$procurement->deadline->isPast())
                                        {{ now()->diffInDays($procurement->deadline) }} days
                                    @else
                                        Expired
                                    @endif
                                </strong>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Widget -->
                    <div class="sidebar-widget contact-widget">
                        <h4 class="widget-title">
                            <i class="bi bi-headset"></i> Need Help?
                        </h4>
                        <p>For any queries regarding this procurement, please contact our procurement team:</p>
                        <div class="contact-info">
                              <a href="mailto:{{ $contactEmail }}">
            <i class="bi bi-envelope-fill"></i> {{ $contactEmail }}
        </a>
        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}">
            <i class="bi bi-telephone-fill"></i> {{ $contactPhone }}
        </a>
                        </div>
                    </div>

                    <!-- Share Widget -->
                    <div class="sidebar-widget">
                        <h4 class="widget-title">
                            <i class="bi bi-share-fill"></i> Share Opportunity
                        </h4>
                        <div class="share-buttons-advanced">
                             @if(!empty($siteSettings->whatsapp))
        <a target="_blank" href="https://wa.me/?text={{ $procurementTitle }}%20{{ $currentUrl }}" class="share-btn-advanced whatsapp">
            <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
        @endif
        
        @if(!empty($siteSettings->facebook))
        <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}" class="share-btn-advanced facebook">
            <i class="bi bi-facebook"></i> Facebook
        </a>
        @endif
        
        @if(!empty($siteSettings->twitter))
        <a target="_blank" href="https://twitter.com/intent/tweet?text={{ $procurementTitle }}&url={{ $currentUrl }}" class="share-btn-advanced twitter">
            <i class="bi bi-twitter-x"></i> Twitter
        </a>
        @endif
        
        @if(!empty($siteSettings->linkedin))
        <a target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&url={{ $currentUrl }}&title={{ $procurementTitle }}" class="share-btn-advanced linkedin">
            <i class="bi bi-linkedin"></i> LinkedIn
        </a>
        @endif
        
        @if(!empty($siteSettings->instagram))
        <a target="_blank" href="{{ $siteSettings->instagram }}" class="share-btn-advanced instagram">
            <i class="bi bi-instagram"></i> Instagram
        </a>
        @endif
        
        @if(!empty($siteSettings->youtube))
        <a target="_blank" href="{{ $siteSettings->youtube }}" class="share-btn-advanced youtube">
            <i class="bi bi-youtube"></i> YouTube
        </a>
        @endif
        
        <button onclick="copyProcurementLink()" class="share-btn-advanced copy">
            <i class="bi bi-link-45deg"></i> Copy Link
        </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proposal Form Section -->
        @if(!$procurement->deadline->isPast() && $procurement->status == 'published')
        <div class="proposal-form-section">
            <div class="section-header-advanced text-center">
                <span class="section-badge-advanced">
                    <i class="bi bi-send-fill"></i> Submit Proposal
                </span>
                <h2 class="section-title-advanced">Express Your Interest</h2>
                <p class="section-description-advanced">
                    Complete the form below to submit your proposal. All fields marked with <span class="text-danger">*</span> are required.
                </p>
                <div class="title-decoration">
                    <span></span>
                    <i class="bi bi-file-earmark-text-fill"></i>
                    <span></span>
                </div>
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

            <div class="form-card-advanced">
                <form action="{{ route('frontend.procurement.submit', $procurement) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="company_name" class="form-control-advanced @error('company_name') is-invalid @enderror" value="{{ old('company_name') }}" placeholder="Enter your registered company name" required>
                                @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Contact Person <span class="text-danger">*</span></label>
                                <input type="text" name="contact_person" class="form-control-advanced @error('contact_person') is-invalid @enderror" value="{{ old('contact_person') }}" placeholder="Full name" required>
                                @error('contact_person')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control-advanced @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="contact@company.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control-advanced @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="+93 700 123 456" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Product/Service Name <span class="text-danger">*</span></label>
                                <input type="text" name="product_name" class="form-control-advanced @error('product_name') is-invalid @enderror" value="{{ old('product_name') }}" placeholder="Product or service name" required>
                                @error('product_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Quantity Offered <span class="text-danger">*</span></label>
                                <input type="number" name="quantity_offered" class="form-control-advanced @error('quantity_offered') is-invalid @enderror" value="{{ old('quantity_offered') }}" placeholder="Number of units" required>
                                @error('quantity_offered')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Unit Price (USD) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="unit_price" class="form-control-advanced @error('unit_price') is-invalid @enderror" value="{{ old('unit_price') }}" placeholder="0.00" required>
                                @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Delivery Time <span class="text-danger">*</span></label>
                                <input type="text" name="delivery_time" class="form-control-advanced @error('delivery_time') is-invalid @enderror" value="{{ old('delivery_time') }}" placeholder="e.g., 10 days, 2 weeks" required>
                                @error('delivery_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Product Description <span class="text-danger">*</span></label>
                                <textarea name="product_description" class="form-control-advanced @error('product_description') is-invalid @enderror" rows="3" placeholder="Describe your product/service in detail..." required>{{ old('product_description') }}</textarea>
                                @error('product_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Technical Specifications</label>
                                <textarea name="specifications" class="form-control-advanced @error('specifications') is-invalid @enderror" rows="3" placeholder="Technical specs, quality standards, certifications, compliance details...">{{ old('specifications') }}</textarea>
                                @error('specifications')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Warranty Period</label>
                                <input type="text" name="warranty_period" class="form-control-advanced" value="{{ old('warranty_period') }}" placeholder="e.g., 1 year, 6 months">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Proposal Document</label>
                                <div class="file-upload-wrapper">
                                    <input type="file" name="proposal_file" id="proposal_file" class="file-input" accept=".pdf,.doc,.docx">
                                    <label for="proposal_file" class="file-label">
                                        <i class="bi bi-cloud-upload"></i>
                                        <span>Choose file</span>
                                    </label>
                                    <small class="text-muted d-block mt-1">PDF, DOC, DOCX up to 5MB</small>
                                </div>
                                @error('proposal_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group-advanced">
                                <label class="form-label-advanced">Additional Terms & Conditions</label>
                                <textarea name="terms_conditions" class="form-control-advanced" rows="2" placeholder="Any special terms, delivery conditions, payment terms...">{{ old('terms_conditions') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit-advanced">
                            <i class="bi bi-send-fill"></i> Submit Proposal
                            <i class="bi bi-arrow-right-short"></i>
                        </button>
                        <a href="{{ route('frontend.procurement.index') }}" class="btn-cancel-advanced">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
        @elseif($procurement->deadline->isPast())
        <div class="alert alert-warning alert-modern mt-5 text-center">
            <i class="bi bi-clock-history fs-2 d-block mb-2"></i>
            <h5>Deadline Passed</h5>
            <p>This procurement request has passed its submission deadline and is no longer accepting proposals.</p>
            <a href="{{ route('frontend.procurement.index') }}" class="btn btn-outline-warning mt-2">View Other Opportunities</a>
        </div>
        @elseif($procurement->status != 'published')
        <div class="alert alert-secondary alert-modern mt-5 text-center">
            <i class="bi bi-eye-slash fs-2 d-block mb-2"></i>
            <h5>Not Open</h5>
            <p>This request is currently not open for proposals. Please view our active opportunities.</p>
            <a href="{{ route('frontend.procurement.index') }}" class="btn btn-outline-secondary mt-2">View Open Opportunities</a>
        </div>
        @endif
    </div>
</div>

<!-- Copy Notification -->
<div id="copyNotification" class="copy-notification-advanced">
    <i class="bi bi-check-circle-fill"></i>
    Link copied to clipboard!
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

.procurement-detail-page-advanced {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    overflow-x: hidden;
}

/* Hero Section */
.procurement-detail-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    position: relative;
    padding: 70px 0 100px;
    color: white;
    overflow: hidden;
}

.procurement-detail-hero::before {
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
}

.hero-title {
    font-size: 2.5rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 20px;
    line-height: 1.3;
}

.hero-meta {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
    font-size: 0.85rem;
    color: #cbd5e1;
}

.hero-meta span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.hero-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    line-height: 0;
}

/* Container */
.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

/* Back Button */
.back-btn-advanced {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: white;
    padding: 8px 20px;
    border-radius: 50px;
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.85rem;
    margin-bottom: 30px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.back-btn-advanced:hover {
    transform: translateX(-3px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    color: #0a58ca;
}

/* Detail Cards */
.detail-card-advanced {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    margin-bottom: 25px;
}

.detail-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 25px;
    background: linear-gradient(135deg, #f8fafc, #ffffff);
    border-bottom: 2px solid #eef2f6;
}

.header-icon {
    width: 42px;
    height: 42px;
    background: rgba(13, 110, 253, 0.1);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.3rem;
    color: #0d6efd;
}

.detail-card-header h3, .detail-card-header h4 {
    margin: 0;
    font-weight: 700;
    color: #0f172a;
}

.detail-card-body {
    padding: 25px;
}

/* FIX: Description text wrapping - CRITICAL FIX */
.description-text {
    color: #334155;
    line-height: 1.8;
    font-size: 1rem;
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: normal;
    width: 100%;
}

.description-text p {
    margin-bottom: 1em;
}

/* Info Cards */
.info-card-advanced {
    background: white;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    height: 100%;
}

.info-card-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 2px solid #eef2f6;
}

.info-card-header i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.info-card-header h6 {
    margin: 0;
    font-weight: 700;
    color: #0f172a;
    font-size: 0.9rem;
}

.info-card-body {
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px dashed #eef2f6;
    flex-wrap: wrap;
    gap: 8px;
}

.info-row:last-child {
    border-bottom: none;
}

.info-row span {
    font-size: 0.8rem;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.info-row strong {
    font-size: 0.85rem;
    color: #0f172a;
    word-break: break-word;
    text-align: right;
}

.text-danger {
    color: #dc3545 !important;
}

/* Guidelines List */
.guidelines-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.guidelines-list li {
    padding: 8px 0;
    padding-left: 24px;
    position: relative;
    font-size: 0.8rem;
    color: #475569;
    border-bottom: 1px dashed #eef2f6;
    word-wrap: break-word;
}

.guidelines-list li:last-child {
    border-bottom: none;
}

.guidelines-list li:before {
    content: "✓";
    color: #0d6efd;
    position: absolute;
    left: 0;
    font-weight: bold;
}

/* Documents List */
.documents-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.document-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 15px;
    background: #f8fafc;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.3s ease;
    word-wrap: break-word;
}

.document-item:hover {
    background: #eef2ff;
    transform: translateX(5px);
}

.document-item i:first-child {
    font-size: 1.5rem;
    color: #dc3545;
    flex-shrink: 0;
}

.document-item span {
    flex: 1;
    font-size: 0.85rem;
    color: #0f172a;
    word-break: break-word;
}

.document-item i:last-child {
    color: #0d6efd;
    opacity: 0;
    transition: opacity 0.3s ease;
    flex-shrink: 0;
}

.document-item:hover i:last-child {
    opacity: 1;
}

/* Sidebar - Sticky */
.procurement-sidebar-advanced {
    /* No default positioning - handled by JS */
}

.sidebar-widget {
    background: white;
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.widget-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
    padding-bottom: 12px;
    border-bottom: 2px solid #eef2f6;
}

.widget-title i {
    color: #0d6efd;
}

/* Status Card */
.status-card-advanced {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border-radius: 16px;
    background: linear-gradient(135deg, #f8fafc, #ffffff);
}

.status-icon i {
    font-size: 2rem;
}

.status-icon i.bi-check-circle-fill {
    color: #198754;
}

.status-icon i.bi-x-circle-fill {
    color: #dc3545;
}

.status-info h5 {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 5px;
    color: #0f172a;
}

.status-info p {
    font-size: 0.7rem;
    color: #64748b;
    margin: 0;
}

/* Quick Info List */
.quick-info-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.quick-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #eef2f6;
    flex-wrap: wrap;
    gap: 8px;
}

.quick-info-item:last-child {
    border-bottom: none;
}

.quick-info-item span {
    font-size: 0.8rem;
    color: #64748b;
}

.quick-info-item strong {
    font-size: 0.85rem;
    color: #0f172a;
    text-align: right;
}

.text-success {
    color: #198754 !important;
}

/* Contact Widget */
.contact-widget p {
    font-size: 0.8rem;
    color: #64748b;
    margin-bottom: 15px;
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.contact-info a {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.8rem;
    padding: 8px 12px;
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.3s ease;
    word-break: break-word;
}

.contact-info a:hover {
    background: #eef2ff;
    transform: translateX(5px);
}

/* Share Buttons */
.share-buttons-advanced {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.share-btn-advanced {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 15px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
    width: 100%;
}

.share-btn-advanced i {
    font-size: 1rem;
}

.share-btn-advanced.whatsapp {
    background: #25D366;
    color: white;
}

.share-btn-advanced.twitter {
    background: #000000;
    color: white;
}

.share-btn-advanced.facebook {
    background: #1877F2;
    color: white;
}

.share-btn-advanced.linkedin {
    background: #0077B5;
    color: white;
}

.share-btn-advanced.copy {
    background: #64748b;
    color: white;
}

.share-btn-advanced:hover {
    transform: translateX(5px);
    filter: brightness(1.05);
}

/* Proposal Form Section */
.proposal-form-section {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid #eef2f6;
}

.section-header-advanced {
    margin-bottom: 40px;
}

.section-badge-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.section-title-advanced {
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
}

.section-description-advanced {
    color: #64748b;
    max-width: 600px;
    margin: 0 auto;
    font-size: 0.9rem;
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

/* Form Card */
.form-card-advanced {
    background: white;
    border-radius: 24px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.form-group-advanced {
    margin-bottom: 20px;
}

.form-label-advanced {
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 8px;
    color: #0f172a;
    display: block;
}

.form-control-advanced {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}

.form-control-advanced:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

textarea.form-control-advanced {
    resize: vertical;
    min-height: 80px;
}

/* File Upload */
.file-upload-wrapper {
    position: relative;
}

.file-input {
    position: absolute;
    opacity: 0;
    width: 0.1px;
    height: 0.1px;
}

.file-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #f1f5f9;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.85rem;
    color: #475569;
}

.file-label:hover {
    background: #e2e8f0;
}

.file-label i {
    font-size: 1rem;
    color: #0d6efd;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.btn-submit-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #0d6efd, #0099ff);
    color: white;
    padding: 12px 28px;
    border-radius: 50px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-submit-advanced:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.btn-cancel-advanced {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: white;
    color: #64748b;
    padding: 12px 28px;
    border-radius: 50px;
    font-weight: 500;
    text-decoration: none;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}

.btn-cancel-advanced:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

/* Alert Modern */
.alert-modern {
    border-radius: 20px;
    padding: 25px;
    background: white;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

/* Copy Notification */
.copy-notification-advanced {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%) translateY(100px);
    background: #198754;
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.85rem;
    font-weight: 500;
    z-index: 1000;
    transition: transform 0.3s ease;
    opacity: 0;
}

.copy-notification-advanced.show {
    transform: translateX(-50%) translateY(0);
    opacity: 1;
}

/* Responsive */
@media (max-width: 992px) {
    .hero-title {
        font-size: 2rem;
    }
    
    #stickyCard {
        position: relative !important;
        top: 0 !important;
        width: 100% !important;
    }
    
    .form-card-advanced {
        padding: 25px;
    }
}

@media (max-width: 768px) {
    .procurement-detail-hero {
        padding: 50px 0 70px;
    }
    
    .hero-title {
        font-size: 1.6rem;
    }
    
    .hero-meta {
        gap: 15px;
        font-size: 0.7rem;
    }
    
    .detail-card-header {
        padding: 15px 20px;
    }
    
    .detail-card-body {
        padding: 20px;
    }
    
    .description-text {
        font-size: 0.9rem;
    }
    
    .info-row {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .info-row strong {
        text-align: left;
    }
    
    .quick-info-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .quick-info-item strong {
        text-align: left;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn-submit-advanced, .btn-cancel-advanced {
        justify-content: center;
        width: 100%;
    }
    
    .section-title-advanced {
        font-size: 1.5rem;
    }
}

@media (max-width: 576px) {
    .hero-badge {
        font-size: 0.7rem;
    }
    
    .hero-title {
        font-size: 1.3rem;
    }
    
    .back-btn-advanced {
        padding: 6px 16px;
        font-size: 0.75rem;
    }
    
    .widget-title {
        font-size: 1rem;
    }
    
    .share-btn-advanced {
        padding: 6px 12px;
        font-size: 0.7rem;
    }
    
    .form-card-advanced {
        padding: 20px;
    }
    
    .description-text {
        font-size: 0.85rem;
    } 
}

/* Instagram Color */
.share-btn-advanced.instagram {
    background: linear-gradient(45deg, #f09433, #d62976, #962fbf);
    color: white;
}

.share-btn-advanced.instagram:hover {
    background: linear-gradient(45deg, #d6852e, #c21e68, #7a2596);
    transform: translateY(-2px);
}

/* YouTube Color */
.share-btn-advanced.youtube {
    background: #FF0000;
    color: white;
}

.share-btn-advanced.youtube:hover {
    background: #cc0000;
    transform: translateY(-2px);
}
</style>

<!-- Sticky Sidebar JavaScript -->
<script>
(function() {
    'use strict';
    
    function initSticky() {
        // Only run on desktop (992px and above)
        if (window.innerWidth < 992) return;
        
        const stickyElement = document.getElementById('stickyCard');
        const rightColumn = document.getElementById('rightColumn');
        const leftColumn = document.getElementById('leftColumn');
        
        if (!stickyElement || !rightColumn || !leftColumn) return;
        
        // Try to get fixed navbar height - adjust selector as needed
        let headerHeight = 90;
        const header = document.getElementById('ftco-navbar');
        if (header) {
            headerHeight = header.offsetHeight;
        } else if (document.querySelector('.navbar')) {
            headerHeight = document.querySelector('.navbar').offsetHeight;
        } else if (document.querySelector('header')) {
            headerHeight = document.querySelector('header').offsetHeight;
        }
        
        const stickyTopOffset = 20; // Extra offset from header
        
        // Reset styles
        stickyElement.style.position = '';
        stickyElement.style.top = '';
        stickyElement.style.width = '';
        stickyElement.style.left = '';
        
        // Set initial width
        stickyElement.style.width = rightColumn.offsetWidth + 'px';
        
        // Make right column relative for absolute positioning when needed
        rightColumn.style.position = 'relative';
        rightColumn.style.height = 'auto';
        
        function handleScroll() {
            const currentScroll = window.scrollY;
            
            // Get positions relative to document
            const rightColumnRect = rightColumn.getBoundingClientRect();
            const parentTop = rightColumn.parentElement.getBoundingClientRect().top + currentScroll;
            const leftBottom = leftColumn.getBoundingClientRect().bottom + currentScroll;
            const stickyElementHeight = stickyElement.offsetHeight;
            
            // Calculate start position (when card should become sticky)
            const startSticky = parentTop - headerHeight - stickyTopOffset;
            
            // Calculate end position (when to stop sticking to avoid footer)
            const endSticky = leftBottom - stickyElementHeight;
            
            if (currentScroll >= startSticky && currentScroll <= endSticky) {
                // STICKY ZONE - card becomes fixed
                const rightPos = rightColumn.getBoundingClientRect().left;
                stickyElement.style.position = 'fixed';
                stickyElement.style.top = headerHeight + stickyTopOffset + 'px';
                stickyElement.style.left = rightPos + 'px';
                stickyElement.style.width = rightColumn.offsetWidth + 'px';
                stickyElement.style.zIndex = '999';
                stickyElement.style.bottom = 'auto';
            } 
            else if (currentScroll < startSticky) {
                // ABOVE STICKY ZONE - normal relative position
                stickyElement.style.position = 'relative';
                stickyElement.style.top = '0';
                stickyElement.style.left = '0';
                stickyElement.style.width = 'auto';
                stickyElement.style.bottom = 'auto';
            } 
            else if (currentScroll > endSticky) {
                // BELOW STICKY ZONE - absolute at bottom of container
                const bottomOffset = leftColumn.offsetHeight - stickyElementHeight;
                stickyElement.style.position = 'absolute';
                stickyElement.style.top = bottomOffset + 'px';
                stickyElement.style.left = '0';
                stickyElement.style.width = '100%';
                stickyElement.style.bottom = 'auto';
            }
        }
        
        function handleResize() {
            // Reset for mobile
            if (window.innerWidth < 992) {
                stickyElement.style.position = '';
                stickyElement.style.top = '';
                stickyElement.style.width = '';
                stickyElement.style.left = '';
                return;
            }
            // Update width on resize
            setTimeout(function() {
                stickyElement.style.width = rightColumn.offsetWidth + 'px';
                handleScroll();
            }, 100);
        }
        
        // Add event listeners
        window.addEventListener('scroll', handleScroll);
        window.addEventListener('resize', handleResize);
        
        // Initial call
        setTimeout(handleScroll, 50);
        
        // Observe left column content changes to re-calculate positioning
        const observer = new MutationObserver(function() {
            handleResize();
        });
        observer.observe(leftColumn, { childList: true, subtree: true, attributes: true });
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSticky);
    } else {
        initSticky();
    }
    
    // Re-run on window load and orientation change
    window.addEventListener('load', function() {
        setTimeout(initSticky, 100);
    });
    window.addEventListener('orientationchange', function() {
        setTimeout(initSticky, 200);
    });
})();
</script>

<script>
function copyProcurementLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(function() {
        const notification = document.getElementById('copyNotification');
        notification.classList.add('show');
        setTimeout(() => {
            notification.classList.remove('show');
        }, 2000);
    });
}

// Auto-hide alerts after 5 seconds
setTimeout(function() {
    let alerts = document.querySelectorAll('.alert-modern');
    alerts.forEach(alert => {
        if (alert.style) {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }
    });
}, 5000);
</script>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

@endsection