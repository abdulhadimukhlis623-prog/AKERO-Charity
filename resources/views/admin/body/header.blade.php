
@php
    $user = Auth::user();
    $profileImage = $user->profile_image 
        ? asset('uploads/profile/' . $user->profile_image) 
        : 'https://ui-avatars.com/api/?name=' . urlencode($user->full_name) . '&background=0d6efd&color=fff';
    $userName = $user->full_name;
    $userDesignation = $user->designation ?? 'Administrator';
    $userRole = ucfirst($user->role);
@endphp

<header>
			

<div class="topbar d-flex align-items-center">
				<nav class="navbar navbar-expand gap-3">
					<div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
					</div>

					  


					  <div class="top-menu ms-auto">
						<ul class="navbar-nav align-items-center gap-1">
							<li class="nav-item mobile-search-icon d-flex d-lg-none" data-bs-toggle="modal" data-bs-target="#SearchModal">
								<a class="nav-link" href="avascript:;"><i class='bx bx-search'></i>
								</a>
							</li>
							
							<li class="nav-item dark-mode d-none d-sm-flex">
								<a class="nav-link dark-mode-icon" href="javascript:;"><i class='bx bx-moon'></i>
								</a>
							</li>

							


  
							<li class="nav-item dropdown dropdown-large">
    <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" data-bs-toggle="dropdown">
        <span class="alert-count" id="notificationCount">0</span>
        <i class='bx bx-bell'></i>
    </a>

    <div class="dropdown-menu dropdown-menu-end">

        <div class="msg-header">
            <p class="msg-header-title">Notifications</p>
            <p class="msg-header-badge" id="notificationBadge">0 New</p>
        </div>

        <div class="header-notifications-list" id="notificationList">
            <!-- Dynamic Data -->
        </div>

        <div class="text-center msg-footer">
            <a href="{{ route('admin.messages.index') }}" class="btn btn-primary w-100">
                View All Messages
            </a>
        </div>

    </div>
</li>

							<li class="nav-item dropdown dropdown-large">
								<a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"> <span class="alert-count">8</span>
									<i class='bx bx-shopping-bag'></i>
								</a>
								<div class="dropdown-menu dropdown-menu-end">
									<a href="javascript:;">
										<div class="msg-header">
											<p class="msg-header-title">My Cart</p>
											<p class="msg-header-badge">10 Items</p>
										</div>
									</a>
									<div class="header-message-list">
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/11.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/02.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/03.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/04.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/05.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/06.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/07.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/08.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/09.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
									</div>
									<a href="javascript:;">
										<div class="text-center msg-footer">
											<div class="d-flex align-items-center justify-content-between mb-3">
												<h5 class="mb-0">Total</h5>
												<h5 class="mb-0 ms-auto">$489.00</h5>
											</div>
											<button class="btn btn-primary w-100">Checkout</button>
										</div>
									</a>
								</div>
							</li>
						</ul>
					</div>
					<div class="user-box dropdown px-3">
						<a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    <img src="{{ $profileImage }}" class="user-img" alt="user avatar">
    <div class="user-info">
        <p class="user-name mb-0">{{ $userName }}</p>
        <p class="designattion mb-0">{{ $userDesignation }}</p>
    </div>
</a>
						<ul class="dropdown-menu dropdown-menu-end">
							<li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.profile.index') }}"><i class="bx bx-user fs-5"></i><span>Profile</span></a>
							</li>
							<li>
    <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.change-password.form') }}">
        <i class="bx bx-dollar-circle fs-5"></i>
        <span>Change Password</span>
    </a>
</li>
							<li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i class="bx bx-cog fs-5"></i><span>Settings</span></a>
							</li>
							<li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i class="bx bx-home-circle fs-5"></i><span>Dashboard</span></a>
							</li>

							<li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i class="bx bx-download fs-5"></i><span>Downloads</span></a>
							</li>
							<li>
								<div class="dropdown-divider mb-0"></div>
							</li>
<form id="logout-form" action="{{ route('logout') }}" method="POST">
    @csrf
</form>

<a class="dropdown-item d-flex align-items-center" href="#"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <i class="bx bx-log-out-circle"></i>
    <span>Logout</span>
</a>							</li>
						</ul>
					</div>
				</nav>
			</div>
		</header>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    function loadNotifications(){

        $.get('/admin/notifications', function(res){

            $('#notificationCount').text(res.unread);
            $('#notificationBadge').text(res.unread + ' New');

            let html = '';

            if(res.messages.length === 0){
                html = '<p class="text-center p-3">No messages</p>';
            }

            $.each(res.messages, function(i, msg){

                let bg = msg.status === 'unread' ? 'bg-light fw-bold' : '';

                html += `
                <a class="dropdown-item ${bg}" href="/admin/messages/${msg.id}">
                    <div class="d-flex align-items-center">
                        <div class="notify bg-primary text-white">
                            ${msg.name.charAt(0)}
                        </div>
                        <div class="flex-grow-1 ms-2">
                            <h6 class="msg-name">
                                ${msg.name}
                                <span class="msg-time float-end">
                                    ${timeAgo(msg.created_at)}
                                </span>
                            </h6>
                            <p class="msg-info">${msg.subject}</p>
                        </div>
                    </div>
                </a>`;
            });

            $('#notificationList').html(html);
        });
    }

    function timeAgo(datetime){
        let now = new Date();
        let past = new Date(datetime);
        let seconds = Math.floor((now - past) / 1000);

        if(seconds < 60) return seconds + ' sec ago';
        if(seconds < 3600) return Math.floor(seconds/60) + ' min ago';
        if(seconds < 86400) return Math.floor(seconds/3600) + ' hrs ago';
        return Math.floor(seconds/86400) + ' days ago';
    }

    setInterval(loadNotifications, 5000);
    loadNotifications();

});
// Sticky Sidebar JavaScript - Fixed for header
(function() {
    'use strict';
    
    function initSticky() {
        // Only run on desktop (992px and above)
        if (window.innerWidth < 992) return;
        
        const stickyElement = document.getElementById('stickyCard');
        const leftColumn = document.getElementById('leftColumn');
        const rightColumn = document.getElementById('rightColumn');
        
        if (!stickyElement || !leftColumn || !rightColumn) return;
        
        // Get the actual fixed header height
        // Look for your topbar or navbar that is fixed
        let headerHeight = 0;
        
        // Try different selectors for your admin header
        const topbar = document.querySelector('.topbar');
        const navbar = document.querySelector('.navbar');
        const header = document.querySelector('header');
        
        if (topbar) {
            headerHeight = topbar.offsetHeight;
            console.log('Topbar height:', headerHeight);
        } else if (navbar) {
            headerHeight = navbar.offsetHeight;
            console.log('Navbar height:', headerHeight);
        } else if (header) {
            headerHeight = header.offsetHeight;
            console.log('Header height:', headerHeight);
        }
        
        // If no header found, use a default value
        if (headerHeight === 0) {
            headerHeight = 80;
        }
        
        const stickyTopOffset = 20; // Extra offset from header
        
        // Reset styles
        stickyElement.style.position = '';
        stickyElement.style.top = '';
        stickyElement.style.width = '';
        stickyElement.style.left = '';
        
        // Set initial width
        stickyElement.style.width = leftColumn.offsetWidth + 'px';
        
        // Make left column relative for absolute positioning when needed
        leftColumn.style.position = 'relative';
        leftColumn.style.height = 'auto';
        
        function handleScroll() {
            const currentScroll = window.scrollY;
            
            // Get the position of the left column's parent (the row)
            const parentElement = leftColumn.parentElement;
            const parentRect = parentElement.getBoundingClientRect();
            const parentTop = parentRect.top + currentScroll;
            
            // Get the bottom of the right column
            const rightRect = rightColumn.getBoundingClientRect();
            const rightBottom = rightRect.bottom + currentScroll;
            
            const stickyElementHeight = stickyElement.offsetHeight;
            
            // Calculate start position - when card should become sticky
            // This should be AFTER the header
            const startSticky = parentTop - headerHeight - stickyTopOffset;
            
            // Calculate end position - when to stop sticking
            const endSticky = rightBottom - stickyElementHeight;
            
            if (currentScroll >= startSticky && currentScroll <= endSticky) {
                // STICKY ZONE - card becomes fixed
                const leftPos = leftColumn.getBoundingClientRect().left;
                stickyElement.style.position = 'fixed';
                stickyElement.style.top = headerHeight + stickyTopOffset + 'px';
                stickyElement.style.left = leftPos + 'px';
                stickyElement.style.width = leftColumn.offsetWidth + 'px';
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
                const bottomOffset = rightColumn.offsetHeight - stickyElementHeight;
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
                stickyElement.style.width = leftColumn.offsetWidth + 'px';
                // Recalculate header height on resize
                const topbar = document.querySelector('.topbar');
                if (topbar) {
                    headerHeight = topbar.offsetHeight;
                }
                handleScroll();
            }, 100);
        }
        
        // Add event listeners
        window.addEventListener('scroll', handleScroll);
        window.addEventListener('resize', handleResize);
        
        // Initial call
        setTimeout(handleScroll, 100);
        
        // Observe right column content changes to re-calculate positioning
        const observer = new MutationObserver(function() {
            handleResize();
        });
        observer.observe(rightColumn, { childList: true, subtree: true, attributes: true });
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSticky);
    } else {
        initSticky();
    }
    
    // Re-run on window load and orientation change
    window.addEventListener('load', function() {
        setTimeout(initSticky, 150);
    });
    window.addEventListener('orientationchange', function() {
        setTimeout(initSticky, 200);
    });
})();
</script>