@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('styles')
    <style>
        .stat-card {
            @apply bg-white rounded-lg shadow hover:shadow-lg transition-all duration-200;
        }
    </style>
@endsection

@section('content')
    <div class="p-6">
        <!-- Welcome Message -->
        <div class="mb-6 bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Selamat datang,
                        {{ Auth::user()->petugas->nama_petugas ?? Auth::user()->name }}!</h2>
                    <p class="text-gray-600 mt-2" id="currentDate">{{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-gray-800" id="currentTime">{{ now()->format('H:i:s') }}</p>
                    <p class="text-sm text-gray-500">WIB</p>
                </div>
            </div>
        </div>

        <!-- Statistics - 4 Cards Only -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Diajukan -->
            <div class="stat-card bg-orange-50 border-l-4 border-orange-500 p-6 hover:scale-105 transform transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-600 text-sm font-semibold">Diajukan</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['diajukan'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Menunggu proses</p>
                    </div>
                    <div class="text-orange-500">
                        <i class="fas fa-paper-plane text-4xl"></i>
                    </div>
                </div>
            </div>

            <!-- Diproses -->
            <div class="stat-card bg-blue-50 border-l-4 border-blue-500 p-6 hover:scale-105 transform transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-600 text-sm font-semibold">Diproses</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['diproses'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Sedang ditangani</p>
                    </div>
                    <div class="text-blue-500">
                        <i class="fas fa-cog text-4xl"></i>
                    </div>
                </div>
            </div>

            <!-- Selesai -->
            <div class="stat-card bg-green-50 border-l-4 border-green-500 p-6 hover:scale-105 transform transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-600 text-sm font-semibold">Selesai</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['selesai'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Telah diselesaikan</p>
                    </div>
                    <div class="text-green-500">
                        <i class="fas fa-check-circle text-4xl"></i>
                    </div>
                </div>
            </div>

            <!-- Ditolak -->
            <div class="stat-card bg-red-50 border-l-4 border-red-500 p-6 hover:scale-105 transform transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-600 text-sm font-semibold">Ditolak</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['ditolak'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Tidak dapat diproses</p>
                    </div>
                    <div class="text-red-500">
                        <i class="fas fa-times-circle text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Action Card 1 -->
            <a href="{{ route('petugas.pengaduan.index', ['status' => 'Diajukan']) }}" 
               class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow-lg p-6 text-white hover:shadow-xl transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold mb-2">Pengaduan Baru</h3>
                        <p class="text-sm text-orange-100">Lihat dan proses pengaduan yang baru masuk</p>
                    </div>
                    <i class="fas fa-inbox text-4xl opacity-80"></i>
                </div>
                <div class="mt-4 flex items-center text-sm font-semibold">
                    <span>Lihat Sekarang</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </a>

            <!-- Action Card 2 -->
            <a href="{{ route('petugas.pengaduan.index', ['status' => 'Diproses']) }}" 
               class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white hover:shadow-xl transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold mb-2">Sedang Diproses</h3>
                        <p class="text-sm text-blue-100">Lanjutkan pekerjaan yang sedang berjalan</p>
                    </div>
                    <i class="fas fa-tasks text-4xl opacity-80"></i>
                </div>
                <div class="mt-4 flex items-center text-sm font-semibold">
                    <span>Lanjutkan</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </a>

            <!-- Action Card 3 -->
            <a href="{{ route('petugas.pengaduan.index') }}" 
               class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg shadow-lg p-6 text-white hover:shadow-xl transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold mb-2">Semua Pengaduan</h3>
                        <p class="text-sm text-indigo-100">Kelola semua pengaduan dalam sistem</p>
                    </div>
                    <i class="fas fa-list-alt text-4xl opacity-80"></i>
                </div>
                <div class="mt-4 flex items-center text-sm font-semibold">
                    <span>Lihat Semua</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <!-- Recent Activities & Performance -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Performance Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800">
                        <i class="fas fa-chart-pie text-indigo-600 mr-2"></i>Performa Anda
                    </h3>
                </div>
                <div class="space-y-4">
                    @php
                        $total = array_sum($stats ?? [0,0,0,0]);
                        $selesaiPercent = $total > 0 ? round(($stats['selesai'] / $total) * 100) : 0;
                        $diprosesPercent = $total > 0 ? round(($stats['diproses'] / $total) * 100) : 0;
                        $diajukanPercent = $total > 0 ? round(($stats['diajukan'] / $total) * 100) : 0;
                    @endphp
                    
                    <!-- Completion Rate -->
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-semibold text-gray-700">Tingkat Penyelesaian</span>
                            <span class="font-bold text-green-600">{{ $selesaiPercent }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full transition-all duration-500" 
                                 style="width: {{ $selesaiPercent }}%"></div>
                        </div>
                    </div>

                    <!-- In Progress Rate -->
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-semibold text-gray-700">Sedang Dikerjakan</span>
                            <span class="font-bold text-blue-600">{{ $diprosesPercent }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full transition-all duration-500" 
                                 style="width: {{ $diprosesPercent }}%"></div>
                        </div>
                    </div>

                    <!-- Pending Rate -->
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-semibold text-gray-700">Menunggu</span>
                            <span class="font-bold text-orange-600">{{ $diajukanPercent }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-3 rounded-full transition-all duration-500" 
                                 style="width: {{ $diajukanPercent }}%"></div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-info-circle text-blue-500 mr-1"></i>
                            Total <strong>{{ $total }}</strong> pengaduan yang Anda tangani
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tips & Guidelines -->
            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-lightbulb text-white text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Tips & Panduan</h3>
                </div>
                <div class="space-y-3">
                    <div class="flex items-start bg-white rounded-lg p-3 shadow-sm">
                        <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Prioritaskan Pengaduan Mendesak</p>
                            <p class="text-xs text-gray-600 mt-1">Tangani pengaduan dengan prioritas tinggi terlebih dahulu</p>
                        </div>
                    </div>
                    <div class="flex items-start bg-white rounded-lg p-3 shadow-sm">
                        <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Update Status Berkala</p>
                            <p class="text-xs text-gray-600 mt-1">Beri update status agar pengguna tetap terinformasi</p>
                        </div>
                    </div>
                    <div class="flex items-start bg-white rounded-lg p-3 shadow-sm">
                        <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Dokumentasi Lengkap</p>
                            <p class="text-xs text-gray-600 mt-1">Pastikan semua dokumentasi dan bukti lengkap</p>
                        </div>
                    </div>
                    <div class="flex items-start bg-white rounded-lg p-3 shadow-sm">
                        <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Komunikasi Efektif</p>
                            <p class="text-xs text-gray-600 mt-1">Jaga komunikasi yang baik dengan pelapor</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">
                        <i class="fas fa-calendar-check text-green-600 mr-2"></i>Ringkasan Hari Ini
                    </h3>
                    <p class="text-sm text-gray-600">Tetap semangat dalam menyelesaikan tugas Anda!</p>
                </div>
                <div class="text-center px-6 py-4 bg-gradient-to-r from-green-100 to-emerald-100 rounded-lg">
                    <p class="text-3xl font-bold text-green-700">{{ $stats['selesai'] ?? 0 }}</p>
                    <p class="text-xs text-green-600 font-semibold mt-1">Selesai Hari Ini</p>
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

            // Update date (Indonesian format)
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
                'Oktober', 'November', 'Desember'
            ];
            const dayName = days[now.getDay()];
            const day = now.getDate();
            const month = months[now.getMonth()];
            const year = now.getFullYear();
            const dateString = `${dayName}, ${day} ${month} ${year}`;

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
