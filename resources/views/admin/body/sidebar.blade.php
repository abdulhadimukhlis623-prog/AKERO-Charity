<div class="sidebar-wrapper" data-simplebar="true">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div>
            <img src="{{ asset('assets/images/logo-icon.png') }}" class="logo-icon" alt="logo">
        </div>
        <div>
            <h4 class="logo-text">Rocker</h4>
        </div>
        <div class="toggle-icon ms-auto">
            <i class='bx bx-arrow-back'></i>
        </div>
    </div>

    <!-- Navigation -->
    <ul class="metismenu" id="menu">

        <!-- Dashboard -->
        <li>
            <a href="{{ route('dashboard') }}">
                <div class="parent-icon"><i class='bx bx-home-alt'></i></div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        <!-- Location Management -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-map'></i></div>
                <div class="menu-title">Locations</div>
            </a>
            <ul>
                <li><a href="{{ route('provinces.index') }}"><i class='bx bx-radio-circle'></i>Provinces</a></li>
                <li><a href="{{ route('districts.index') }}"><i class='bx bx-radio-circle'></i>Districts</a></li>
                <li><a href="{{ route('villages.index') }}"><i class='bx bx-radio-circle'></i>Villages</a></li>
            </ul>
        </li>

        <!-- Categories -->
        <li>
            <a href="{{ route('categories.index') }}">
                <div class="parent-icon"><i class='bx bx-category'></i></div>
                <div class="menu-title">Categories</div>
            </a>
        </li>

        <!-- Staff -->
        <li>
            <a href="{{ route('admin.staff.index') }}">
                <div class="parent-icon"><i class='bx bx-group'></i></div>
                <div class="menu-title">Staff Management</div>
            </a>
        </li>

  

<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.beneficiaries.index') }}">
        <i class="bi bi-people-fill"></i> Beneficiaries
    </a>
</li>
        <!-- Donors -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-donate-heart'></i></div>
                <div class="menu-title">Donors</div>
            </a>
            <ul>
                <li><a href="{{ route('donors.index') }}"><i class='bx bx-radio-circle'></i>Our Donors</a></li>
                <li><a href="{{ route('donation.settings.edit') }}"><i class='bx bx-radio-circle'></i>Donor Settings</a></li>
            </ul>
        </li>

       

        <!-- Projects -->
        <li>
            <a href="{{ route('projects.index') }}">
                <div class="parent-icon"><i class='bx bx-folder'></i></div>
                <div class="menu-title">Projects</div>
            </a>
        </li>

        <!-- Who We Are -->
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='bx bx-id-card'></i></div>
                <div class="menu-title">Who We Are</div>
            </a>
            <ul>
                <li><a href="{{ route('admin.who-we-are.edit') }}"><i class='bx bx-radio-circle'></i>Main Section</a></li>
                <li><a href="{{ route('about-us.edit') }}"><i class='bx bx-radio-circle'></i>About Us</a></li>
                <li><a href="{{ route('leadership-groups.index') }}"><i class='bx bx-radio-circle'></i>Leadership Groups</a></li>
                <li><a href="{{ route('leaders.index') }}"><i class='bx bx-radio-circle'></i>Leaders</a></li>
                <li><a href="{{ route('admin.director-message.edit') }}"><i class='bx bx-radio-circle'></i>Director Message</a></li>
            </ul>
        </li>

        <!-- Policies -->
        <li>
            <a href="{{ route('admin.policies.index') }}">
                <div class="parent-icon"><i class='bx bx-file'></i></div>
                <div class="menu-title">Our Policies</div>
            </a>
        </li>

      

        <!-- Blog -->
        <li>
            <a href="{{ route('admin.blogs.index') }}">
                <div class="parent-icon"><i class='bx bx-news'></i></div>
                <div class="menu-title">Blog</div>
            </a>
        </li>

        <!-- Settings -->
        <li>
            <a href="{{ route('site.settings.edit') }}">
                <div class="parent-icon"><i class='bx bx-cog'></i></div>
                <div class="menu-title">Site Settings</div>
            </a>
        </li>

		<li class="nav-item">
    <a href="{{ route('admin.reports.index') }}"
       class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-pdf"></i>
        <span>Reports</span>
    </a>
</li>

<li class="nav-item">
<a href="{{ route('hero.index') }}" class="nav-link">
<i class="fa fa-image"></i>
<span>Hero Slider</span>
</a>
</li>

<li class="nav-item">
    <a href="{{ route('gallery.index') }}" class="nav-link">
        <i class="bx bx-image"></i>
        <span>Gallery</span>
    </a>
</li>
<li class="nav-item">
    <a href="{{ route('admin.messages.index') }}" class="nav-link">
        <i class="bx bx-envelope"></i> <!-- Icon updated for messages -->
        <span>Inbox</span> <!-- Text updated -->
    </a>
</li>


<!-- Procurement Management with Badge on Main Menu -->
<li>
    <a href="javascript:;" class="has-arrow">
        <div class="parent-icon">
            <i class='bx bx-cart'></i>
            @php
                $totalPending = \App\Models\ProcurementProposal::where('status', 'pending')->count();
            @endphp
            @if($totalPending > 0)
                <span class="badge bg-danger" style="position: absolute; top: -5px; right: -10px; font-size: 10px;">{{ $totalPending }}</span>
            @endif
        </div>
        <div class="menu-title">Procurement</div>
    </a>
    <ul>
        <li>
            <a href="{{ route('admin.procurement.index') }}">
                <i class='bx bx-radio-circle'></i> All Requests
            </a>
        </li>
        <li>
            <a href="{{ route('admin.procurement.create') }}">
                <i class='bx bx-radio-circle'></i> Create New Request
            </a>
        </li>
        <li>
            <a href="{{ route('admin.procurement.index') }}?filter=pending">
                <i class='bx bx-radio-circle'></i> Pending Proposals
                @php
                    $pendingCount = \App\Models\ProcurementProposal::where('status', 'pending')->count();
                @endphp
                @if($pendingCount > 0)
                    <span class="badge bg-warning text-dark" style="float: right;">{{ $pendingCount }}</span>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('admin.procurement.index') }}?filter=accepted">
                <i class='bx bx-radio-circle'></i> Accepted Proposals
            </a>
        </li>
        <li>
            <a href="{{ route('admin.procurement.index') }}?status=completed">
                <i class='bx bx-radio-circle'></i> Completed Purchases
            </a>
        </li>
    </ul>
</li>


<!-- In your admin sidebar navigation -->
<!-- Jobs Management Section -->
<li class="nav-item">
    <a href="{{ route('admin.jobs.index') }}" class="nav-link">
        <i class="bx bx-briefcase"></i>
        <span>Manage Jobs</span>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('admin.applications.index') }}" class="nav-link">
        <i class="bx bx-file"></i>
        <span>Job Applications</span>
    </a>
</li>





<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.admin.smtp-settings') }}">
        <i class="fas fa-envelope me-2"></i>
        <span>Email Settings</span>
    </a>
</li>


    </ul>
    <!-- End Navigation -->
</div>