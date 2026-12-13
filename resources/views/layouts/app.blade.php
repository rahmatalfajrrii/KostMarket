<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - KostMarket</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo_Kos.png') }}">

    <link rel="stylesheet" href="{{ asset('css/kostmarket.css') }}">

    <!-- Google Font Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    @livewireStyles
</head>

<body>

    <div class="km-shell">
        <div class="km-sidebar-overlay" id="kmSidebarOverlay"></div>

        <!-- SIDEBAR -->
        <aside class="km-sidebar">

            <div class="km-sidebar-brand">
                <img src="{{ asset('images/logo_Kos.png') }}" alt="Logo KostMarket" class="km-sidebar-logo">

                <div class="km-sidebar-brand-text">
                    <h2>KostMarket</h2>
                    <span>Hunian Nyaman, Pilihan Tepat</span>
                </div>
            </div>

            <div class="km-menu-label">MENU UTAMA</div>

            <nav class="km-nav">


                {{-- DASHBOARD --}}
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    @if (request()->routeIs('dashboard'))
                        <span class="km-active-indicator"></span>
                    @endif

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m3 10 9-7 9 7"></path>
                        <path d="M5 9v12h14V9"></path>
                        <path d="M9 21v-7h6v7"></path>
                    </svg>

                    <span>Dashboard</span>
                </a>


                @if (in_array(Auth::user()->role, ['admin'], true))
                    {{-- DATA CUSTOMER --}}
                    <a href="{{ route('customers.index') }}"
                        class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">

                        @if (request()->routeIs('customers.*'))
                            <span class="km-active-indicator"></span>
                        @endif

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="10" cy="7" r="4"></circle>
                            <path d="M20 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>

                        <span>Data Customer</span>
                    </a>

                @endif

                {{-- KATALOG KAMAR --}}
                <a href="{{ route('katalog-kos') }}" class="{{ request()->routeIs('katalog-kos*') ? 'active' : '' }}">

                    @if (request()->routeIs('katalog-kos*'))
                        <span class="km-active-indicator"></span>
                    @endif

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 21V8l9-5 9 5v13"></path>
                        <path d="M9 21v-8h6v8"></path>
                        <path d="M3 10h18"></path>
                    </svg>

                    <span>Katalog Kos</span>
                </a>

                @if (in_array(Auth::user()->role, ['admin', 'pemilik'], true))
                    <a href="{{ route('kos.index') }}" class="{{ request()->routeIs('kos.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 10 12 3l9 7v11H3z"></path>
                            <path d="M9 21v-7h6v7"></path>
                        </svg>
                        <span>Manajemen Kos</span>
                    </a>
                @endif

                @if (in_array(Auth::user()->role, ['admin', 'pemilik'], true))
                    {{-- DATA KAMAR --}}
                    <a href="{{ route('kamars.index') }}"
                        class="{{ request()->routeIs('kamars.*') ? 'active' : '' }}">

                        @if (request()->routeIs('kamars.*'))
                            <span class="km-active-indicator"></span>
                        @endif

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 21V5"></path>
                            <path d="M3 17h18v4"></path>
                            <path d="M21 21V9a2 2 0 0 0-2-2H7a4 4 0 0 0-4 4"></path>
                            <path d="M7 11h4v4H7z"></path>
                        </svg>

                        <span>Data Kamar</span>
                    </a>

                @endif

                @if (in_array(Auth::user()->role, ['admin'], true))
                    {{-- DATA FASILITAS --}}
                    <a href="{{ route('fasilitas.index') }}"
                        class="{{ request()->routeIs('fasilitas.*') ? 'active' : '' }}">

                        @if (request()->routeIs('fasilitas.*'))
                            <span class="km-active-indicator"></span>
                        @endif

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 3v18"></path>
                            <path d="M3 12h18"></path>
                            <path d="m5.6 5.6 12.8 12.8"></path>
                            <path d="m18.4 5.6-12.8 12.8"></path>
                            <circle cx="12" cy="12" r="8"></circle>
                        </svg>

                        <span>Data Fasilitas</span>
                    </a>

                @endif

                @if (in_array(Auth::user()->role, ['admin'], true))
                    {{-- DATA USER --}}
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">

                        @if (request()->routeIs('users.*'))
                            <span class="km-active-indicator"></span>
                        @endif

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 21a8 8 0 0 1 16 0"></path>
                        </svg>

                        <span>Data User</span>
                    </a>

                @endif

                {{-- OPERASIONAL --}}
                <div class="km-menu-label">OPERASIONAL</div>

                {{-- PEMESANAN --}}
                <a href="{{ route('pemesanans.index') }}"
                    class="{{ request()->routeIs('pemesanans.*') ? 'active' : '' }}">

                    @if (request()->routeIs('pemesanans.*'))
                        <span class="km-active-indicator"></span>
                    @endif

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                        <path d="M16 2v4"></path>
                        <path d="M8 2v4"></path>
                        <path d="M3 10h18"></path>
                        <path d="m9 15 2 2 4-4"></path>
                    </svg>

                    <span>Pemesanan</span>
                </a>

                {{-- PEMBAYARAN --}}
                <a href="{{ route('pembayarans.index') }}"
                    class="{{ request()->routeIs('pembayarans.*') ? 'active' : '' }}">

                    @if (request()->routeIs('pembayarans.*'))
                        <span class="km-active-indicator"></span>
                    @endif

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <path d="M2 10h20"></path>
                        <path d="M6 15h4"></path>
                    </svg>

                    <span>Pembayaran</span>
                </a>

                @if (in_array(Auth::user()->role, ['admin'], true))
                    {{-- LAPORAN PENDAPATAN --}}
                    <a href="{{ route('laporan.pendapatan') }}"
                        class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">

                        @if (request()->routeIs('laporan.*'))
                            <span class="km-active-indicator"></span>
                        @endif

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 3v18h18"></path>
                            <path d="m7 14 4-4 3 3 6-7"></path>
                        </svg>

                        <span>Laporan Pendapatan</span>
                    </a>

                @endif

                @if (Auth::user()->role === 'admin')
                    {{-- ULASAN --}}
                    <a href="{{ route('reviews.index') }}"
                        class="{{ request()->routeIs('reviews.*') ? 'active' : '' }}">

                        @if (request()->routeIs('reviews.*'))
                            <span class="km-active-indicator"></span>
                        @endif

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z"></path>
                        </svg>

                        <span>Ulasan</span>
                    </a>
                @endif

            </nav>

            <div class="km-sidebar-bottom">

                <div class="km-user">
                    <div class="km-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>{{ ucfirst(Auth::user()->role) }}</small>
                    </div>
                </div>


                <form action="{{ route('logout') }}" method="POST" class="km-logout-form">
                    @csrf

                    <button type="submit" class="km-logout">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M10 17l5-5-5-5" />
                            <path d="M15 12H3" />
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                        </svg>

                        <span>Keluar</span>

                        <span class="km-logout-arrow">→</span>
                    </button>
                </form>


            </div>

        </aside>

        <!-- AREA UTAMA -->
        <div class="km-main">


            <!-- TOPBAR PREMIUM -->
            <header class="km-topbar">

                {{-- BAGIAN KIRI --}}
                <div class="km-topbar-heading">

                    <button type="button" class="km-sidebar-toggle" id="kmSidebarToggle" aria-label="Tutup sidebar"
                        aria-expanded="true" title="Tutup sidebar">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2" />
                            <path d="M9 4v16" />
                            <path d="m14 9 3 3-3 3" />
                        </svg>
                    </button>

                    <div class="km-topbar-page">
                        <h3>@yield('page_heading', 'Dashboard')</h3>

                        <div class="km-topbar-breadcrumb">
                            <span>KostMarket</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                            <strong>@yield('page_heading', 'Dashboard')</strong>
                        </div>
                    </div>

                </div>

                {{-- BAGIAN KANAN --}}
                <div class="km-topbar-actions">

                    {{-- TANGGAL DAN SAPAAN --}}
                    <div class="km-topbar-date">
                        <div class="km-topbar-date-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M16 3v4M8 3v4M3 10h18" />
                            </svg>
                        </div>

                        <div>
                            <strong>
                                @php
                                    $jam = now()->hour;
                                    $sapaan =
                                        $jam < 11
                                            ? 'Selamat pagi'
                                            : ($jam < 15
                                                ? 'Selamat siang'
                                                : ($jam < 18
                                                    ? 'Selamat sore'
                                                    : 'Selamat malam'));
                                @endphp

                                {{ $sapaan }}
                            </strong>

                            <small>
                                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                            </small>
                        </div>
                    </div>

                    {{-- NOTIFIKASI --}}
                    <details class="km-notification">
                        <summary class="km-notification-button" aria-label="Buka notifikasi" title="Notifikasi">

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                <path d="M10 21h4" />
                            </svg>
                        </summary>

                        <div class="km-notification-dropdown">
                            <div class="km-notification-header">
                                <div>
                                    <strong>Notifikasi</strong>
                                    <small>Pemberitahuan KostMarket</small>
                                </div>

                                <span class="km-notification-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                        <path d="M10 21h4" />
                                    </svg>
                                </span>
                            </div>

                            <div class="km-notification-empty">
                                <div class="km-notification-empty-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                        <path d="M10 21h4" />
                                    </svg>
                                </div>

                                <strong>Belum ada notifikasi</strong>
                                <p>Pemberitahuan terbaru akan muncul di sini.</p>
                            </div>
                        </div>
                    </details>


                    {{-- DROPDOWN PROFIL PENGGUNA --}}
                    <details class="km-profile-dropdown">

                        <summary class="km-topbar-profile">

                            <div class="km-topbar-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <div class="km-topbar-user-info">
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>{{ ucfirst(Auth::user()->role) }}</small>
                            </div>

                            <svg class="km-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>

                        </summary>

                        {{-- ISI DROPDOWN --}}
                        <div class="km-profile-menu">

                            <div class="km-profile-menu-header">

                                <div class="km-profile-menu-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>

                                <div class="km-profile-menu-identity">
                                    <strong>{{ Auth::user()->name }}</strong>
                                    <small>{{ Auth::user()->email }}</small>
                                </div>

                            </div>

                            <div class="km-profile-role">
                                <span class="km-profile-role-dot"></span>
                                {{ ucfirst(Auth::user()->role) }}
                            </div>

                            <div class="km-profile-divider"></div>

                            {{-- INFORMASI PROFIL --}}
                            <div class="km-profile-information">

                                <div class="km-profile-information-title">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="8" r="4" />
                                        <path d="M4 21a8 8 0 0 1 16 0" />
                                    </svg>

                                    <span>Informasi Profil</span>
                                </div>

                                <div class="km-profile-detail">
                                    <small>Nama Lengkap</small>
                                    <strong>{{ Auth::user()->name }}</strong>
                                </div>

                                <div class="km-profile-detail">
                                    <small>Email</small>
                                    <strong>{{ Auth::user()->email }}</strong>
                                </div>

                                <div class="km-profile-detail">
                                    <small>Jenis Akun</small>
                                    <strong>{{ ucfirst(Auth::user()->role) }}</strong>
                                </div>

                            </div>

                            <div class="km-profile-divider"></div>

                            {{-- LOGOUT --}}
                            <form action="{{ route('logout') }}" method="POST" class="km-profile-logout-form">

                                @csrf

                                <button type="submit" class="km-profile-logout">

                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M10 17l5-5-5-5" />
                                        <path d="M15 12H3" />
                                        <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                                    </svg>

                                    <span>Keluar dari Akun</span>

                                </button>

                            </form>

                        </div>

                    </details>


                </div>

            </header>



            <!-- KONTEN HALAMAN -->
            <main class="km-content">
                @yield('content')
            </main>

            <footer class="km-footer">
                © {{ date('Y') }} KostMarket. All Rights Reserved.
            </footer>

        </div>

    </div>

    @stack('scripts')

    @livewireScripts

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const nav = document.querySelector('.km-nav');
            if (!nav) return;

            const indicator = document.createElement('div');
            indicator.className = 'km-nav-indicator';
            nav.prepend(indicator);

            function moveIndicator(link) {
                if (!link) return;

                const navRect = nav.getBoundingClientRect();
                const linkRect = link.getBoundingClientRect();

                indicator.style.top =
                    (linkRect.top - navRect.top + nav.scrollTop) + 'px';

                indicator.style.height = linkRect.height + 'px';
            }

            function updateIndicator() {
                moveIndicator(nav.querySelector('a.active'));
            }

            updateIndicator();

            nav.addEventListener('click', function(e) {
                const link = e.target.closest('a');
                if (!link) return;

                nav.querySelectorAll('a').forEach(item => {
                    item.classList.remove('active');
                });

                link.classList.add('active');
                moveIndicator(link);
            });

            window.addEventListener('resize', updateIndicator);

        });


        document.addEventListener('DOMContentLoaded', function() {

            const shell = document.querySelector('.km-shell');
            const toggle = document.getElementById('kmSidebarToggle');
            const overlay = document.getElementById('kmSidebarOverlay');

            if (!shell || !toggle || !overlay) return;

            function bukaSidebar() {
                shell.classList.add('km-mobile-sidebar-open');
                toggle.setAttribute('aria-expanded', 'true');
            }

            function tutupSidebar() {
                shell.classList.remove('km-mobile-sidebar-open');
                toggle.setAttribute('aria-expanded', 'false');
            }

            toggle.addEventListener('click', function() {

                if (window.innerWidth <= 768) {

                    if (shell.classList.contains('km-mobile-sidebar-open')) {
                        tutupSidebar();
                    } else {
                        bukaSidebar();
                    }

                } else {

                    const isCollapsed =
                        shell.classList.toggle('sidebar-collapsed');

                    toggle.setAttribute(
                        'aria-expanded',
                        String(!isCollapsed)
                    );

                    toggle.setAttribute(
                        'aria-label',
                        isCollapsed ? 'Buka sidebar' : 'Tutup sidebar'
                    );

                    setTimeout(function() {
                        window.dispatchEvent(new Event('resize'));
                    }, 400);

                }

            });

            overlay.addEventListener('click', tutupSidebar);

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    tutupSidebar();
                }
            });

            // Tutup drawer setelah pengguna memilih menu
            document.querySelectorAll('.km-nav a').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        tutupSidebar();
                    }
                });
            });

            // Jika ukuran layar berubah ke desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    tutupSidebar();
                }
            });

        });

        const toggle = document.getElementById('kmSidebarToggle');

        if (shell && toggle) {
            toggle.addEventListener('click', function() {

                const isCollapsed = shell.classList.toggle('sidebar-collapsed');

                toggle.setAttribute('aria-expanded', String(!isCollapsed));

                toggle.setAttribute(
                    'aria-label',
                    isCollapsed ? 'Buka sidebar' : 'Tutup sidebar'
                );

                toggle.setAttribute(
                    'title',
                    isCollapsed ? 'Buka sidebar' : 'Tutup sidebar'
                );

                // Perbarui posisi indikator menu setelah animasi
                setTimeout(function() {
                    window.dispatchEvent(new Event('resize'));
                }, 400);
            });
        }
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const profileDropdown = document.querySelector('.km-profile-dropdown');

            if (profileDropdown) {

                // Tutup profil ketika pengguna menekan area di luar popup
                document.addEventListener('click', function(event) {

                    if (!profileDropdown.contains(event.target)) {
                        profileDropdown.removeAttribute('open');
                    }

                });

                // Tutup profil menggunakan tombol Escape
                document.addEventListener('keydown', function(event) {

                    if (event.key === 'Escape') {
                        profileDropdown.removeAttribute('open');
                    }

                });

            }

        });
    </script>


</body>

</html>
