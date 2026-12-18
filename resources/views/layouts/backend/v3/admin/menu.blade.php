<a href="dashboard" id="sidebar-logo" class="flex items-center h-16 px-4 border-b"
    style="border-color:var(--border);flex-shrink:0;text-decoration:none;transition:background 0.15s;"
    onmouseover="this.style.background='var(--background)'" onmouseout="this.style.background='transparent'">
    <div class="flex items-center gap-3 min-w-0">
        <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center bg-brand-600"
            style="border-radius:12px;box-shadow:0 2px 8px rgba(34,181,115,0.3);">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L3 7v10l9 5 9-5V7l-9-5z" fill="white" fill-opacity="0.2" />
                <path d="M12 2L3 7v10l9 5 9-5V7l-9-5z" stroke="white" stroke-width="1.5" stroke-linejoin="round" />
                <path d="M12 22V12" stroke="white" stroke-width="1.5" stroke-linejoin="round" />
                <path d="M3 7l9 5 9-5" stroke="white" stroke-width="1.5" stroke-linejoin="round" />
                <circle cx="12" cy="12" r="2.5" fill="white" stroke="white" stroke-width="0.5" />
            </svg>
        </div>
        <div class="sidebar-label" style="border-left:1px solid var(--border);padding-left:12px;">
            <div
                style="font-size:16px;font-weight:700;color:var(--text);line-height:1.1;text-transform:uppercase">
                Pesona Plesiran</div>
            <div style="font-size:12px;font-weight:600;letter-spacing:10px;text-transform:uppercase;margin-top:2px;">
                Indonesia</div>
        </div>
    </div>
</a>

<nav id="sidebar-nav" class="flex-1 overflow-y-auto py-3 px-3" style="gap:2px;">

    <div class="sidebar-section-label">MAIN</div>

    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600' : null}}">
        <svg class="flex-shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-brand-500' : null }}" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
        </svg>
        <span class="flex-1 {{ request()->routeIs('admin.dashboard') ? 'text-brand-500' : null }}">Dashboard</span>
    </a>

    <a href="{{ route('admin.bookings.index') }}" class="nav-item {{ request()->routeIs('admin.bookings.index') ? 'bg-brand-600' : null}}">
        <svg class="flex-shrink-0 {{ request()->routeIs('admin.bookings.index') ? 'text-brand-500' : null }}" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        <span class="flex-1 {{ request()->routeIs('admin.bookings.index') ? 'text-brand-500' : null }}">Booking</span>
    </a>

    <div class="submenu-group" data-submenu="inventory">
        <button class="nav-item submenu-toggle" data-page-group="inventory">
            <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path
                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                <line x1="12" y1="22.08" x2="12" y2="12" />
            </svg>
            <span class="sidebar-label flex-1 text-left">Data Trip</span>
            <span class="nav-toggle-icon sidebar-label">
                <svg class="icon-plus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <svg class="icon-minus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    style="display:none;">
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
            </span>
        </button>
        <div class="submenu" id="submenu-inventory">
            <a href="{{ route('admin.destinations.index') }}" class="submenu-item" data-page="products">Destination</a>
            <a href="{{ route('admin.tour-packages.index') }}" class="submenu-item" data-page="add-product">Tour Package</a>
        </div>
    </div>

    <div class="sidebar-section-label">User Manajemen</div>

    <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.index') ? 'bg-brand-600' : null}}">
        <svg class="flex-shrink-0 {{ request()->routeIs('admin.users.index') ? 'text-brand-500' : null }}" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
        </svg>
        <span class="flex-1 {{ request()->routeIs('admin.users.index') ? 'text-brand-500' : null }}">Users</span>
    </a>
    <a href="#" class="nav-item">
        <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
        </svg>
        <span class="flex-1">Roles</span>
    </a>
    <a href="#" class="nav-item">
        <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" />
            <rect x="14" y="3" width="7" height="7" />
            <rect x="14" y="14" width="7" height="7" />
            <rect x="3" y="14" width="7" height="7" />
        </svg>
        <span class="flex-1">Permissions</span>
    </a>

    {{-- <a href="{{ route('b.trip') }}" class="nav-item {{ request()->routeIs('b.trip') ? 'bg-brand-600' : null}}">
        <svg class="flex-shrink-0 {{ request()->routeIs('b.trip') ? 'text-brand-500' : null }}" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        <span class="flex-1 {{ request()->routeIs('b.trip') ? 'text-brand-500' : null }}">Paket Wisata</span>
    </a>
    <a href="invoices/invoices.html" class="nav-item" data-page="invoices">
        <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        <span class="sidebar-label flex-1">Pesanan</span>
    </a>
    <a href="invoices/invoices.html" class="nav-item" data-page="invoices">
        <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        <span class="sidebar-label flex-1">Invoices</span>
    </a>

    <!-- Inventory submenu -->
    <div class="submenu-group" data-submenu="inventory">
        <button class="nav-item submenu-toggle" data-page-group="inventory">
            <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path
                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                <line x1="12" y1="22.08" x2="12" y2="12" />
            </svg>
            <span class="sidebar-label flex-1 text-left">Inventory</span>
            <span class="nav-toggle-icon sidebar-label">
                <svg class="icon-plus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <svg class="icon-minus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    style="display:none;">
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
            </span>
        </button>
        <div class="submenu" id="submenu-inventory">
            <a href="inventory/products.html" class="submenu-item" data-page="products">Products</a>
            <a href="inventory/add-product.html" class="submenu-item" data-page="add-product">Add Product</a>
            <a href="inventory/categories.html" class="submenu-item" data-page="categories">Categories</a>
            <a href="inventory/brands.html" class="submenu-item" data-page="brands">Brands</a>
            <a href="inventory/units.html" class="submenu-item" data-page="units">Units</a>
            <a href="inventory/stock-adjustment.html" class="submenu-item" data-page="stock-adjustment">Stock
                Adjustment</a>
        </div>
    </div>

    <!-- Purchases submenu -->
    <div class="submenu-group" data-submenu="purchases">
        <button class="nav-item submenu-toggle" data-page-group="purchases">
            <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1" />
                <circle cx="20" cy="21" r="1" />
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
            </svg>
            <span class="sidebar-label flex-1 text-left">Purchases</span>
            <span class="nav-toggle-icon sidebar-label">
                <svg class="icon-plus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <svg class="icon-minus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    style="display:none;">
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
            </span>
        </button>
        <div class="submenu" id="submenu-purchases">
            <a href="purchases/purchases.html" class="submenu-item" data-page="purchases">All Purchases</a>
            <a href="purchases/add-purchase.html" class="submenu-item" data-page="add-purchase">Add Purchase</a>
            <a href="purchases/purchase-returns.html" class="submenu-item" data-page="purchase-returns">Purchase
                Returns</a>
        </div>
    </div>

    <!-- Sales submenu -->
    <div class="submenu-group" data-submenu="sales">
        <button class="nav-item submenu-toggle" data-page-group="sales">
            <svg class="flex-shrink-0" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="1" x2="12" y2="23" />
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
            </svg>
            <span class="sidebar-label flex-1 text-left">Sales</span>
            <span class="nav-toggle-icon sidebar-label">
                <svg class="icon-plus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <svg class="icon-minus" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    style="display:none;">
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
            </span>
        </button>
        <div class="submenu" id="submenu-sales">
            <a href="sales/sales.html" class="submenu-item" data-page="sales">All Sales</a>
            <a href="sales/add-sale.html" class="submenu-item" data-page="add-sale">Point of Sale</a>
            <a href="sales/sales-returns.html" class="submenu-item" data-page="sales-returns">Sales Returns</a>
        </div>
    </div> --}}

    <!-- Sidebar User Profile -->
    <div id="sidebar-user" class="p-3 border-t" style="border-color:var(--border);flex-shrink:0;">
        <a href="pages/profile.html"
            class="flex items-center gap-3 p-2 rounded-xl hover:bg-[var(--background)] transition-colors"
            style="text-decoration:none;">
            <div class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center text-white font-semibold text-sm"
                style="background:var(--primary);">JS</div>
            <div class="sidebar-label min-w-0">
                <div
                    style="font-size:13px;font-weight:600;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ auth()->user()->name }}</div>
            </div>
        </a>
    </div>
