<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - SI JAKA</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            200: '#fecaca',
                            300: '#fca5a5',
                            400: '#f87171',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <!-- Admin Layout dengan Sidebar -->
    <div class="flex h-screen">
        <!-- Sidebar untuk Desktop, Hidden untuk Mobile -->
        <div id="sidebar" class="hidden md:flex w-64 bg-gradient-to-b from-primary-800 to-primary-900 text-white shadow-lg flex-col">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8">
                    <div class="logo-container flex items-center justify-center w-12 h-12 bg-white rounded-lg shadow-md overflow-hidden">
                        <img src="{{ asset('img/LOGO DIHSTP.png') }}" 
                             alt="Logo Scheduler" 
                             class="logo-img w-10 h-10 object-contain"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                        <div class="w-10 h-10 flex items-center justify-center" style="display: none;">
                            <i class="fas fa-calendar-alt text-primary-600 text-xl"></i>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold elegant-font">SI JAKA</h1>
                        <p class="text-xs text-primary-200">Admin Panel</p>
                    </div>
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.users.*') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors">
                        <i class="fas fa-users-cog w-5"></i>
                        <span>Manajemen Akun</span>
                    </a>
                    <a href="{{ route('admin.ruangan.index') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.ruangan.*') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors">
                        <i class="fas fa-building w-5"></i>
                         <span>Manajemen Ruangan</span>
                    </a>
                    <a href="{{ route('admin.jadwal-pegawai') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.jadwal-pegawai') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors">
                        <i class="fas fa-calendar-alt w-5"></i>
                        <span>Jadwal Pegawai</span>
                    </a>
                    <a href="{{ route('admin.jadwal-peminjaman') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.jadwal-peminjaman') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors">
                        <i class="fas fa-calendar-check w-5"></i>
                        <span>Jadwal Peminjaman</span>
                    </a>
                    <a href="{{ route('admin.peminjaman-video') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.peminjaman-video') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors">
                        <i class="fas fa-video w-5"></i>
                        <span>Peminjaman Video</span>
                    </a>
                    <a href="{{ route('admin.peminjaman-ruangan.index') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.peminjaman-ruangan.*') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors">
                        <i class="fas fa-door-open w-5"></i>
                        <span>Peminjaman Ruangan</span>
                    </a>
                </nav>
            </div>
            
            <!-- User Profile -->
            <div class="mt-auto p-4 border-t border-primary-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-primary-300 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="text-primary-300 hover:text-white">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile Sidebar Overlay -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

        <!-- Mobile Sidebar -->
        <div id="mobileSidebar" class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-primary-800 to-primary-900 text-white shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out z-50 md:hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center space-x-3">
                        <div class="logo-container flex items-center justify-center w-12 h-12 bg-white rounded-lg shadow-md overflow-hidden">
                            <img src="{{ asset('img/LOGO DIHSTP.png') }}" 
                                 alt="Logo Scheduler" 
                                 class="logo-img w-10 h-10 object-contain"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                            <div class="w-10 h-10 flex items-center justify-center" style="display: none;">
                                <i class="fas fa-calendar-alt text-primary-600 text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold elegant-font">SI JAKA</h1>
                            <p class="text-xs text-primary-200">Admin Panel</p>
                        </div>
                    </div>
                    <button id="closeSidebar" class="text-white hover:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors" onclick="closeMobileSidebar()">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.users.*') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors" onclick="closeMobileSidebar()">
                        <i class="fas fa-users-cog w-5"></i>
                        <span>Manajemen Akun</span>
                    </a>
                    <a href="{{ route('admin.ruangan.index') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.ruangan.*') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors" onclick="closeMobileSidebar()">
                        <i class="fas fa-building w-5"></i>
                         <span>Manajemen Ruangan</span>
                    </a>
                    <a href="{{ route('admin.jadwal-pegawai') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.jadwal-pegawai') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors" onclick="closeMobileSidebar()">
                        <i class="fas fa-calendar-alt w-5"></i>
                        <span>Jadwal Pegawai</span>
                    </a>
                    <a href="{{ route('admin.jadwal-peminjaman') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.jadwal-peminjaman') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors" onclick="closeMobileSidebar()">
                        <i class="fas fa-calendar-check w-5"></i>
                        <span>Jadwal Peminjaman</span>
                    </a>
                    <a href="{{ route('admin.peminjaman-video') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.peminjaman-video') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors" onclick="closeMobileSidebar()">
                        <i class="fas fa-video w-5"></i>
                        <span>Peminjaman Video</span>
                    </a>
                    <a href="{{ route('admin.peminjaman-ruangan.index') }}" class="flex items-center space-x-3 p-3 {{ request()->routeIs('admin.peminjaman-ruangan.*') ? 'bg-primary-700' : 'hover:bg-primary-700' }} rounded-lg transition-colors" onclick="closeMobileSidebar()">
                        <i class="fas fa-door-open w-5"></i>
                        <span>Peminjaman Ruangan</span>
                    </a>
                </nav>
            </div>
            
            <!-- User Profile Mobile -->
            <div class="mt-auto p-4 border-t border-primary-700">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-primary-300 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="text-primary-300 hover:text-white">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden w-full">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex justify-between items-center px-4 md:px-6 py-4">
                    <div class="flex items-center space-x-4">
                        <!-- Hamburger Menu untuk Mobile -->
                        <button id="openSidebar" class="md:hidden text-gray-600 hover:text-primary-600">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h2 class="text-lg md:text-2xl font-bold text-primary-900 elegant-font">
                            @yield('page-title', 'Admin Dashboard')
                        </h2>
                    </div>
                    <div class="flex items-center space-x-2 md:space-x-4">
                        <button class="p-2 text-gray-600 hover:text-primary-600 relative">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        <button class="p-2 text-gray-600 hover:text-primary-600">
                            <i class="fas fa-cog"></i>
                        </button>
                        <!-- User Info untuk Mobile -->
                        <div class="md:hidden flex items-center">
                            <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-4 md:p-6">
                @yield('content')
            </main>

            <!-- Mobile Bottom Navigation (Opsional) -->
            <div class="md:hidden bg-white border-t border-gray-200 py-2 px-4">
                <div class="flex justify-between items-center">
                    <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center text-primary-600 {{ request()->routeIs('admin.dashboard') ? 'font-semibold' : 'text-gray-600' }}">
                        <i class="fas fa-tachometer-alt mb-1"></i>
                        <span class="text-xs">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center {{ request()->routeIs('admin.users.*') ? 'text-primary-600 font-semibold' : 'text-gray-600' }}">
                        <i class="fas fa-users-cog mb-1"></i>
                        <span class="text-xs">Akun</span>
                    </a>
                    <a href="{{ route('admin.peminjaman-ruangan.index') }}" class="flex flex-col items-center {{ request()->routeIs('admin.peminjaman-ruangan.*') ? 'text-primary-600 font-semibold' : 'text-gray-600' }}">
                        <i class="fas fa-door-open mb-1"></i>
                        <span class="text-xs">Ruangan</span>
                    </a>
                    <a href="{{ route('admin.peminjaman-video') }}" class="flex flex-col items-center {{ request()->routeIs('admin.peminjaman-video') ? 'text-primary-600 font-semibold' : 'text-gray-600' }}">
                        <i class="fas fa-video mb-1"></i>
                        <span class="text-xs">Video</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .elegant-font {
            font-family: 'Playfair Display', serif;
        }
        
        .logo-container {
            transition: all 0.3s ease;
        }
        
        .logo-container:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        /* Responsive table */
        @media (max-width: 640px) {
            .responsive-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }
    </style>

    <script>
        // Sidebar Toggle untuk Mobile
        const openSidebarBtn = document.getElementById('openSidebar');
        const closeSidebarBtn = document.getElementById('closeSidebar');
        const mobileSidebar = document.getElementById('mobileSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openMobileSidebar() {
            mobileSidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileSidebar() {
            mobileSidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        openSidebarBtn.addEventListener('click', openMobileSidebar);
        closeSidebarBtn.addEventListener('click', closeMobileSidebar);
        sidebarOverlay.addEventListener('click', closeMobileSidebar);

        // Close sidebar saat klik link (untuk navigasi cepat)
        document.querySelectorAll('#mobileSidebar a').forEach(link => {
            link.addEventListener('click', closeMobileSidebar);
        });

        // Responsive behavior untuk window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                closeMobileSidebar();
            }
        });

        // Prevent body scroll ketika sidebar terbuka
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMobileSidebar();
            }
        });
    </script>
    
    @stack('scripts')
    @yield('scripts')
</body>
</html>