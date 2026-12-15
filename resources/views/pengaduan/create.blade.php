@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <a href="{{ route('pengaduan.index') }}" class="btn btn-light-custom btn-sm mb-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h2 class="mb-1">Buat Pengaduan Baru</h2>
        <p class="text-slate mb-0">Sampaikan keluhan, saran, atau laporanmu di sini.</p>
    </div>

    <div class="row g-4">

        {{-- KOLOM KIRI: FORM (70%) --}}
        <div class="col-lg-8">
            <div class="card-premium">
                @if($errors->any())
                    <div class="alert-custom-danger mb-3">
                        <i class="bi bi-exclamation-triangle"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- JUDUL --}}
                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">
                            Judul Pengaduan <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="judul"
                               id="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul') }}"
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
                                        {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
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
                                <option value="keluhan" {{ old('jenis') == 'keluhan' ? 'selected' : '' }}>Keluhan</option>
                                <option value="saran" {{ old('jenis') == 'saran' ? 'selected' : '' }}>Saran</option>
                                <option value="laporan" {{ old('jenis') == 'laporan' ? 'selected' : '' }}>Laporan</option>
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
                                  required>{{ old('isi') }}</textarea>
                        @error('isi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- BUKTI --}}
                    <div class="mb-4">
                        <label for="bukti" class="form-label fw-semibold">
                            Upload Bukti <span class="text-slate">(Opsional)</span>
                        </label>
                        <input type="file"
                               name="bukti"
                               id="bukti"
                               class="form-control @error('bukti') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.pdf,.mp4,.mov,.avi,.mkv,.webm">
                        <small class="text-slate">
                            <i class="bi bi-info-circle"></i>
                            Format: JPG, PNG, PDF, MP4, MOV, AVI, MKV, WEBM. Maks 20MB.
                        </small>
                        @error('bukti')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Kirim Pengaduan
                        </button>
                        <a href="{{ route('pengaduan.index') }}" class="btn btn-light-custom">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- KOLOM KANAN: INFO (30%) --}}
        <div class="col-lg-4">

            {{-- CARD: TIPS PENGADUAN --}}
            <div class="info-card mb-3">
                <div class="info-card-header">
                    <i class="bi bi-lightbulb text-warning"></i>
                    <h5>Tips Pengaduan</h5>
                </div>
                <ul class="info-list">
                    <li>
                        <span class="info-number">1</span>
                        <span>Gunakan judul yang <strong>jelas & singkat</strong></span>
                    </li>
                    <li>
                        <span class="info-number">2</span>
                        <span>Pilih <strong>kategori & jenis</strong> yang tepat</span>
                    </li>
                    <li>
                        <span class="info-number">3</span>
                        <span>Ceritakan masalah dengan <strong>detail</strong></span>
                    </li>
                    <li>
                        <span class="info-number">4</span>
                        <span>Lampirkan <strong>bukti</strong> jika ada</span>
                    </li>
                </ul>
            </div>

            {{-- CARD: ALUR PENGADUAN --}}
            <div class="info-card mb-3">
                <div class="info-card-header">
                    <i class="bi bi-diagram-3 text-primary-custom"></i>
                    <h5>Alur Pengaduan</h5>
                </div>
                <div class="info-steps">
                    <div class="info-step">
                        <div class="info-step-icon">
                            <i class="bi bi-pencil"></i>
                        </div>
                        <div>
                            <strong>Buat Pengaduan</strong>
                            <small>Isi form dengan lengkap</small>
                        </div>
                    </div>
                    <div class="info-step">
                        <div class="info-step-icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div>
                            <strong>Diproses Admin</strong>
                            <small>Admin akan review</small>
                        </div>
                    </div>
                    <div class="info-step">
                        <div class="info-step-icon">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <div>
                            <strong>Tanggapan</strong>
                            <small>Lihat respon di detail</small>
                        </div>
                    </div>
                    <div class="info-step">
                        <div class="info-step-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <strong>Selesai</strong>
                            <small>Masalah teratasi</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARD: BANTUAN --}}
            <div class="info-card">
                <div class="info-card-header">
                    <i class="bi bi-headset text-success"></i>
                    <h5>Butuh Bantuan?</h5>
                </div>
                <p class="text-slate small mb-3">
                    Jika ada kendala saat mengisi form, hubungi admin:
                </p>
                <a href="https://wa.me/6282336646213" target="_blank" class="wa-btn">
                    <i class="bi bi-whatsapp"></i> Chat Admin
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
