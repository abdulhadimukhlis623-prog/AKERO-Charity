@extends('admin.dashboard')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="backend-header mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="page-title">Donor Details</h1>
                <p class="page-subtitle">View complete information about the donor</p>
            </div>
            <a href="{{ route('donors.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Donors</span>
            </a>
        </div>
    </div>

    <!-- Details Card -->
    <div class="details-card">
        <div class="details-card-header">
            <div class="header-icon">
                <i class="fas fa-hand-holding-heart"></i>
            </div>
            <div class="header-title">
                <h3>{{ $donor->name }}</h3>
                <p>Donor Information</p>
            </div>
            <div class="header-status">
                @if($donor->status)
                    <span class="status-badge active">
                        <i class="fas fa-check-circle"></i> Active
                    </span>
                @else
                    <span class="status-badge inactive">
                        <i class="fas fa-ban"></i> Inactive
                    </span>
                @endif
            </div>
        </div>

        <div class="details-card-body">
            <div class="row g-5">
                <!-- Image Column -->
                <div class="col-lg-4">
                    <div class="image-preview-card">
                        <div class="image-preview-header">
                            <i class="fas fa-image"></i>
                            <span>Donor Photo</span>
                        </div>
                        <div class="image-preview-body">
                            @if($donor->photo)
                                <img src="{{ asset('storage/'.$donor->photo) }}" alt="{{ $donor->name }}" class="preview-image">
                            @else
                                <div class="no-image-placeholder">
                                    <i class="fas fa-hand-holding-heart"></i>
                                    <span>No Image Available</span>
                                    <small>No photo has been uploaded for this donor</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Details Column -->
                <div class="col-lg-8">
                    <div class="info-card">
                        <div class="info-card-header">
                            <i class="fas fa-info-circle"></i>
                            <h5>Basic Information</h5>
                        </div>
                        <div class="info-card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <div class="info-label">
                                            <i class="fas fa-user"></i>
                                            Donor Name
                                        </div>
                                        <div class="info-value">{{ $donor->name }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <div class="info-label">
                                            <i class="fas fa-envelope"></i>
                                            Email Address
                                        </div>
                                        <div class="info-value">{{ $donor->email ?? '-' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <div class="info-label">
                                            <i class="fas fa-phone"></i>
                                            Phone Number
                                        </div>
                                        <div class="info-value">{{ $donor->phone ?? '-' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <div class="info-label">
                                            <i class="fas fa-building"></i>
                                            Organization
                                        </div>
                                        <div class="info-value">{{ $donor->organization ?? '-' }}</div>
                                    </div>
                                </div>
                                <class="col-md-6">
                                    <div class="info-row">
                                        <div class="info-label">
                                            <i class="fas fa-tag"></i>
                                            Category
                                        </div>
                                        <div class="info-value">
                                            <span class="category-badge">{{ $donor->category->name ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <div class="info-label">
                                            <i class="fas fa-map-marker-alt"></i>
                                            Province
                                        </div>
                                        <div class="info-value">
                                            <span class="province-badge">{{ $donor->province->name ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="info-row">
                                        <div class="info-label">
                                            <i class="fas fa-location-dot"></i>
                                            Address
                                        </div>
                                        <div class="info-value address-value">
                                            {{ $donor->address ?? 'No address provided' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <div class="info-label">
                                            <i class="fas fa-calendar-alt"></i>
                                            Created Date
                                        </div>
                                        <div class="info-value">{{ $donor->created_at ? $donor->created_at->format('F d, Y h:i A') : 'N/A' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <div class="info-label">
                                            <i class="fas fa-edit"></i>
                                            Last Updated
                                        </div>
                                        <div class="info-value">{{ $donor->updated_at ? $donor->updated_at->format('F d, Y h:i A') : 'N/A' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons-card">
                        <a href="{{ route('donors.edit', $donor->id) }}" class="btn-edit-action">
                            <i class="fas fa-edit"></i>
                            Edit Donor
                        </a>
                        <button onclick="deleteDonor({{ $donor->id }})" class="btn-delete-action">
                            <i class="fas fa-trash-alt"></i>
                            Delete Donor
                        </button>
                        <a href="{{ route('donors.index') }}" class="btn-secondary-action">
                            <i class="fas fa-arrow-left"></i>
                            Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Section - Donations (Optional) -->
    @if(isset($donations) && $donations->count() > 0)
    <div class="related-card mt-4">
        <div class="related-card-header">
            <i class="fas fa-hand-holding-usd"></i>
            <h5>Donation History</h5>
            <span class="related-count">{{ $donations->count() }} donations</span>
        </div>
        <div class="related-card-body">
            <div class="table-responsive">
                <table class="related-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Project</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donations->take(5) as $donation)
                        <tr>
                            <td>{{ $donation->created_at->format('M d, Y') }}</td>
                            <td class="amount">${{ number_format($donation->amount, 2) }}</td>
                            <td>{{ $donation->project->title ?? 'General Donation' }}</td>
                            <td><span class="donation-status completed">Completed</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($donations->count() > 5)
            <div class="text-center mt-3">
                <a href="{{ route('donations.index', ['donor_id' => $donor->id]) }}" class="view-all-link">
                    View all {{ $donations->count() }} donations <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>

<style>
/* Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');

/* Backend Styling */
.backend-header {
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
}

.page-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 5px;
}

.page-subtitle {
    color: #64748b;
    margin: 0;
    font-size: 0.85rem;
}

.btn-back {
    background: #f1f5f9;
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: #475569;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-back:hover {
    background: #e2e8f0;
    transform: translateX(-3px);
    color: #0f172a;
}

/* Details Card */
.details-card {
    background: white;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.details-card-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.header-icon i {
    font-size: 1.8rem;
    color: #ffc107;
}

.header-title h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 5px;
    font-size: 1.5rem;
}

.header-title p {
    color: #94a3b8;
    margin: 0;
    font-size: 0.8rem;
}

.header-status {
    margin-left: auto;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 20px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.8rem;
}

.status-badge.active {
    background: rgba(25, 135, 84, 0.15);
    color: #198754;
}

.status-badge.inactive {
    background: rgba(108, 117, 125, 0.15);
    color: #6c757d;
}

/* Details Card Body */
.details-card-body {
    padding: 35px;
}

/* Image Preview Card */
.image-preview-card {
    background: #f8fafc;
    border-radius: 24px;
    overflow: hidden;
    height: 100%;
}

.image-preview-header {
    background: #f1f5f9;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.image-preview-header i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.image-preview-header span {
    font-weight: 600;
    color: #0f172a;
}

.image-preview-body {
    padding: 30px;
    text-align: center;
}

.preview-image {
    width: 100%;
    max-height: 220px;
    object-fit: contain;
    border-radius: 16px;
}

.no-image-placeholder {
    padding: 50px 20px;
    text-align: center;
}

.no-image-placeholder i {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 15px;
    display: block;
}

.no-image-placeholder span {
    display: block;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 5px;
}

.no-image-placeholder small {
    color: #94a3b8;
    font-size: 0.7rem;
}

/* Info Card */
.info-card {
    background: #f8fafc;
    border-radius: 24px;
    overflow: hidden;
    height: 100%;
}

.info-card-header {
    background: #f1f5f9;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.info-card-header i {
    font-size: 1.1rem;
    color: #0d6efd;
}

.info-card-header h5 {
    font-weight: 600;
    color: #0f172a;
    margin: 0;
}

.info-card-body {
    padding: 20px;
}

.info-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 0;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    width: 120px;
    font-size: 0.8rem;
    color: #64748b;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.info-label i {
    width: 20px;
    color: #0d6efd;
}

.info-value {
    flex: 1;
    font-weight: 500;
    color: #0f172a;
    word-break: break-word;
}

.address-value {
    font-weight: 400;
    color: #475569;
    line-height: 1.6;
}

.category-badge {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
}

.province-badge {
    background: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
}

/* Action Buttons Card */
.action-buttons-card {
    margin-top: 25px;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-edit-action {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    border: none;
    padding: 12px 28px;
    border-radius: 50px;
    color: #1e2a3a;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-edit-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
    color: #1e2a3a;
}

.btn-delete-action {
    background: linear-gradient(135deg, #dc3545, #c82333);
    border: none;
    padding: 12px 28px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.btn-delete-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
}

.btn-secondary-action {
    background: #f1f5f9;
    border: none;
    padding: 12px 28px;
    border-radius: 50px;
    color: #475569;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-secondary-action:hover {
    background: #e2e8f0;
    transform: translateX(-3px);
    color: #0f172a;
}

/* Related Card */
.related-card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.related-card-header {
    background: #f8fafc;
    padding: 18px 25px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #eef2f6;
}

.related-card-header i {
    font-size: 1.2rem;
    color: #0d6efd;
}

.related-card-header h5 {
    font-weight: 700;
    margin: 0;
    color: #0f172a;
}

.related-count {
    margin-left: auto;
    background: #eef2ff;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    color: #0d6efd;
}

.related-card-body {
    padding: 25px;
}

/* Related Table */
.related-table {
    width: 100%;
    border-collapse: collapse;
}

.related-table thead th {
    padding: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #64748b;
    border-bottom: 1px solid #eef2f6;
    text-align: left;
}

.related-table tbody td {
    padding: 12px;
    font-size: 0.85rem;
    color: #334155;
    border-bottom: 1px solid #eef2f6;
}

.related-table tbody tr:last-child td {
    border-bottom: none;
}

.related-table .amount {
    font-weight: 600;
    color: #198754;
}

.donation-status {
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-block;
}

.donation-status.completed {
    background: rgba(25, 135, 84, 0.1);
    color: #198754;
}

.view-all-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #0d6efd;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.view-all-link:hover {
    gap: 10px;
}

/* Responsive */
@media (max-width: 992px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .details-card-header {
        flex-direction: column;
        text-align: center;
    }
    
    .header-status {
        margin-left: 0;
    }
    
    .details-card-body {
        padding: 25px;
    }
    
    .image-preview-card {
        margin-bottom: 25px;
    }
}

@media (max-width: 768px) {
    .backend-header {
        padding: 20px;
    }
    
    .btn-back {
        padding: 8px 18px;
        font-size: 0.85rem;
    }
    
    .header-title h3 {
        font-size: 1.2rem;
    }
    
    .info-row {
        flex-direction: column;
        gap: 5px;
    }
    
    .info-label {
        width: 100%;
    }
    
    .action-buttons-card {
        justify-content: center;
    }
    
    .btn-edit-action, .btn-delete-action, .btn-secondary-action {
        width: 100%;
        justify-content: center;
    }
    
    .related-table thead {
        display: none;
    }
    
    .related-table tbody tr {
        display: block;
        margin-bottom: 15px;
        border: 1px solid #eef2f6;
        border-radius: 12px;
        padding: 12px;
    }
    
    .related-table tbody td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 0;
        border: none;
    }
    
    .related-table tbody td:before {
        content: attr(data-label);
        font-weight: 600;
        color: #0f172a;
        font-size: 0.7rem;
        margin-right: 15px;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.3rem;
    }
    
    .details-card-header {
        padding: 20px;
    }
    
    .header-icon {
        width: 50px;
        height: 50px;
    }
    
    .header-icon i {
        font-size: 1.4rem;
    }
    
    .details-card-body {
        padding: 20px;
    }
    
    .preview-image {
        max-height: 180px;
    }
}
</style>

<!-- Sweet Alert for Delete Confirmation -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function deleteDonor(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch(`/donors/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = '{{ route('donors.index') }}';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to delete donor'
                    });
                }
            })
            .catch(error => {
                Swal.close();
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong!'
                });
            });
        }
    });
}

// Add data-label attributes for responsive table
document.addEventListener('DOMContentLoaded', function() {
    const tableHeaders = document.querySelectorAll('.related-table thead th');
    const tableRows = document.querySelectorAll('.related-table tbody tr');
    
    tableRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            if (tableHeaders[index]) {
                let headerText = tableHeaders[index].innerText;
                cell.setAttribute('data-label', headerText);
            }
        });
    });
});
</script>

@endsection