@extends('layouts.app')

@section('title', 'Daftar User')

@section('content')

<div class="container-fluid admin-dashboard">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Daftar User</h2>
            <p class="text-slate mb-0">Semua pengguna yang terdaftar di SiSpeak.</p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-4 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card-premium admin-stat-card h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="admin-stat-label mb-1">Total User</div>
                        <div class="admin-stat-value" title="{{ number_format($totaluser) }}">
                            {{ \Illuminate\Support\Number::abbreviate($totaluser, 0, 1) }}
                        </div>
                    </div>
                    <div class="icon-box icon-box-primary admin-stat-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SEARCH & FILTER --}}
    <form action="{{ route('admin.user.index') }}" method="GET" class="search-row admin-user-search mb-4">
        {{-- SEARCH BAR --}}
        <div class="search-input-wrap">
            <i class="bi bi-search"></i>
            <input type="text"
                name="search"
                class="search-input"
                id="live-search"
                data-placeholder-desktop="Cari nama, email, atau NISN"
                data-placeholder-mobile="Cari user..."
                placeholder="Cari nama, email, atau NISN"
                value="{{ request('search') }}">
            @if(request('search') || request('role'))
                <a href="{{ route('admin.user.index') }}" class="search-clear">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>

        {{-- FILTER ROLE --}}
        <select name="role" id="filter-role" class="search-filter-select">
            <option value="">Semua Role</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="siswa" {{ request('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
        </select>

        {{-- TOMBOL CARI --}}
        <button type="submit" class="search-submit-btn">
            <i class="bi bi-search"></i>
            <span>Cari</span>
        </button>
    </form>

    {{-- TABEL --}}
    <div class="card-premium p-0" style="overflow-x: auto;">
        <table class="table-clean">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NISN</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td class="text-slate">{{ $users->firstItem() + $index}}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}"
                                     class="user-avatar" alt="Avatar">
                            @else
                                <div class="user-avatar user-avatar-initial">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <strong>{{ $user->name }}</strong>
                        </div>
                    </td>
                    <td class="text-slate">{{ $user->email }}</td>
                    <td class="text-slate">{{ $user->nisn ?? '-' }}</td>
                    <td class="text-slate">{{ $user->phone ?? '-' }}</td>
                    <td class="text-slate">{{ $user->address ?? '-' }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge-role badge-admin">Admin</span>
                        @else
                            <span class="badge-role badge-siswa">Siswa</span>
                        @endif
                    </td>
                    <td class="text-slate">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        @if(auth()->id() !== $user->id)
                            <form action="{{ route('admin.user.destroy', $user->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-icon btn-delete" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @else
                            <span class="text-slate small">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-slate">
                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                        Belum ada user.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- LIVE SEARCH SCRIPT --}}
<script>
    const searchInput = document.getElementById('live-search');
    const filterRole = document.getElementById('filter-role');
    const searchForm = document.querySelector('.search-row');

    let typingTimer;
    const delay = 500; // 500ms setelah berhenti ngetik

    if (searchInput) {
        function updatePlaceholder() {
            if (window.innerWidth < 768) {
                searchInput.placeholder = searchInput.dataset.placeholderMobile;
            } else {
                searchInput.placeholder = searchInput.dataset.placeholderDesktop;
            }
        }
        updatePlaceholder();
        window.addEventListener('resize', updatePlaceholder);
    }

    if (searchInput) {
        // Live search saat ngetik
        searchInput.addEventListener('input', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                searchForm.submit();
            }, delay);
        });

        // Live filter saat ganti role
        filterRole.addEventListener('change', function() {
            searchForm.submit();
        });

        // Autofocus kalau ada keyword (biar cursor tetap di input)
        if (searchInput.value) {
            const val = searchInput.value;
            searchInput.focus();
            searchInput.setSelectionRange(val.length, val.length);
        }
    }
</script>
@endsection
