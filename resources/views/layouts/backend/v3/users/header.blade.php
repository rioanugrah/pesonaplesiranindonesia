<button id="sidebar-toggle-btn" class="p-2 rounded-lg hover:bg-[var(--background)] transition-colors" style="color:var(--muted);border:none;background:none;cursor:pointer;flex-shrink:0;" aria-label="Toggle Sidebar">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>

        <!-- Global Search -->
        <div class="flex-1 max-w-md relative search-box" id="global-search-box">
        <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input id="global-search-input" type="text" placeholder="Search products, customers, invoices..."
            class="form-input" style="height:40px;font-size:13px;background:var(--background);"
            autocomplete="off">
        <div id="global-search-dropdown" class="global-search-dropdown" style="display:none;"></div>
        </div>

        <div class="flex items-center gap-2 ml-auto">
        <!-- Dark Mode Toggle -->
        <button id="dark-mode-btn" class="p-2 rounded-lg hover:bg-[var(--background)] transition-colors" style="color:var(--muted);border:none;background:none;cursor:pointer;" aria-label="Toggle dark mode">
            <svg id="dark-mode-icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            <svg id="dark-mode-icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        </button>

        <!-- Notifications -->
        {{-- <div class="relative" id="notification-dropdown-wrapper">
            <button id="notification-btn" class="p-2 rounded-lg hover:bg-[var(--background)] transition-colors relative" style="color:var(--muted);border:none;background:none;cursor:pointer;" aria-label="Notifications">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            <span class="absolute top-1 right-1 w-2 h-2 rounded-full" style="background:#EF4444;"></span>
            </button>
            <div id="notification-dropdown" class="dropdown-menu" style="display:none;right:0;width:340px;max-height:440px;">
            <div style="padding:14px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
                <span style="font-size:15px;font-weight:600;color:var(--text);">Notifications</span>
                <span class="badge badge-danger">4 New</span>
            </div>
            <div style="overflow-y:auto;max-height:320px;">
                <div class="notification-item unread">
                <div class="stat-icon icon-bg-warning flex-shrink-0" style="width:36px;height:36px;border-radius:10px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:var(--text);">Low Stock Alert</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;">Wireless Mouse has only 3 items remaining.</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:4px;">5 min ago</div>
                </div>
                </div>
                <div class="notification-item unread">
                <div class="stat-icon icon-bg-success flex-shrink-0" style="width:36px;height:36px;border-radius:10px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:var(--text);">New Sale Created</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;">INV-000125 was created for $845.00.</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:4px;">18 min ago</div>
                </div>
                </div>
                <div class="notification-item unread">
                <div class="stat-icon icon-bg-info flex-shrink-0" style="width:36px;height:36px;border-radius:10px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:var(--text);">Payment Received</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;">$1,250 payment received from John Smith.</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:4px;">1 hr ago</div>
                </div>
                </div>
                <div class="notification-item unread">
                <div class="stat-icon icon-bg-danger flex-shrink-0" style="width:36px;height:36px;border-radius:10px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:var(--text);">Invoice Overdue</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;">INV-000119 is past due date.</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:4px;">2 hrs ago</div>
                </div>
                </div>
                <div class="notification-item">
                <div class="stat-icon icon-bg-primary flex-shrink-0" style="width:36px;height:36px;border-radius:10px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:var(--text);">Stock Adjusted</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;">Mechanical Keyboard stock adjusted by +50 units.</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:4px;">Yesterday</div>
                </div>
                </div>
            </div>
            <div style="padding:12px 16px;border-top:1px solid var(--border);text-align:center;">
                <a href="#" style="font-size:13px;color:var(--primary);font-weight:500;text-decoration:none;">View all notifications</a>
            </div>
            </div>
        </div> --}}

        <!-- User Menu -->
        <div class="relative" id="user-dropdown-wrapper">
            <button id="user-menu-btn" class="flex items-center gap-2 px-2 py-1.5 rounded-xl hover:bg-[var(--background)] transition-colors" style="border:none;background:none;cursor:pointer;">
            <img src="/backend/v3/assets/img/avator/1.jpg" alt="John Smith" class="w-8 h-8 rounded-full flex-shrink-0" style="object-fit:cover;">
            <div class="text-left hidden sm:block">
                <div style="font-size:13px;font-weight:600;color:var(--text);line-height:1.2;">{{ auth()->user()->name }}</div>
                <div style="font-size:11px;color:var(--muted);">{{ auth()->user()->email }}</div>
            </div>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--muted);"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="user-dropdown" class="dropdown-menu" style="display:none;right:0;min-width:200px;">
            <div style="padding:12px 16px;border-bottom:1px solid var(--border);">
                <div style="font-size:13px;font-weight:600;color:var(--text);">{{ auth()->user()->name }}</div>
                <div style="font-size:12px;color:var(--muted);">{{ auth()->user()->email }}</div>
            </div>
            <a href="pages/profile.html" class="dropdown-item">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                My Profile
            </a>
            <a href="settings/general.html" class="dropdown-item">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93l-1.41 1.41M5.34 18.66l-1.41 1.41M2 12h2M20 12h2M6.34 5.34L4.93 4.93M19.07 19.07l-1.41-1.41M12 2v2M12 20v2"/></svg>
                Settings
            </a>
            <div class="dropdown-divider"></div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
            <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();" class="dropdown-item danger">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Sign Out
            </a>
            </div>
        </div>
        </div>