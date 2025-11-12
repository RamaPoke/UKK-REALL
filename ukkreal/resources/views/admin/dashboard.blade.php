@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Selamat datang di panel administrasi')

@section('content')
    <div class="p-6">
        <!-- Welcome Message -->
        <div class="mb-6 bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Selamat datang, {{ Auth::user()->name }}!</h2>
                    <p class="text-gray-600 mt-2" id="currentDate">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-gray-800" id="currentTime">{{ now()->format('H:i:s') }}</p>
                    <p class="text-sm text-gray-500">WIB</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Pending Validations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Menunggu Validasi</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $pendingValidations ?? 0 }}</p>
                </div>
                <div class="text-yellow-500">
                    <i class="fas fa-clock text-4xl"></i>
                </div>
            </div>
        </div>

        <!-- Validated Today -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Validasi Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $validatedToday ?? 0 }}</p>
                </div>
                <div class="text-green-500">
                    <i class="fas fa-check-circle text-4xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Items -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Item</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalItems ?? 0 }}</p>
                </div>
                <div class="text-blue-500">
                    <i class="fas fa-boxes text-4xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Validations Table -->
    @if (($pendingValidations ?? 0) > 0)
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Barang Menunggu Validasi</h3>
            </div>
            <div class="p-6">
                @if (isset($recentTempItems) && $recentTempItems->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Barang
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelapor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Petugas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($recentTempItems as $item)
                                    <tr>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $item->nama_barang_baru }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $item->user->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            {{ $item->petugasApprover->nama_petugas ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            {{ $item->updated_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-4 text-sm">
                                            <a href="{{ route('admin.temp-items.show', $item) }}"
                                                class="text-blue-600 hover:text-blue-800">
                                                Review
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Menu Cepat</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.pending-validations') }}"
                    class="block p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition border border-yellow-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold text-gray-800">Validasi Barang</p>
                            <p class="text-xs text-gray-600">Review pengajuan baru</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.validation-history') }}"
                    class="block p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition border border-blue-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-history text-white text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold text-gray-800">Riwayat Validasi</p>
                            <p class="text-xs text-gray-600">Histori approval</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.items.index') }}"
                    class="block p-4 bg-green-50 rounded-lg hover:bg-green-100 transition border border-green-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-boxes text-white text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold text-gray-800">Kelola Barang</p>
                            <p class="text-xs text-gray-600">Manajemen inventaris</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.pengaduan.index') }}"
                    class="block p-4 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition border border-indigo-200">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clipboard-list text-white text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold text-gray-800">Kelola Pengaduan</p>
                            <p class="text-xs text-gray-600">Monitoring aduan</p>
                        </div>
                    </div>
                </a>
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
