@extends('layouts.app')

@section('title', 'Tentang SiSpeak')

@section('content')
<div class="container">
    <div class="mb-4">
        <h2 class="mb-1">Tentang SiSpeak</h2>
        <p class="text-slate mb-0">Ruang untuk menyampaikan aspirasi dan pengaduan di lingkungan sekolah.</p>
    </div>

    <div class="card-premium">
        <div class="d-flex align-items-start gap-3">
            <div class="icon-box icon-box-primary flex-shrink-0">
                <i class="bi bi-chat-square-heart"></i>
            </div>
            <div>
                <h4 class="mb-2">Suaramu didengar</h4>
                <p class="text-slate mb-3">
                    SiSpeak adalah sistem pengaduan siswa online. Siswa dapat menyampaikan keluhan, saran,
                    atau laporan, lalu memantau perkembangan pengaduannya melalui akun masing-masing.
                </p>
                <p class="text-slate mb-0">
                    Setiap pengaduan dapat ditinjau dan ditanggapi oleh admin sekolah melalui sistem ini.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
