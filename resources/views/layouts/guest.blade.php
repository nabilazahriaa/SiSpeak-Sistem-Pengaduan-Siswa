<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSpeak — @yield('title', 'Login')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
</head>
<body>

    <div class="auth-container">
        {{-- KANAN: ILUSTRASI PENGADUAN --}}
        <div class="split-right">
            <div class="blob-1"></div>
            <div class="blob-2"></div>
            <div class="blob-3"></div>

            <div class="illustration-content">
                <div class="brand-center">
                    <a href="/">SiSpeak<span>.</span></a>
                    <p>Suaramu Didengar</p>
                </div>

                <div class="panel-intro">
                    <span class="panel-eyebrow">
                        <i class="bi bi-chat-square-heart"></i> Ruang aspirasi siswa
                    </span>
                    <h2 class="panel-headline">Suara kecil bisa membawa perubahan besar.</h2>
                    <p class="panel-description">Sampaikan aspirasi, ikuti perkembangannya, dan jadi bagian dari lingkungan yang lebih baik.</p>
                </div>

                <div class="illustration-stats">
                    <strong>176</strong>
                    <div class="illustration-stats-copy">
                        <span>Total pengaduan</span>
                        <span><i class="bi bi-calendar3"></i> Bulan ini</span>
                    </div>
                    <span class="illustration-stats-icon"><i class="bi bi-megaphone"></i></span>
                </div>

                <h3 class="journey-heading">Pengaduanmu, selangkah demi selangkah</h3>
                <div class="journey-steps" aria-label="Tahapan pengaduan">
                    <div class="journey-step">
                        <span class="journey-step-marker"><i class="bi bi-send"></i></span>
                        <span>Sampaikan</span>
                    </div>
                    <div class="journey-step">
                        <span class="journey-step-marker"><i class="bi bi-search"></i></span>
                        <span>Ditinjau</span>
                    </div>
                    <div class="journey-step">
                        <span class="journey-step-marker"><i class="bi bi-check2"></i></span>
                        <span>Ditangani</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- KIRI: FORM --}}
        <div class="split-left">
            <div class="form-wrapper">

                <div class="form-brand-top">
                    <div class="brand-center">
                        <a href="/">SiSpeak<span>.</span></a>
                        <p>Masuk Untuk Melanjutkan</p>
                    </div>
                </div>

                @yield('content')
            </div>
        </div>

    </div>

</body>
</html>
