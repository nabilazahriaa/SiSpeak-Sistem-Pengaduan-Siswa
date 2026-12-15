@extends('layouts.app')

@section('title', 'Edit Pengaduan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="btn btn-light-custom btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h2 class="mb-1">Edit Pengaduan</h2>
        <p class="text-slate mb-0">Perbarui informasi pengaduanmu.</p>
    </div>

    {{-- INFO: Cuma bisa edit kalau statusnya masih baru --}}
    @if($pengaduan->status !== 'baru')
        <div class="alert-warning-custom mb-4">
            <i class="bi bi-exclamation-triangle"></i>
            <div>
                <strong>Pengaduan sudah diproses!</strong>
                <p class="mb-0 small">Kamu tidak bisa mengedit pengaduan yang statusnya bukan <strong>Baru</strong>.</p>
            </div>
        </div>
    @endif

    <div class="row g-4">

        {{-- ===== KOLOM KIRI: FORM (70%) ===== --}}
        <div class="col-lg-8">
            <div class="card-premium">
                <form action="{{ route('pengaduan.update', $pengaduan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- JUDUL --}}
                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">
                            Judul Pengaduan <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="judul"
                               id="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $pengaduan->judul) }}"
                               placeholder="Contoh: Pintu kelas X RPL 3 rusak"
                               required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- KATEGORI & JENIS --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori_id" class="form-label fw-semibold">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select name="kategori_id"
                                    id="kategori_id"
                                    class="form-select @error('kategori_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ old('kategori_id', $pengaduan->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="jenis" class="form-label fw-semibold">
                                Jenis <span class="text-danger">*</span>
                            </label>
                            <select name="jenis"
                                    id="jenis"
                                    class="form-select @error('jenis') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="keluhan" {{ old('jenis', $pengaduan->jenis) == 'keluhan' ? 'selected' : '' }}>Keluhan</option>
                                <option value="saran" {{ old('jenis', $pengaduan->jenis) == 'saran' ? 'selected' : '' }}>Saran</option>
                                <option value="laporan" {{ old('jenis', $pengaduan->jenis) == 'laporan' ? 'selected' : '' }}>Laporan</option>
                            </select>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- ISI --}}
                    <div class="mb-3">
                        <label for="isi" class="form-label fw-semibold">
                            Isi Pengaduan <span class="text-danger">*</span>
                        </label>
                        <textarea name="isi"
                                  id="isi"
                                  rows="6"
                                  class="form-control @error('isi') is-invalid @enderror"
                                  placeholder="Ceritakan detail masalahnya dengan jelas..."
                                  required>{{ old('isi', $pengaduan->isi) }}</textarea>
                        @error('isi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- BUKTI SAAT INI --}}
                    @if($pengaduan->bukti)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bukti Saat Ini</label>
                            @php
                                $ext = pathinfo($pengaduan->bukti, PATHINFO_EXTENSION);
                            @endphp

                            @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                <div class="current-file-preview">
                                    <img src="{{ asset('storage/' . $pengaduan->bukti) }}" alt="Bukti">
                                </div>
                            @elseif(in_array(strtolower($ext), ['mp4', 'mov', 'avi', 'mkv', 'webm']))
                                <video class="img-fluid" controls preload="metadata" style="max-width: 480px; border-radius: 12px;">
                                    <source src="{{ asset('storage/' . $pengaduan->bukti) }}">
                                    Browser Anda tidak mendukung pemutaran video.
                                </video>
                            @else
                                <a class="thread-file" href="{{ asset('storage/' . $pengaduan->bukti) }}" target="_blank" rel="noopener">
                                    <i class="bi bi-file-earmark-pdf"></i> Buka bukti PDF
                                </a>
                            @endif
                        </div>
                    @endif

                    {{-- UPLOAD BUKTI BARU --}}
                    <div class="mb-4">
                        <label for="bukti" class="form-label fw-semibold">
                            {{ $pengaduan->bukti ? 'Ganti Bukti' : 'Upload Bukti' }}
                            <span class="text-slate">(Opsional)</span>
                        </label>
                        <input type="file"
                               name="bukti"
                               id="bukti"
                               class="form-control @error('bukti') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.pdf,.mp4,.mov,.avi,.mkv,.webm">
                        <small class="text-slate">
                            <i class="bi bi-info-circle"></i>
                            Format: JPG, PNG, PDF, MP4, MOV, AVI, MKV, WEBM. Maks 20MB.
                            @if($pengaduan->bukti)
                                <br><strong>Biarkan kosong</strong> jika tidak ingin ganti bukti.
                            @endif
                        </small>
                        @error('bukti')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"
                                {{ $pengaduan->status !== 'baru' ? 'disabled' : '' }}>
                            <i class="bi bi-save"></i> Update Pengaduan
                        </button>
                        <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="btn btn-light-custom">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- ===== KOLOM KANAN: INFO (30%) ===== --}}
        <div class="col-lg-4">

            {{-- CARD: STATUS PENGADUAN --}}
            <div class="info-card mb-3">
                <div class="info-card-header">
                    <i class="bi bi-info-circle text-primary-custom"></i>
                    <h5>Status Pengaduan</h5>
                </div>
                <div class="text-center py-2">
                    <span class="badge-status
                        {{ $pengaduan->status == 'baru' ? 'status-baru' : '' }}
                        {{ $pengaduan->status == 'menunggu' ? 'status-menunggu' : ''}}
                        {{ $pengaduan->status == 'diproses' ? 'status-diproses' : '' }}
                        {{ $pengaduan->status == 'selesai' ? 'status-selesai' : '' }}
                        {{ $pengaduan->status == 'ditolak' ? 'status-ditolak' : '' }}">
                        {{ ucfirst($pengaduan->status) }}
                    </span>
                </div>
                @if($pengaduan->status !== 'baru')
                    <p class="text-slate small text-center mb-0 mt-2">
                        <i class="bi bi-lock"></i> Tidak bisa diedit
                    </p>
                @else
                    <p class="text-slate small text-center mb-0 mt-2">
                        <i class="bi bi-unlock"></i> Bisa diedit
                    </p>
                @endif
            </div>

            {{-- CARD: TIPS EDIT --}}
            <div class="info-card mb-3">
                <div class="info-card-header">
                    <i class="bi bi-lightbulb text-warning"></i>
                    <h5>Tips Edit</h5>
                </div>
                <ul class="info-list">
                    <li>
                        <span class="info-number">1</span>
                        <span>Edit <strong>hanya bisa</strong> saat status masih <strong>Baru</strong></span>
                    </li>
                    <li>
                        <span class="info-number">2</span>
                        <span>Perbarui <strong>judul & isi</strong> jika ada typo</span>
                    </li>
                    <li>
                        <span class="info-number">3</span>
                        <span>Upload bukti baru jika perlu</span>
                    </li>
                </ul>
            </div>

            {{-- CARD: INFO PENGADUAN --}}
            <div class="info-card">
                <div class="info-card-header">
                    <i class="bi bi-clock-history text-success"></i>
                    <h5>Info Pengaduan</h5>
                </div>
                <div class="info-detail">
                    <div class="info-detail-row">
                        <span class="text-slate small">Dibuat</span>
                        <span class="fw-semibold small">{{ $pengaduan->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="info-detail-row">
                        <span class="text-slate small">Diupdate</span>
                        <span class="fw-semibold small">{{ $pengaduan->updated_at->format('d M Y') }}</span>
                    </div>
                    <div class="info-detail-row">
                        <span class="text-slate small">Komentar</span>
                        <span class="fw-semibold small">{{ $pengaduan->komentars->count() }}</span>
                    </div>
                    <div class="info-detail-row mb-0">
                        <span class="text-slate small">Tanggapan</span>
                        <span class="fw-semibold small">{{ $pengaduan->tanggapans->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
