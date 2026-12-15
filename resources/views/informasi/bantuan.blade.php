@extends('layouts.app')

@section('title', 'Bantuan')

@section('content')
<div class="container">
    <div class="mb-4">
        <h2 class="mb-1">Bantuan</h2>
        <p class="text-slate mb-0">Panduan singkat menggunakan SiSpeak.</p>
    </div>

    <div class="card-premium mb-4">
        <h4 class="mb-3">Cara membuat dan memantau pengaduan</h4>
        <ol class="text-slate ps-3 mb-0">
            <li class="mb-2">Pilih menu <strong>Buat</strong> untuk membuka formulir pengaduan.</li>
            <li class="mb-2">Isi kategori, judul, dan keterangan pengaduan dengan jelas, lalu kirim formulir.</li>
            <li>Pilih menu <strong>Pengaduanku</strong> untuk melihat status dan tanggapan atas pengaduanmu.</li>
        </ol>
    </div>

    <div class="card-premium">
        <h4 class="mb-2">Masih ada kendala?</h4>
        <p class="text-slate mb-3">Hubungi admin agar kami bisa membantu.</p>
        <a href="{{ route('informasi.kontak') }}" class="card-link-arrow">
            Lihat kontak admin <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>
@endsection
