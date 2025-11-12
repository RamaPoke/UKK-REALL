<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Petugas SARPRAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .sidebar-gradient {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-card {
            @apply bg-white rounded-lg shadow hover:shadow-lg transition-all duration-200;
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

        .fadeIn {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-40">
                <div class="flex items-center justify-between px-8 py-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            @hasSection('page-title')
                                @yield('page-title')
                            @else
                                @yield('title', 'Dashboard')
                            @endif
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">
                            @hasSection('page-subtitle')
                                @yield('page-subtitle')
                            @else
                                Sistem Manajemen Pengaduan
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Real-time Clock -->
                        <div
                            class="hidden md:flex items-center space-x-2 text-gray-700 bg-gray-50 px-4 py-2 rounded-lg">
                            <i class="fas fa-clock text-indigo-600"></i>
                            <span id="realTimeClock" class="text-sm font-medium">--:--:--</span>
                        </div>

                        <!-- Notification Bell -->
                        <div class="relative notification-dropdown">
                            <button class="cursor-pointer hover:scale-110 transition-transform group focus:outline-none"
                                id="notificationButton" onclick="toggleNotificationDropdown()">
                                <i
                                    class="fas fa-bell text-gray-600 text-xl group-hover:text-blue-600 transition-colors"></i>
                                @php
                                    $unreadCount = auth()->user()->unreadNotificationsCount();
                                @endphp
                                @if ($unreadCount > 0)
                                    <span
                                        class="absolute -top-1 -right-1 w-5 h-5 bg-gradient-to-r from-red-500 to-rose-600 text-white text-xs rounded-full flex items-center justify-center font-bold animate-pulse shadow-lg">
                                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            <!-- Notification Dropdown -->
                            <div id="notificationDropdown"
                                class="hidden absolute right-0 mt-2 w-96 bg-white rounded-xl shadow-2xl border border-gray-200 z-50 max-h-96 overflow-hidden">
                                <!-- Header -->
                                <div
                                    class="px-4 py-3 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-cyan-50">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-sm font-bold text-gray-900">Notifikasi</h3>
                                        @if ($unreadCount > 0)
                                            <a href="{{ route('petugas.notifications.mark-all-read') }}"
                                                class="text-xs text-blue-600 hover:text-blue-800 font-semibold">
                                                Tandai Semua Dibaca
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- Notification List -->
                                <div class="overflow-y-auto max-h-80">
                                    @php
                                        $notifications = \App\Services\NotificationService::getRecent(Auth::id(), 10);
                                    @endphp

                                    @forelse ($notifications as $notification)
                                        @php
                                            // Tentukan URL berdasarkan tipe notifikasi
                                            $notificationUrl = '#';
                                            if (
                                                $notification->related_type === 'pengaduan' &&
                                                $notification->related_id
                                            ) {
                                                $notificationUrl = route(
                                                    'petugas.pengaduan.show',
                                                    $notification->related_id,
                                                );
                                            } elseif (
                                                $notification->related_type === 'temporary_item' &&
                                                $notification->related_id
                                            ) {
                                                $notificationUrl = route(
                                                    'admin.temporary-items.show',
                                                    $notification->related_id,
                                                );
                                            }
                                        @endphp
                                        <a href="{{ $notificationUrl }}"
                                            onclick="markNotificationAsRead({{ $notification->id_notification }})"
                                            class="block px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-100 {{ !$notification->is_read ? 'bg-blue-50' : '' }}">
                                            <div class="flex items-start space-x-3">
                                                <div class="flex-shrink-0 mt-1">
                                                    @if ($notification->type === 'new_pengaduan')
                                                        <i
                                                            class="fas fa-exclamation-circle text-orange-500 text-lg"></i>
                                                    @elseif ($notification->type === 'item_approved')
                                                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                                                    @elseif ($notification->type === 'pengaduan_status_updated')
                                                        <i class="fas fa-sync text-blue-500 text-lg"></i>
                                                    @else
                                                        <i class="fas fa-bell text-blue-500 text-lg"></i>
                                                    @endif
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-semibold text-gray-900 mb-1">
                                                        {{ $notification->title }}</p>
                                                    <p class="text-xs text-gray-600 line-clamp-2">
                                                        {{ $notification->message }}</p>
                                                    <p class="text-xs text-gray-400 mt-1">
                                                        {{ $notification->created_at->diffForHumans() }}</p>
                                                </div>
                                                @if (!$notification->is_read)
                                                    <div class="flex-shrink-0">
                                                        <span class="w-2 h-2 bg-blue-600 rounded-full block"></span>
                                                    </div>
                                                @endif
                                            </div>
                                        </a>
                                    @empty
                                        <div class="px-4 py-8 text-center">
                                            <i class="fas fa-bell-slash text-gray-300 text-3xl mb-2"></i>
                                            <p class="text-sm text-gray-500">Tidak ada notifikasi</p>
                                        </div>
                                    @endforelse
                                </div>

                                <!-- Footer -->
                                @if ($notifications->count() > 0)
                                    <div class="px-4 py-2 border-t border-gray-200 bg-gray-50 text-center">
                                        <a href="{{ route('petugas.pengaduan.index') }}"
                                            class="text-sm text-blue-600 hover:text-blue-800 font-semibold">
                                            Lihat Semua Pengaduan
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- User dropdown -->
                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center hover:bg-gray-100 rounded-lg px-3 py-2 transition-colors group">
                            <span
                                class="text-sm text-gray-700 mr-2 group-hover:text-indigo-600 transition-colors">{{ Auth::user()->name }}</span>
                            <div
                                class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform cursor-pointer">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto px-8 py-6">
                <!-- Success Alert -->
                @if (session('success'))
                    <div class="alert mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-r-lg shadow-sm fadeIn"
                        role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3 text-green-500"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                <!-- Error Alert -->
                @if ($errors->any())
                    <div class="alert mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-r-lg shadow-sm fadeIn"
                        role="alert">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle mr-3 text-red-500 mt-0.5"></i>
                            <div>
                                <p class="font-medium mb-2">Terdapat kesalahan:</p>
                                <ul class="text-sm space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Real-time Clock
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${hours}:${minutes}:${seconds}`;

            const clockElement = document.getElementById('realTimeClock');
            if (clockElement) {
                clockElement.textContent = timeString;
            }
        }

        // Update clock immediately and then every second
        updateClock();
        setInterval(updateClock, 1000);

        // Auto-hide ONLY alert messages (not dashboard cards)
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>

    <script>
        // Toggle notification dropdown
        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Mark notification as read via AJAX
        function markNotificationAsRead(notificationId) {
            fetch(`/petugas/notifications/${notificationId}/mark-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notificationDropdown');
            const notificationButton = event.target.closest('button[onclick="toggleNotificationDropdown()"]');

            if (!notificationButton && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>

</html>
