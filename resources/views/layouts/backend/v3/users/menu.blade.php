<a href="{{ route('users.b.home') }}" id="sidebar-logo" class="flex items-center h-16 px-4 border-b"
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

    <a href="{{ route('users.bookings.index') }}" class="nav-item {{ request()->routeIs('b.trip') ? 'bg-brand-600' : null}}">
        <svg class="flex-shrink-0 {{ request()->routeIs('b.trip') ? 'text-brand-500' : null }}" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        <span class="flex-1 {{ request()->routeIs('b.trip') ? 'text-brand-500' : null }}">Booking</span>
    </a>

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
