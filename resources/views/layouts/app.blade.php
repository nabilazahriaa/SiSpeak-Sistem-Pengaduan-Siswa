<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiSpeak — @yield('title', 'Dashboard')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS dari template Nexora -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('css/navbar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/search.css') }}" rel="stylesheet">
    <link href="{{ asset('css/feed.css') }}" rel="stylesheet">
    <link href="{{ asset('css/profile.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">

    @yield('styles')
</head>
<body>

    @if(auth()->user()->role === 'admin')
        <header class="admin-mobile-header">
            <a href="{{ route('admin.dashboard') }}" class="admin-mobile-brand">
                SiSpeak<span>.</span>
            </a>
            <button class="admin-mobile-toggle" id="adminMobileToggle" type="button"
                aria-label="Buka menu navigasi" aria-controls="adminSidebar" aria-expanded="false">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
        </header>

        <!-- SIDEBAR -->
        <div class="admin-sidebar" id="adminSidebar">

            <div class="admin-brand">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand-link">
                    SiSpeak<span>.</span>
                </a>

                <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">
                    <i class="bi bi-chevron-left" id="toggleIcon"></i>
                </button>
            </div>

            <!-- Sidebar Menu -->
            <ul class="admin-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="admin-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : ''}}">
                        <i class="bi bi-speedometer2"></i>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pengaduan.index') }}" class="admin-menu-link {{ request()->routeIs('pengaduan.index') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span class="menu-text">Pengaduan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.kategori.index') }}" class="admin-menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i>
                        <span class="menu-text">Kategori</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.user.index') }}" class="admin-menu-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                        <i class="bi bi-person-lines-fill"></i>
                        <span class="menu-text">User</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}" class="admin-menu-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <i class="bi bi-person-vcard-fill"></i>
                        <span class="menu-text">Profil</span>
                    </a>
                </li>
            </ul>

            <div class="admin-logout">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger rounded-pill btn-sm-custom w-100">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="menu-text">Logout</span>
                    </button>
                </form>
            </div>

        </div>

        <button class="admin-sidebar-backdrop" id="adminSidebarBackdrop" type="button"
            aria-label="Tutup menu navigasi"></button>

        <div class="admin-content">
            @yield('content')
        </div>

    @else
        <!-- NAVBAR FLOATING -->
        <nav class="navbar navbar-expand-lg navbar-floating fixed-top">
            <div class="navbar-inner container-fluid px-3 px-lg-5">

                {{-- BRAND --}}
                <a class="navbar-brand-custom" href="{{ route('pengaduan.index') }}">
                    <label class="brand-icon"><i class="bi bi-chat-dots"></i></label>
                    <p class="brand-center">SiSpeak<span>.</span></p>
                </a>

                {{-- MENU --}}
                <div class="navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                        <li class="nav-item">
                            <a href="{{ route('pengaduan.index') }}" class="nav-pill {{ request()->routeIs('pengaduan.index') ? 'active' : '' }}">
                                <i class="bi bi-house"></i>
                                <span class="nav-text">Beranda</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pengaduan.create') }}" class="nav-pill {{ request()->routeIs('pengaduan.create') ? 'active' : '' }}">
                                <i class="bi bi-plus-circle"></i>
                                <span class="nav-text">Buat</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pengaduan.mine') }}" class="nav-pill {{ request()->routeIs('pengaduan.mine') ? 'active' : '' }}" aria-label="Pengaduanku" title="Pengaduanku">
                                <i class="bi bi-clipboard-check"></i>
                                <span class="nav-text">Pengaduanku</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('profile.edit') }}" class="nav-pill {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                                <i class="bi bi-person"></i>
                                <span class="nav-text">Profile</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm-custom w-100">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span class="nav-text">Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- MAIN CONTENT -->
        <main style="margin-top: 100px; padding: 20px 20px 40px 20px; min-height: calc(100vh - 100px);">
            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="footer-nexora">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-4 col-md-6">
                        <a class="navbar-brand-custom d-inline-block mb-3" href="{{ url('/dashboard') }}" style="color:#fff !important;">
                            SiSpeak<span style="color:var(--n-primary)">.</span>
                        </a>
                        <p class="text-white-50 mb-4" style="max-width:320px;">
                            Sistem Pengaduan Siswa Online — Suaramu Didengar.
                        </p>
                        <div class="d-flex gap-2">
                            <a href="https://x.com/naabzlfi" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
                            <a href="https://instagram.com/bilaafzia?xtok=enA2dXZ1cTdsNHhy" class="social-icon"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-6">
                        <h6>Menu</h6>
                        <a href="{{ route('pengaduan.index') }}">Beranda</a>
                        <a href="{{ route('pengaduan.index') }}">Pengaduan</a>
                        <a href="{{ route('profile.edit') }}">Profil</a>
                    </div>
                    <div class="col-lg-2 col-md-6 col-6">
                        <h6>Informasi</h6>
                        <a href="{{ route('informasi.tentang') }}">Tentang</a>
                        <a href="{{ route('informasi.kontak') }}">Kontak</a>
                        <a href="{{ route('informasi.bantuan') }}">Bantuan</a>
                    </div>
                </div>
                <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
                    <p class="mb-0">
                        &copy; {{ date('Y') }} SiSpeak. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>

        <button class="back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>

    @endif

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            const mobileToggle = document.getElementById('adminMobileToggle');
            const backdrop = document.getElementById('adminSidebarBackdrop');

            if (!sidebar || !toggleBtn || !mobileToggle || !backdrop) return;

            function setMobileSidebarOpen(isOpen) {
                sidebar.classList.toggle('is-open', isOpen);
                backdrop.classList.toggle('is-visible', isOpen);
                mobileToggle.setAttribute('aria-expanded', String(isOpen));
                mobileToggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
                document.body.classList.toggle('admin-sidebar-open', isOpen);
            }

            function handleResponsive() {
                if (window.innerWidth < 992) {
                    sidebar.classList.remove('collapsed');
                } else {
                    setMobileSidebarOpen(false);
                    const saved = localStorage.getItem('sidebarCollapsed') === 'true';
                    if (saved) {
                        sidebar.classList.add('collapsed');
                    } else {
                        sidebar.classList.remove('collapsed');
                    }
                }
            }

            // Jalankan saat pertama load
            handleResponsive();

            // Toggle manual (klik tombol)
            toggleBtn.addEventListener('click', function () {
                sidebar.classList.toggle('collapsed');
                const collapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebarCollapsed', collapsed);
            });

            mobileToggle.addEventListener('click', function () {
                setMobileSidebarOpen(!sidebar.classList.contains('is-open'));
            });

            backdrop.addEventListener('click', function () {
                setMobileSidebarOpen(false);
            });

            sidebar.querySelectorAll('.admin-menu-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    setMobileSidebarOpen(false);
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    setMobileSidebarOpen(false);
                }
            });

            let resizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(handleResponsive, 150);
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
