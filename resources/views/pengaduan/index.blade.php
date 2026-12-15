@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- ===== WELCOME CARD — SELALU MUNCUL ===== --}}
<div class="welcome-wrapper">
    <div class="welcome-text">
        @php
            $hour = now()->format('H');
            if ($hour >= 5 && $hour < 11) { $greeting = 'Selamat pagi'; $emoji = '☀️'; }
            elseif ($hour >= 11 && $hour < 15) { $greeting = 'Selamat siang'; $emoji = '🌤️'; }
            elseif ($hour >= 15 && $hour < 18) { $greeting = 'Selamat sore'; $emoji = '🌆'; }
            else { $greeting = 'Selamat malam'; $emoji = '🌙'; }
        @endphp

        <h1 class="welcome-title">
            {{ $greeting }}, <span>{{ $emoji }}</span><br>
            {{ auth()->user()->name }} 👋
        </h1>
        <p class="welcome-subtitle">Sampaikan aspirasi dan pantau perkembangannya di SiSpeak.</p>
    </div>
</div>

{{-- SEARCH & FILTER  --}}
<div class="search-mode">
    <form action="{{ route('pengaduan.index') }}" method="GET" class="search-form feed-search-form">
        <div class="search-row feed-search-row">
            {{-- SEARCH BAR --}}
            <div class="search-input-wrap">
                <i class="bi bi-search"></i>
                <input type="text"
                    name="search"
                    id="live-search"
                    class="search-input"
                    placeholder="Cari pengaduan..."
                    value="{{ request('search') }}"
                    autocomplete="off">

                @if(request()->filled('search'))
                    <a href="{{ route('pengaduan.index', request()->except(['search', 'search_mode'])) }}" class="search-clear" aria-label="Hapus kata pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>

            {{-- FILTER KATEGORI --}}
            <select name="kategori" id="filter-kategori" class="search-filter-select {{ request()->filled('kategori') ? 'is-active' : '' }}">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->name }}
                    </option>
                @endforeach
            </select>

            {{-- FILTER STATUS --}}
            <select name="status" id="filter-status" class="search-filter-select {{ request()->filled('status') ? 'is-active' : '' }}">
                <option value="">Semua Status</option>
                <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            {{-- TAMBAHKAN TOMBOL CARI DI SINI --}}
            <button type="submit" class="search-submit-btn">
                <i class="bi bi-search"></i>
            </button>
        </div>

        @if(request()->filled('search') || request()->filled('kategori') || request()->filled('status'))
            <div class="active-search-filters" aria-label="Filter yang sedang digunakan">
                <span class="active-filters-label">Filter aktif:</span>
                @if(request()->filled('search'))
                    <a class="active-filter-chip" href="{{ route('pengaduan.index', request()->except(['search', 'search_mode'])) }}">
                        <i class="bi bi-search"></i> {{ request('search') }} <i class="bi bi-x"></i>
                    </a>
                @endif
                @if(request()->filled('kategori'))
                    @php $activeKategori = $kategoris->firstWhere('id', request('kategori')); @endphp
                    <a class="active-filter-chip" href="{{ route('pengaduan.index', request()->except(['kategori', 'search_mode'])) }}">
                        <i class="bi bi-tag"></i> {{ $activeKategori?->name ?? 'Kategori' }} <i class="bi bi-x"></i>
                    </a>
                @endif
                @if(request()->filled('status'))
                    <a class="active-filter-chip" href="{{ route('pengaduan.index', request()->except(['status', 'search_mode'])) }}">
                        <i class="bi bi-flag"></i> {{ ucfirst(request('status')) }} <i class="bi bi-x"></i>
                    </a>
                @endif
                <a class="clear-active-filters" href="{{ route('pengaduan.index') }}">Hapus semua</a>
            </div>
        @endif

        <p class="search-results-summary" role="status">
            <strong>{{ $pengaduans->count() }}</strong>
            pengaduan ditemukan
        </p>
    </form>
</div>

{{-- ===== TIMELINE ===== --}}
<div class="feed-list">
    @forelse($pengaduans as $pengaduan)
    <div class="feed-item">

        {{-- HEADER --}}
        <div class="feed-item-header">
            <div class="feed-item-user">
                @if($pengaduan->user->avatar)
                    <img src="{{ asset('storage/' . $pengaduan->user->avatar) }}" class="feed-item-avatar" alt="Avatar">
                @else
                    <div class="feed-item-avatar feed-item-avatar-initial">
                        {{ strtoupper(substr($pengaduan->user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="feed-item-user-info">
                    <strong>{{ $pengaduan->user->name }}</strong>
                    <small class="text-slate">{{ $pengaduan->created_at->diffForHumans() }}</small>
                </div>
            </div>

            {{-- TITIK TIGA --}}
            <div class="dropdown">
                <button class="feed-item-menu" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-three-dots"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    @if(auth()->id() == $pengaduan->user_id)
                        @if($pengaduan->status === 'baru')
                            <li>
                                <a class="dropdown-item" href="{{ route('pengaduan.edit', $pengaduan->id) }}">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            </li>
                        @endif
                        <li>
                            <form action="{{ route('pengaduan.destroy', $pengaduan->id) }}" method="POST" onsubmit="return confirm('Yakin hapus pengaduan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </li>
                    @elseif(auth()->user()->role === 'admin')
                        <li>
                            <a class="dropdown-item" href="{{ route('pengaduan.show', $pengaduan->id) }}">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('pengaduan.destroy', $pengaduan->id) }}" method="POST" onsubmit="return confirm('Yakin hapus pengaduan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </li>
                    @else
                        <li>
                            <a class="dropdown-item" href="{{ route('pengaduan.show', $pengaduan->id) }}">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- BODY --}}
        <div class="feed-item-body">
            <h5 class="feed-item-title">
                <a href="{{ route('pengaduan.show', $pengaduan->id) }}">
                    {{ $pengaduan->judul }}
                </a>
            </h5>
            <p class="feed-item-text">{{ Str::limit($pengaduan->isi, 70) }}</p>

            @if($pengaduan->bukti)
                @php
                    $ext = pathinfo($pengaduan->bukti, PATHINFO_EXTENSION);
                @endphp

                @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                    <div class="feed-item-gallery">
                        <a href="{{ route('pengaduan.show', $pengaduan->id) }}">
                            <img src="{{ asset('storage/' . $pengaduan->bukti) }}">
                        </a>
                    </div>
                @elseif(in_array(strtolower($ext), ['mp4', 'mov', 'avi', 'mkv', 'webm']))
                    <a class="thread-file" href="{{ route('pengaduan.show', $pengaduan->id) }}">
                        <i class="bi bi-camera-video"></i> Lihat bukti video
                    </a>
                @else
                    <a class="thread-file" href="{{ asset('storage/' . $pengaduan->bukti) }}" target="_blank" rel="noopener">
                        <i class="bi bi-file-earmark-pdf"></i> Buka bukti PDF
                    </a>
                @endif
            @endif
        </div>

        {{-- FOOTER --}}
        <div class="feed-item-footer">
            <span class="feed-badge feed-badge-kategori">
                <i class="bi bi-tag"></i> {{ $pengaduan->kategori->name }}
            </span>
            <span class="feed-badge
                {{ $pengaduan->status == 'baru' ? 'feed-badge-baru' : '' }}
                {{ $pengaduan->status == 'menunggu' ? 'feed-badge-menunggu' : '' }}
                {{ $pengaduan->status == 'diproses' ? 'feed-badge-diproses' : '' }}
                {{ $pengaduan->status == 'selesai' ? 'feed-badge-selesai' : '' }}
                {{ $pengaduan->status == 'ditolak' ? 'feed-badge-ditolak' : '' }}">
                <i class="bi bi-circle-fill my-report-status-dot"></i> {{ ucfirst($pengaduan->status) }}
            </span>
            <span class="feed-badge feed-badge-komentar">
                <i class="bi bi-chat"></i> {{ $pengaduan->komentars->count() }}
            </span>
            <span class="feed-badge feed-badge-tanggapan">
                <i class="bi bi-megaphone"></i> {{ $pengaduan->tanggapans->count() }}
            </span>
        </div>

    </div>
    @empty
        @if(request()->filled('search') || request()->filled('kategori') || request()->filled('status'))
            <div class="feed-empty">
                <i class="bi bi-search"></i>
                <h2>Pengaduan tidak ditemukan</h2>
                <p>Coba ubah kata kunci atau hapus filter untuk melihat pengaduan lainnya.</p>
                <a href="{{ route('pengaduan.index') }}" class="feed-empty-action">
                    <i class="bi bi-arrow-counterclockwise"></i> Hapus semua filter
                </a>
            </div>
        @else
            <div class="feed-empty">
                <i class="bi bi-chat-square-text"></i>
                <h2>Belum ada pengaduan</h2>
                <p>Jadilah yang pertama menyampaikan aspirasi agar bisa ditindaklanjuti.</p>
                <a href="{{ route('pengaduan.create') }}" class="feed-empty-action">
                    <i class="bi bi-plus-lg"></i> Buat pengaduan
                </a>
            </div>
        @endif
    @endforelse
</div>

{{-- LIVE SEARCH SCRIPT --}}
<script>
    const searchInput = document.getElementById('live-search');
    const filterKategori = document.getElementById('filter-kategori');
    const filterStatus = document.getElementById('filter-status');
    const searchForm = document.querySelector('.search-form');

    let typingTimer;
    const delay = 400;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                searchForm.submit();
            }, delay);
        });

        if (filterKategori) {
            filterKategori.addEventListener('change', function() {
                searchForm.submit();
            });
        }

        if (filterStatus) {
            filterStatus.addEventListener('change', function() {
                searchForm.submit();
            });
        }
    }
</script>
@endsection
