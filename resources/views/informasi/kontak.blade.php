@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="container">
    <div class="mb-4">
        <h2 class="mb-1">Kontak</h2>
        <p class="text-slate mb-0">Hubungi admin jika kamu mengalami kendala saat menggunakan SiSpeak.</p>
    </div>

    <div class="card-premium">
        <div class="d-flex align-items-start gap-3">
            <div class="icon-box icon-box-success flex-shrink-0">
                <i class="bi bi-whatsapp"></i>
            </div>
            <div>
                <h4 class="mb-2">Chat Admin</h4>
                <p class="text-slate mb-3">
                    Sampaikan pertanyaan atau kendalamu melalui WhatsApp. Admin akan membantu sesuai jam layanan sekolah.
                </p>
                <a href="https://wa.me/6282336646213" target="_blank" rel="noopener noreferrer" class="btn btn-success">
                    <i class="bi bi-whatsapp me-1"></i> Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
