@extends('layouts.app')

@section('title', 'Dashboard Pengguna')

@section('styles')
    <style>
        .dashboard-card {
            @apply bg-white rounded-2xl shadow-lg hover:shadow-xl border border-gray-200 transition-all duration-300 transform hover:-translate-y-1;
        }

        .stat-card {
            @apply bg-white rounded-xl shadow-md hover:shadow-lg border border-gray-200 transition-all duration-300 hover:scale-105;
        }

        .action-card {
            @apply group relative overflow-hidden rounded-2xl p-6 sm:p-8 transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-2;
        }

        .gradient-bg-1 {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 50%, #7c3aed 100%);
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.5);
        }

        .gradient-bg-2 {
            background: linear-gradient(135deg, #dc2626 0%, #e11d48 50%, #db2777 100%);
            box-shadow: 0 10px 30px rgba(220, 38, 38, 0.5);
        }

        .pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .stagger-1 {
            animation-delay: 0.1s;
        }

        .stagger-2 {
            animation-delay: 0.2s;
        }

        .stagger-3 {
            animation-delay: 0.3s;
        }

        .stagger-4 {
            animation-delay: 0.4s;
        }

        .stagger-5 {
            animation-delay: 0.5s;
        }

        /* Enhanced contrast for better visibility */
        .text-enhanced {
            @apply text-gray-800;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .bg-card-enhanced {
            @apply bg-white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
@endsection

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 -m-6 p-6">
        <!-- Welcome Message - Enhanced -->
        <div class="dashboard-card p-6 sm:p-8 mb-8 fade-in-up stagger-1">
            <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-4 sm:space-y-0 sm:space-x-6">
                <div class="flex-shrink-0">
                    <div
                        class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center shadow-lg pulse-slow">
                        <i class="fas fa-user text-white text-2xl sm:text-3xl"></i>
                    </div>
                </div>
                <div class="flex-1">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 mb-2">
                        Selamat datang, <span class="text-indigo-600">{{ auth()->user()->name }}</span>!
                    </h1>
                    <p class="text-gray-600 text-sm sm:text-base lg:text-lg">
                        Kelola pengaduan sarana prasarana atau kirim laporan baru dengan mudah dan cepat
                    </p>
                    <div class="flex flex-wrap gap-2 mt-3">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                            <i class="fas fa-shield-alt mr-1"></i>
                            Pengguna Terdaftar
                        </span>
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Akun Aktif
                        </span>
                    </div>
                </div>
                <div class="hidden lg:block">
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Hari ini</p>
                        <p class="text-lg font-semibold text-gray-900" id="currentDate">{{ now()->format('d M Y') }}</p>
                        <p class="text-sm text-gray-500"><span id="currentTime">{{ now()->format('H:i:s') }}</span> WIB</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Pengaduan - Enhanced & Responsive -->
        <div class="mb-8 fade-in-up stagger-2">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Statistik Pengaduan Anda</h2>
                    <p class="text-gray-600 text-sm sm:text-base">Ringkasan semua aktivitas pengaduan yang telah Anda buat
                    </p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <span
                        class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-chart-bar mr-2"></i>
                        Statistik Real-time
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 lg:gap-6">
                <!-- Total Pengaduan -->
                <div class="stat-card p-4 sm:p-6 col-span-2 sm:col-span-1 bg-gradient-to-br from-indigo-50 to-indigo-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs sm:text-sm font-semibold text-indigo-900 uppercase tracking-wider">Total</h3>
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-indigo-200 flex items-center justify-center shadow-md">
                            <i class="fas fa-clipboard-list text-indigo-700 text-sm sm:text-base"></i>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-bold text-indigo-700">{{ $totalPengaduan ?? 0 }}</p>
                    <p class="text-xs text-indigo-600 mt-1 sm:mt-2 font-medium">Semua pengaduan</p>
                    <div class="mt-2 flex items-center text-xs text-indigo-700 font-medium">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span>Akumulatif</span>
                    </div>
                </div>

                <!-- Menunggu -->
                <div class="stat-card p-4 sm:p-6 bg-gradient-to-br from-amber-50 to-amber-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs sm:text-sm font-semibold text-amber-900 uppercase tracking-wider">Menunggu</h3>
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-amber-200 flex items-center justify-center shadow-md">
                            <i class="fas fa-clock text-amber-700 text-sm sm:text-base"></i>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-bold text-amber-700">{{ $pengaduanMenunggu ?? 0 }}</p>
                    <p class="text-xs text-amber-600 mt-1 sm:mt-2 font-medium">Perlu tindakan</p>
                    @if (($pengaduanMenunggu ?? 0) > 0)
                        <div class="mt-2 flex items-center text-xs text-amber-700 font-medium">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            <span>Butuh perhatian</span>
                        </div>
                    @endif
                </div>

                <!-- Diproses -->
                <div class="stat-card p-4 sm:p-6 bg-gradient-to-br from-blue-50 to-blue-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs sm:text-sm font-semibold text-blue-900 uppercase tracking-wider">Diproses</h3>
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-blue-200 flex items-center justify-center shadow-md">
                            <i class="fas fa-cog fa-spin text-blue-700 text-sm sm:text-base"></i>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-bold text-blue-700">{{ $pengaduanProses ?? 0 }}</p>
                    <p class="text-xs text-blue-600 mt-1 sm:mt-2 font-medium">Sedang ditangani</p>
                    @if (($pengaduanProses ?? 0) > 0)
                        <div class="mt-2 flex items-center text-xs text-blue-700 font-medium">
                            <i class="fas fa-sync fa-spin mr-1"></i>
                            <span>Dalam progres</span>
                        </div>
                    @endif
                </div>

                <!-- Selesai -->
                <div class="stat-card p-4 sm:p-6 bg-gradient-to-br from-green-50 to-green-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs sm:text-sm font-semibold text-green-900 uppercase tracking-wider">Selesai</h3>
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-green-200 flex items-center justify-center shadow-md">
                            <i class="fas fa-check-circle text-green-700 text-sm sm:text-base"></i>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-bold text-green-700">{{ $pengaduanSelesai ?? 0 }}</p>
                    <p class="text-xs text-green-600 mt-1 sm:mt-2 font-medium">Berhasil diselesaikan</p>
                    @if (($pengaduanSelesai ?? 0) > 0)
                        <div class="mt-2 flex items-center text-xs text-green-700 font-medium">
                            <i class="fas fa-thumbs-up mr-1"></i>
                            <span>Tuntas</span>
                        </div>
                    @endif
                </div>

                <!-- Ditolak -->
                <div class="stat-card p-4 sm:p-6 bg-gradient-to-br from-red-50 to-red-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs sm:text-sm font-semibold text-red-900 uppercase tracking-wider">Ditolak</h3>
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-red-200 flex items-center justify-center shadow-md">
                            <i class="fas fa-times-circle text-red-700 text-sm sm:text-base"></i>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-bold text-red-700">{{ $pengaduanDitolak ?? 0 }}</p>
                    <p class="text-xs text-red-600 mt-1 sm:mt-2 font-medium">Tidak disetujui</p>
                    @if (($pengaduanDitolak ?? 0) > 0)
                        <div class="mt-2 flex items-center text-xs text-red-700 font-medium">
                            <i class="fas fa-info-circle mr-1"></i>
                            <span>Perlu revisi</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions - Enhanced & Responsive -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 fade-in-up stagger-3">
            <!-- Buat Pengaduan Baru -->
            <a href="{{ route('pengguna.pengaduan.create') }}"
                class="block bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl p-8 sm:p-10 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 hover:scale-105 border-4 border-blue-700 hover:border-blue-500">
                <div class="text-center text-white">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white/20 backdrop-blur-sm mb-6 shadow-lg">
                        <i class="fas fa-plus text-4xl sm:text-5xl text-white drop-shadow-lg"></i>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold mb-3 text-white"
                        style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Buat Pengaduan Baru</h3>
                    <p class="text-base sm:text-lg text-white/90 mb-6 font-medium"
                        style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">
                        Laporkan masalah sarana prasarana yang Anda temukan dengan mudah
                    </p>
                    <div class="flex flex-wrap justify-center gap-3 text-sm sm:text-base">
                        <span
                            class="px-4 py-2 bg-white/30 rounded-lg backdrop-blur-sm text-white font-semibold border-2 border-white/40">
                            <i class="fas fa-clock mr-2"></i>Proses Cepat
                        </span>
                        <span
                            class="px-4 py-2 bg-white/30 rounded-lg backdrop-blur-sm text-white font-semibold border-2 border-white/40">
                            <i class="fas fa-shield-alt mr-2"></i>Aman & Terpercaya
                        </span>
                    </div>
                </div>
            </a>

            <!-- Riwayat Pengaduan -->
            <a href="{{ route('pengguna.pengaduan.index') }}"
                class="block bg-gradient-to-br from-red-600 to-pink-700 rounded-2xl p-8 sm:p-10 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 hover:scale-105 border-4 border-red-700 hover:border-red-500">
                <div class="text-center text-white">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white/20 backdrop-blur-sm mb-6 shadow-lg">
                        <i class="fas fa-history text-4xl sm:text-5xl text-white drop-shadow-lg"></i>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold mb-3 text-white"
                        style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Riwayat Pengaduan</h3>
                    <p class="text-base sm:text-lg text-white/90 mb-6 font-medium"
                        style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">
                        Pantau status dan perkembangan semua pengaduan yang telah Anda kirim
                    </p>
                    <div class="flex flex-wrap justify-center gap-3 text-sm sm:text-base">
                        <span
                            class="px-4 py-2 bg-white/30 rounded-lg backdrop-blur-sm text-white font-semibold border-2 border-white/40">
                            <i class="fas fa-chart-line mr-2"></i>Status Real-time
                        </span>
                        <span
                            class="px-4 py-2 bg-white/30 rounded-lg backdrop-blur-sm text-white font-semibold border-2 border-white/40">
                            <i class="fas fa-bell mr-2"></i>Notifikasi Update
                        </span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Tips Section -->
        <div class="mt-8 fade-in-up stagger-4">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 sm:p-8 text-white">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                            <i class="fas fa-lightbulb text-yellow-300 text-lg"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-white mb-4">💡 Tips Penggunaan</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div class="flex items-start space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-3">
                                <i class="fas fa-check-circle text-green-300 mt-0.5 text-base"></i>
                                <span class="text-blue-50">Berikan deskripsi yang jelas dan detail saat membuat
                                    pengaduan</span>
                            </div>
                            <div class="flex items-start space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-3">
                                <i class="fas fa-check-circle text-green-300 mt-0.5 text-base"></i>
                                <span class="text-blue-50">Sertakan foto atau dokumentasi jika memungkinkan</span>
                            </div>
                            <div class="flex items-start space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-3">
                                <i class="fas fa-check-circle text-green-300 mt-0.5 text-base"></i>
                                <span class="text-blue-50">Pantau status pengaduan secara berkala melalui riwayat</span>
                            </div>
                            <div class="flex items-start space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-3">
                                <i class="fas fa-check-circle text-green-300 mt-0.5 text-base"></i>
                                <span class="text-blue-50">Hubungi petugas jika ada pertanyaan mengenai status
                                    pengaduan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time clock update
        function updateDateTime() {
            const now = new Date();

            // Update time
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${hours}:${minutes}:${seconds}`;

            const timeElement = document.getElementById('currentTime');
            if (timeElement) {
                timeElement.textContent = timeString;
            }

            // Update date (only if day changes)
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
            const day = String(now.getDate()).padStart(2, '0');
            const month = months[now.getMonth()];
            const year = now.getFullYear();
            const dateString = `${day} ${month} ${year}`;

            const dateElement = document.getElementById('currentDate');
            if (dateElement) {
                dateElement.textContent = dateString;
            }
        }

        // Update every second
        setInterval(updateDateTime, 1000);

        // Initial update
        updateDateTime();
    </script>
@endsection
