@extends('layouts.backend.v3.admin.app')
@section('title')
    Users
@endsection

@section('content')
    <div id="users-page-wrapper" class="space-y-5">
        <!-- Toast / Flash Messages Container -->
        <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-2.5 w-full max-w-sm pointer-events-none">
            @if ($message = Session::get('success'))
                <div class="toast-item pointer-events-auto p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between gap-3 shadow-lg transition-all duration-300">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium">{{ $message }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
            @if ($message = Session::get('error'))
                <div class="toast-item pointer-events-auto p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between gap-3 shadow-lg transition-all duration-300">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium">{{ $message }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden relative">
            <!-- Top Loading Bar -->
            <div id="realtime-loader" class="hidden absolute top-0 left-0 right-0 h-0.5 bg-indigo-100 overflow-hidden z-20">
                <div class="h-full bg-indigo-600 animate-pulse w-full origin-left"></div>
            </div>

            <!-- Header & Toolbar -->
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col gap-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Daftar Pengguna</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola akun, akses role, dan informasi pengguna sistem.</p>
                    </div>
                </div>

                <form id="filter-form" action="{{ url()->current() }}" method="GET"
                    class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <!-- Search Input -->
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg id="search-icon" class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <svg id="search-spinner" class="hidden w-4 h-4 text-indigo-600 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        <input type="text" id="search-input" name="search" value="{{ request('search') }}"
                            autocomplete="off"
                            placeholder="Cari nama, username, atau email..."
                            class="w-full pl-10 pr-9 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                        <button type="button" id="btn-clear-search"
                            title="Hapus pencarian"
                            class="{{ request('search') ? '' : 'hidden' }} absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Filter Role -->
                    <div class="w-full sm:w-52">
                        <select id="role-select" name="role"
                            class="w-full px-3.5 py-2.5 bg-slate-50/70 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                            <option value="">Semua Role</option>
                            @foreach ($roles ?? [] as $role)
                                <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>
                                    {{ $role }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Reset Button -->
                    <button type="button" id="btn-reset"
                        class="{{ (request('search') || request('role')) ? '' : 'hidden' }} px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 text-sm font-medium rounded-xl transition-colors shrink-0">
                        Reset
                    </button>
                </form>
            </div>

            <!-- Dynamic Table & Pagination Container -->
            <div id="table-container" class="transition-opacity duration-200">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="px-6 py-3.5 w-14 text-center">No</th>
                                <th class="px-6 py-3.5">Pengguna</th>
                                <th class="px-6 py-3.5">Email</th>
                                <th class="px-6 py-3.5">Verified Date</th>
                                <th class="px-6 py-3.5">Roles</th>
                                <th class="px-6 py-3.5 text-right w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($users as $key => $user)
                                <tr class="user-row hover:bg-slate-50/80 transition-colors"
                                    data-search="{{ strtolower($user->name . ' ' . $user->username . ' ' . $user->email) }}"
                                    data-roles="{{ strtolower($user->getRoleNames()->implode(',')) }}">
                                    <td class="px-6 py-4 text-center text-slate-400 font-medium">{{ ++$i }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-600/15 font-semibold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-semibold text-slate-900 truncate">{{ $user->name }}</div>
                                                <div class="text-xs text-slate-500 truncate">{{ '@' . $user->username }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $user->email_verified_at }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1.5">
                                            @forelse ($user->getRoleNames() as $roleName)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                                                    {{ $roleName }}
                                                </span>
                                            @empty
                                                <span class="text-xs text-slate-400 italic">Tanpa Role</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            @can('user-edit')
                                                <a href="{{ route('admin.users.edit', $user->generate) }}" title="Edit User"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-medium rounded-lg border border-amber-200/80 transition-colors">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    Edit
                                                </a>
                                            @endcan
                                            @can('user-delete')
                                                <button type="button"
                                                    onclick="UsersPage.openDeleteModal('{{ route('admin.users.destroy', $user->generate) }}', @js($user->name))"
                                                    title="Hapus User"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium rounded-lg border border-rose-200/80 transition-colors">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-14 text-center">
                                        <div class="flex flex-col items-center justify-center text-slate-400">
                                            <svg class="w-10 h-10 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <p class="text-sm font-medium text-slate-600">Tidak ada data user ditemukan</p>
                                            <p class="text-xs mt-1">Coba ubah kata kunci pencarian atau reset filter role Anda.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                @if (method_exists($users, 'links'))
                    <div id="pagination-links" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $users->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="delete-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="UsersPage.closeDeleteModal()"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200/80">
                    <div class="p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-semibold text-slate-900">Hapus Pengguna?</h3>
                                <p class="text-sm text-slate-500 mt-1">
                                    Apakah Anda yakin ingin menghapus <strong id="delete-user-name" class="text-slate-800"></strong>? Tindakan ini tidak dapat dibatalkan.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-slate-50 flex items-center justify-end gap-2.5 border-t border-slate-100">
                        <button type="button" onclick="UsersPage.closeDeleteModal()"
                            class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 text-sm font-medium rounded-xl border border-slate-200 transition-colors">
                            Batal
                        </button>
                        <button type="button" id="confirm-delete-btn"
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium rounded-xl transition-colors flex items-center gap-2">
                            <span>Ya, Hapus</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const UsersPage = {
            els: {},
            state: {
                debounceTimer: null,
                abortController: null,
                deleteUrl: '',
            },

            init() {
                this.els = {
                    form: document.getElementById('filter-form'),
                    searchInput: document.getElementById('search-input'),
                    clearSearchBtn: document.getElementById('btn-clear-search'),
                    roleSelect: document.getElementById('role-select'),
                    resetBtn: document.getElementById('btn-reset'),
                    tableContainer: document.getElementById('table-container'),
                    loader: document.getElementById('realtime-loader'),
                    searchIcon: document.getElementById('search-icon'),
                    searchSpinner: document.getElementById('search-spinner'),
                    deleteModal: document.getElementById('delete-modal'),
                    deleteUserName: document.getElementById('delete-user-name'),
                    confirmDeleteBtn: document.getElementById('confirm-delete-btn'),
                    toastContainer: document.getElementById('toast-container'),
                };

                this.bindEvents();
                this.autoHideInitialToasts();
            },

            bindEvents() {
                // Realtime search (filter instan di tabel + fetch server debounced 350ms)
                this.els.searchInput.addEventListener('input', () => {
                    this.updateButtons();
                    this.filterClientSide();
                    clearTimeout(this.state.debounceTimer);
                    this.state.debounceTimer = setTimeout(() => this.fetchUsers(), 350);
                });

                // Clear search button
                this.els.clearSearchBtn.addEventListener('click', () => {
                    this.els.searchInput.value = '';
                    this.els.searchInput.focus();
                    this.updateButtons();
                    this.filterClientSide();
                    this.fetchUsers();
                });

                // Realtime role filter
                this.els.roleSelect.addEventListener('change', () => {
                    this.updateButtons();
                    this.filterClientSide();
                    this.fetchUsers();
                });

                // Form submit fallback (Enter key)
                this.els.form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    clearTimeout(this.state.debounceTimer);
                    this.filterClientSide();
                    this.fetchUsers();
                });

                // Reset all filters
                this.els.resetBtn.addEventListener('click', () => {
                    this.els.searchInput.value = '';
                    this.els.roleSelect.value = '';
                    this.updateButtons();
                    this.filterClientSide();
                    this.fetchUsers();
                });

                // Intercept pagination clicks
                this.els.tableContainer.addEventListener('click', (e) => {
                    const link = e.target.closest('#pagination-links a');
                    if (link && link.href) {
                        e.preventDefault();
                        this.fetchUsers(link.href);
                    }
                });

                // Confirm delete action
                this.els.confirmDeleteBtn.addEventListener('click', () => this.confirmDelete());
            },

            autoHideInitialToasts() {
                document.querySelectorAll('.toast-item').forEach((toast) => {
                    setTimeout(() => {
                        toast.classList.add('opacity-0', 'translate-x-4');
                        setTimeout(() => toast.remove(), 300);
                    }, 4000);
                });
            },

            showToast(message, type = 'success') {
                const isSuccess = type === 'success';
                const toast = document.createElement('div');
                toast.className = `toast-item pointer-events-auto p-4 rounded-xl border flex items-center justify-between gap-3 shadow-lg transition-all duration-300 transform translate-y-2 opacity-0 ${
                    isSuccess
                        ? 'bg-emerald-50 border-emerald-200 text-emerald-800'
                        : 'bg-rose-50 border-rose-200 text-rose-800'
                }`;
                toast.innerHTML = `
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0 ${isSuccess ? 'text-emerald-500' : 'text-rose-500'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            ${isSuccess
                                ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
                                : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'}
                        </svg>
                        <span class="text-sm font-medium">${message}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="${isSuccess ? 'text-emerald-500 hover:text-emerald-700' : 'text-rose-500 hover:text-rose-700'}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                `;
                this.els.toastContainer.appendChild(toast);

                requestAnimationFrame(() => toast.classList.remove('translate-y-2', 'opacity-0'));
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-x-4');
                    setTimeout(() => toast.remove(), 300);
                }, 4000);
            },

            setLoading(isLoading) {
                this.els.loader.classList.toggle('hidden', !isLoading);
                this.els.searchIcon.classList.toggle('hidden', isLoading);
                this.els.searchSpinner.classList.toggle('hidden', !isLoading);
                this.els.tableContainer.classList.toggle('opacity-60', isLoading);
                this.els.tableContainer.classList.toggle('pointer-events-none', isLoading);
            },

            updateButtons() {
                const hasSearch = this.els.searchInput.value.trim() !== '';
                const hasRole = this.els.roleSelect.value !== '';
                this.els.clearSearchBtn.classList.toggle('hidden', !hasSearch);
                this.els.resetBtn.classList.toggle('hidden', !(hasSearch || hasRole));
            },

            filterClientSide() {
                const keyword = this.els.searchInput.value.trim().toLowerCase();
                const role = this.els.roleSelect.value.trim().toLowerCase();
                const rows = this.els.tableContainer.querySelectorAll('tr.user-row');
                let visibleCount = 0;

                rows.forEach((row) => {
                    const text = row.dataset.search || '';
                    const roles = (row.dataset.roles || '').split(',').map((r) => r.trim());
                    const matchSearch = !keyword || text.includes(keyword);
                    const matchRole = !role || roles.includes(role);
                    const isVisible = matchSearch && matchRole;

                    row.classList.toggle('hidden', !isVisible);
                    if (isVisible) visibleCount++;
                });

                let emptyRow = document.getElementById('client-empty-row');
                if (rows.length > 0 && visibleCount === 0) {
                    if (!emptyRow) {
                        emptyRow = document.createElement('tr');
                        emptyRow.id = 'client-empty-row';
                        emptyRow.innerHTML = `
                            <td colspan="6" class="px-6 py-12 text-center">
                                <p class="text-sm font-medium text-slate-600">Tidak ada data user ditemukan</p>
                                <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian atau reset filter role Anda.</p>
                            </td>
                        `;
                        this.els.tableContainer.querySelector('tbody')?.appendChild(emptyRow);
                    }
                    emptyRow.classList.remove('hidden');
                } else if (emptyRow) {
                    emptyRow.classList.add('hidden');
                }
            },

            async fetchUsers(url = null) {
                if (this.state.abortController) {
                    this.state.abortController.abort();
                }
                this.state.abortController = new AbortController();

                const baseAction = this.els.form.getAttribute('action') || window.location.pathname;
                const targetUrl = new URL(url || baseAction, window.location.origin);
                if (!url) {
                    targetUrl.search = '';
                    const searchVal = this.els.searchInput.value.trim();
                    const roleVal = this.els.roleSelect.value;
                    if (searchVal) targetUrl.searchParams.set('search', searchVal);
                    if (roleVal) targetUrl.searchParams.set('role', roleVal);
                }

                this.setLoading(true);

                try {
                    const response = await fetch(targetUrl.toString(), {
                        method: 'GET',
                        headers: { 'Accept': 'text/html' },
                        signal: this.state.abortController.signal,
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}`);
                    }

                    const html = await response.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const newContainer = doc.getElementById('table-container');

                    if (newContainer) {
                        this.els.tableContainer.innerHTML = newContainer.innerHTML;
                        this.filterClientSide();
                        window.history.pushState({}, '', targetUrl.toString());
                    }
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error('Fetch Users Error:', error);
                    }
                } finally {
                    this.setLoading(false);
                }
            },

            openDeleteModal(url, userName) {
                this.state.deleteUrl = url;
                this.els.deleteUserName.textContent = userName;
                this.els.deleteModal.classList.remove('hidden');
            },

            closeDeleteModal() {
                this.els.deleteModal.classList.add('hidden');
                this.state.deleteUrl = '';
            },

            async confirmDelete() {
                if (!this.state.deleteUrl) return;

                const btn = this.els.confirmDeleteBtn;
                const originalHtml = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span>Menghapus...</span>';

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                    const response = await fetch(this.state.deleteUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json, text/html',
                        },
                        body: JSON.stringify({ _method: 'DELETE' }),
                    });

                    this.closeDeleteModal();

                    if (response.ok) {
                        this.showToast('Pengguna berhasil dihapus.', 'success');
                        this.fetchUsers(window.location.href);
                    } else {
                        this.showToast('Gagal menghapus pengguna.', 'error');
                    }
                } catch (error) {
                    this.closeDeleteModal();
                    this.showToast('Terjadi kesalahan jaringan saat menghapus data.', 'error');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            },
        };

        document.addEventListener('DOMContentLoaded', () => UsersPage.init());
    </script>
@endsection