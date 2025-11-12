<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SARPRAS UKK')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .fadeIn {
            animation: fadeIn 0.5s ease-out;
        }

        .animate-fadeIn {
            animation: fadeIn 0.6s ease-out;
        }

        .animate-slideDown {
            animation: slideDown 0.4s ease-out;
        }

        .animate-pulse-slow {
            animation: pulse 2s ease-in-out infinite;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Custom input focus styles */
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
        }

        /* Custom radio button styles */
        input[type="radio"]:checked+label {
            border-color: theme('colors.blue.600');
        }

        /* File input styling */
        input[type="file"]::file-selector-button {
            transition: all 0.2s ease;
        }

        input[type="file"]::file-selector-button:hover {
            transform: translateY(-1px);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-lg shadow-sm sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('pengguna.dashboard') }}" class="flex items-center space-x-3 group">
                        <div
                            class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-school text-white text-lg"></i>
                        </div>
                        <div>
                            <span class="text-lg font-bold text-gray-900">SARPRAS UKK</span>
                            <p class="text-xs text-gray-500">Sistem Pengaduan</p>
                        </div>
                    </a>
                </div>

                @auth
                    <!-- Navigation Links - Desktop -->
                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('pengguna.dashboard') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ Request::routeIs('pengguna.dashboard') ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                            <i class="fas fa-home mr-2"></i>Dashboard
                        </a>
                        <a href="{{ route('pengguna.pengaduan.index') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ Request::routeIs('pengguna.pengaduan.*') ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                            <i class="fas fa-clipboard-list mr-2"></i>Pengaduan Saya
                        </a>
                    </div>

                    <!-- User Profile & Actions -->
                    <div class="flex items-center space-x-2 md:space-x-3">
                        <!-- Notification Bell -->
                        <div class="relative">
                            <a href="{{ route('notifications.index') }}"
                                class="relative p-2 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-bell text-gray-600 text-lg"></i>
                                @php
                                    $unreadCount = auth()->user()->unreadNotificationsCount();
                                @endphp
                                @if ($unreadCount > 0)
                                    <span
                                        class="absolute top-0 right-0 inline-flex items-center justify-center w-5 h-5 text-xs font-bold text-white bg-red-500 rounded-full">
                                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                    </span>
                                @endif
                            </a>
                        </div>

                        <!-- User Profile -->
                        <a href="{{ route('profile.edit') }}"
                            class="hidden md:flex items-center space-x-2 hover:bg-gray-100 rounded-lg px-2 py-1 transition-colors group">
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                    {{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">Pengguna</p>
                            </div>
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold group-hover:scale-110 transition-transform cursor-pointer">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        </a>

                        <!-- Mobile Avatar Only -->
                        <a href="{{ route('profile.edit') }}" class="md:hidden">
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        </a>

                        <!-- Logout Button - Desktop -->
                        <form method="POST" action="{{ route('logout.post') }}" class="hidden md:inline-block">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-white text-sm font-medium transition-colors">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>

                        <!-- Mobile Menu Button -->
                        <button id="mobile-menu-button" type="button"
                            class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                @endauth
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden border-t border-gray-200 bg-white">
                <div class="px-4 py-3 space-y-2">
                    <a href="{{ route('pengguna.dashboard') }}"
                        class="block px-4 py-3 rounded-lg text-sm font-medium transition-all {{ Request::routeIs('pengguna.dashboard') ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                        <i class="fas fa-home mr-3"></i>Dashboard
                    </a>
                    <a href="{{ route('pengguna.pengaduan.index') }}"
                        class="block px-4 py-3 rounded-lg text-sm font-medium transition-all {{ Request::routeIs('pengguna.pengaduan.*') ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                        <i class="fas fa-clipboard-list mr-3"></i>Pengaduan Saya
                    </a>

                    <!-- Mobile Logout -->
                    <form method="POST" action="{{ route('logout.post') }}" class="pt-2 border-t border-gray-200">
                        @csrf
                        <button type="submit"
                            class="w-full px-4 py-3 rounded-lg bg-red-500 hover:bg-red-600 text-white text-sm font-medium transition-colors text-left">
                            <i class="fas fa-sign-out-alt mr-3"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 fadeIn">
            @yield('content')
        </div>
    </main>

    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');

                // Toggle icon
                const icon = this.querySelector('i');
                if (mobileMenu.classList.contains('hidden')) {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                } else {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                }
            });
        }

        // Auto refresh CSRF token every 10 minutes to prevent 419 error
        setInterval(function() {
            fetch('{{ route('csrf.token') }}')
                .then(response => response.json())
                .then(data => {
                    document.querySelectorAll('input[name="_token"]').forEach(function(input) {
                        input.value = data.csrf_token;
                    });
                    // Update meta tag
                    document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.csrf_token);
                })
                .catch(error => console.error('Error refreshing CSRF token:', error));
        }, 600000); // 10 minutes
    </script>

</body>

</html>
