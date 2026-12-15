@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10 mx-auto">

            {{-- TOMBOL KEMBALI --}}
            <a href="{{ session('asal_pengaduan') ?? route('pengaduan.index') }}" class="btn btn-light-custom btn-sm mb-3" onclick="sessionStorage.removeItem('asal_pengaduan')">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

            {{-- CARD DETAIL (THREAD STYLE) --}}
            <div class="thread-card" style="background: #FFFFFF;">

                {{-- HEADER: Avatar + Nama + Waktu + Menu Titik Tiga --}}
                <div class="thread-header">
                    <div class="thread-user">
                        @if($pengaduan->user->avatar)
                            <img src="{{ asset('storage/' . $pengaduan->user->avatar) }}"
                                 class="thread-avatar" alt="Avatar">
                        @else
                            <div class="thread-avatar thread-avatar-initial">
                                {{ strtoupper(substr($pengaduan->user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="thread-user-info">
                            <strong>{{ $pengaduan->user->name }}</strong>
                            <small class="text-slate">
                                {{ $pengaduan->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>

                    {{-- TITIK TIGA MENU --}}
                    @if(auth()->id() == $pengaduan->user_id || auth()->user()->role === 'admin')
                    <div class="dropdown">
                        <button class="thread-menu-btn" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(auth()->id() == $pengaduan->user_id && $pengaduan->status === 'baru')
                                <li>
                                    <a class="dropdown-item" href="{{ route('pengaduan.edit', $pengaduan->id) }}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                </li>
                            @endif
                            @if(auth()->id() == $pengaduan->user_id || auth()->user()->role === 'admin')
                                <li>
                                    <form action="{{ route('pengaduan.destroy', $pengaduan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus pengaduan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </div>
                    @endif
                </div>

                {{-- BADGE --}}
                <div class="thread-badges">
                    <span class="feed-badge
                        {{ $pengaduan->status == 'baru' ? 'status-baru' : '' }}
                        {{ $pengaduan->status == 'menunggu' ? 'status-menunggu' : '' }}
                        {{ $pengaduan->status == 'diproses' ? 'status-diproses' : '' }}
                        {{ $pengaduan->status == 'selesai' ? 'status-selesai' : '' }}
                        {{ $pengaduan->status == 'ditolak' ? 'status-ditolak' : '' }}">
                        <i class="bi bi-circle-fill my-report-status-dot"></i> {{ ucfirst($pengaduan->status) }}
                    </span>
                    <span class="badge-soft">
                        <i class="bi bi-tag"></i> {{ $pengaduan->kategori->name }}
                    </span>
                    <span class="badge-soft">
                        <i class="bi bi-bookmark"></i> {{ ucfirst($pengaduan->jenis) }}
                    </span>
                </div>

                {{-- JUDUL & ISI --}}
                <h2 class="thread-title">{{ $pengaduan->judul }}</h2>
                <p class="thread-text">{{ $pengaduan->isi }}</p>

                {{-- BUKTI --}}
                @if($pengaduan->bukti)
                    @php
                        $ext = pathinfo($pengaduan->bukti, PATHINFO_EXTENSION);
                    @endphp

                    @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                        <div class="thread-image-wrap">
                            <a href="{{ asset('storage/' . $pengaduan->bukti) }}" target="_blank">
                                <img src="{{ asset('storage/' . $pengaduan->bukti) }}" class="thread-image">
                            </a>
                        </div>
                    @elseif(in_array(strtolower($ext), ['mp4', 'mov', 'avi', 'mkv', 'webm']))
                        <video class="thread-video" controls preload="metadata">
                            <source src="{{ asset('storage/' . $pengaduan->bukti) }}">
                            Browser Anda tidak mendukung pemutaran video.
                        </video>
                    @else
                        <a class="thread-file" href="{{ asset('storage/' . $pengaduan->bukti) }}" target="_blank" rel="noopener">
                            <i class="bi bi-file-earmark-pdf"></i> Buka bukti PDF
                        </a>
                    @endif
                @endif

                {{-- FOOTER INFO --}}
                <div class="thread-footer">
                    <span><i class="bi bi-chat"></i> {{ $pengaduan->komentars->count() }} Komentar</span>
                    <span><i class="bi bi-megaphone"></i> {{ $pengaduan->tanggapans->count() }} Tanggapan</span>
                </div>
            </div>

            {{-- UBAH STATUS (ADMIN) --}}
            @if(auth()->user()->role === 'admin')
            <div class="card-premium mb-4" style="background: #FFFFFF;">
                <h5 class="mb-3">
                    <i class="bi bi-gear text-primary-custom"></i> Ubah Status Pengaduan
                </h5>

                <form action="{{ route('pengaduan.updatestatus', $pengaduan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="row g-2 align-items-end">
                        <div class="col-md-8">
                            <label for="status" class="form-label fw-semibold">Status Baru</label>
                            <select name="status" id="status" class="form-select">
                                <option value="baru" {{ $pengaduan->status == 'baru' ? 'selected' : '' }}>Baru</option>
                                <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            @endif

            {{-- TANGGAPAN RESMI --}}
            <div class="card-premium mb-4" style="background: #FFFFFF;">
                <h5 class="mb-3">
                    <i class="bi bi-megaphone text-primary-custom"></i>
                    Tanggapan Resmi ({{ $pengaduan->tanggapans->count() }})
                </h5>

                @forelse($pengaduan->tanggapans as $tanggapan)
                    <div class="comment-item">
                        <div class="comment-avatar comment-avatar-admin">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="comment-body">
                            <div class="comment-header">
                                <div>
                                    <strong>{{ $tanggapan->user->name }}</strong>
                                    <span class="badge-admin-label">Admin</span>
                                </div>
                                <small class="text-slate">{{ $tanggapan->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="comment-text">{{ $tanggapan->isi }}</p>

                            @if(auth()->user()->role === 'admin')
                                <form action="{{ route('admin.tanggapan.destroy', $tanggapan->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus tanggapan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="comment-delete-btn">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="comment-empty">
                        <i class="bi bi-megaphone"></i>
                        <p>Belum ada tanggapan resmi.</p>
                    </div>
                @endforelse

                {{-- FORM TANGGAPAN (ADMIN) — DI BAWAH --}}
                @if(auth()->user()->role === 'admin')
                    <form action="{{ route('admin.tanggapan.store') }}" method="POST" class="comment-form-row">
                        @csrf
                        <input type="hidden" name="pengaduan_id" value="{{ $pengaduan->id }}">

                        {{-- ICON ADMIN --}}
                        <div class="comment-form-avatar comment-avatar-admin">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        {{-- INPUT --}}
                        <input type="text"
                            name="isi"
                            class="comment-form-input"
                            placeholder="Tulis tanggapan resmi..."
                            required
                            autocomplete="off">

                        {{-- TOMBOL --}}
                        <button type="submit" class="comment-form-btn">
                            <i class="bi bi-send"></i>
                        </button>
                    </form>
                @endif
            </div>

            {{-- KOMENTAR --}}
            <div class="card-premium" style="background: #FFFFFF;">
                <h5 class="mb-3">
                    <i class="bi bi-chat-dots text-primary-custom"></i>
                    Komentar ({{ $pengaduan->komentars->count() }})
                </h5>

                @forelse($pengaduan->komentars as $komentar)
                    <div class="comment-item">
                        @if($komentar->user->avatar)
                            <img src="{{ asset('storage/' . $komentar->user->avatar) }}"
                                 class="comment-avatar" alt="Avatar">
                        @else
                            <div class="comment-avatar comment-avatar-initial">
                                {{ strtoupper(substr($komentar->user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="comment-body">
                            <div class="comment-header">
                                <div>
                                    <strong>{{ $komentar->user->name }}</strong>
                                    <span class="badge-role-label">{{ ucfirst($komentar->user->role) }}</span>
                                </div>
                                <small class="text-slate">{{ $komentar->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="comment-text">{{ $komentar->isi }}</p>

                            @if(auth()->id() == $komentar->user_id || auth()->user()->role === 'admin')
                                <form action="{{ route('komentar.destroy', $komentar->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus komentar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="comment-delete-btn">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="comment-empty">
                        <i class="bi bi-chat-square-text"></i>
                        <p>Belum ada komentar. Jadilah yang pertama!</p>
                    </div>
                @endforelse

                {{-- FORM KOMENTAR (SISWA) — DI BAWAH --}}
                @if(auth()->user()->role === 'siswa')
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('komentar.store') }}" method="POST" class="comment-form-row">
                        @csrf
                        <input type="hidden" name="pengaduan_id" value="{{ $pengaduan->id }}">

                        {{-- AVATAR --}}
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                class="comment-form-avatar" alt="Avatar">
                        @else
                            <div class="comment-form-avatar comment-avatar-initial">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                        {{-- INPUT --}}
                        <input type="text"
                            name="isi"
                            class="comment-form-input"
                            placeholder="Tulis komentar..."
                            value="{{ old('isi') }}"
                            required
                            autocomplete="off">

                        {{-- TOMBOL --}}
                        <button type="submit" class="comment-form-btn">
                            <i class="bi bi-send"></i>
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
