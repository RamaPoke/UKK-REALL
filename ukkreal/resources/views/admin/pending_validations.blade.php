@extends('layouts.admin')

@section('title', 'Validasi Barang Baru')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Validasi Barang Baru</h1>
                        <p class="text-gray-600 mt-2">Barang baru dari pengaduan yang menunggu validasi untuk masuk ke master
                            data</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>

                <!-- Info Box Alur Sistem -->
                <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-500 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-semibold text-blue-900">Alur Sistem Barang Baru:</h3>
                            <div class="mt-2 text-sm text-blue-800 space-y-1">
                                <p><i class="fas fa-check text-green-600 mr-2"></i><strong>Pengaduan:</strong> Petugas sudah
                                    bisa langsung proses pengaduan (tidak perlu tunggu validasi)</p>
                                <p><i class="fas fa-hourglass-half text-yellow-600 mr-2"></i><strong>Barang Baru:</strong>
                                    Admin validasi barang di sini untuk masuk ke master data item</p>
                                <p><i class="fas fa-arrow-right text-blue-600 mr-2"></i>Setelah disetujui: Barang masuk ke
                                    daftar item resmi dan bisa digunakan untuk pengaduan lain</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div
                    class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center">
                    <i class="fas fa-check-circle mr-3"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg flex items-center">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($validationList->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($validationList as $validation)
                        @php
                            $tempItem = $validation->temporary_item;
                            $pengaduan = $validation->pengaduan;
                        @endphp
                        <div
                            class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 hover:shadow-xl transition-shadow">
                            <!-- Header -->
                            <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 px-6 py-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="text-white font-bold text-lg">
                                            @if ($pengaduan)
                                                #{{ $pengaduan->id_pengaduan }} - {{ $pengaduan->nama_pengaduan }}
                                            @else
                                                Pengaduan Tidak Ditemukan
                                            @endif
                                        </h3>
                                        <p class="text-yellow-100 text-sm mt-1">
                                            <i class="fas fa-user mr-1"></i>{{ $tempItem->user->name ?? 'N/A' }}
                                        </p>
                                    </div>
                                    @if ($pengaduan)
                                        <span class="px-3 py-1 bg-white text-yellow-700 text-xs font-semibold rounded-full">
                                            {{ $pengaduan->status }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Body -->
                            <div class="p-6">
                                <!-- Temporary Item Info -->
                                @if ($tempItem)
                                    <div class="mb-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                                        <h4 class="font-semibold text-blue-900 mb-2">
                                            <i class="fas fa-box mr-2"></i>Barang Baru yang Diajukan
                                        </h4>
                                        <div class="space-y-2 text-sm">
                                            <div class="flex">
                                                <span class="text-gray-600 w-32">Nama Barang:</span>
                                                <span class="font-medium text-gray-900">{{ $tempItem->nama_item }}</span>
                                            </div>
                                            <div class="flex">
                                                <span class="text-gray-600 w-32">Lokasi:</span>
                                                <span
                                                    class="font-medium text-gray-900">{{ $tempItem->listLokasi->lokasi->nama_lokasi ?? '-' }}
                                                    - {{ $tempItem->listLokasi->nama_lokasi ?? '-' }}</span>
                                            </div>
                                            @if ($tempItem->deskripsi)
                                                <div class="mt-2 pt-2 border-t border-blue-200">
                                                    <span class="text-gray-600">Deskripsi:</span>
                                                    <p class="text-gray-700 mt-1">{{ $tempItem->deskripsi }}</p>
                                                </div>
                                            @endif
                                            @if ($tempItem->foto)
                                                <div class="mt-3">
                                                    <a href="{{ asset('storage/' . $tempItem->foto) }}" target="_blank"
                                                        class="text-blue-600 hover:text-blue-800 text-sm">
                                                        <i class="fas fa-image mr-1"></i>Lihat Foto Barang
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-4 p-4 bg-red-50 rounded-lg border border-red-200">
                                        <p class="text-red-700 text-sm">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>
                                            Data barang baru tidak ditemukan
                                        </p>
                                    </div>
                                @endif

                                <!-- Pengaduan Info -->
                                @if ($pengaduan)
                                    <div class="mb-4">
                                        <h4 class="font-semibold text-gray-900 mb-2">Detail Pengaduan</h4>
                                        <div class="space-y-2 text-sm">
                                            <div class="flex">
                                                <span class="text-gray-600 w-32">Nama Barang:</span>
                                                <span
                                                    class="font-medium text-gray-900">{{ $tempItem->nama_item ?? '-' }}</span>
                                            </div>
                                            <div class="flex">
                                                <span class="text-gray-600 w-32">Nama Pengaduan:</span>
                                                <span
                                                    class="font-medium text-gray-900">{{ $pengaduan->nama_pengaduan }}</span>
                                            </div>
                                            <div class="flex">
                                                <span class="text-gray-600 w-32">Deskripsi:</span>
                                                <span class="text-gray-700">{{ $pengaduan->deskripsi }}</span>
                                            </div>
                                            <div class="flex">
                                                <span class="text-gray-600 w-32">Pelapor:</span>
                                                <span class="text-gray-700">{{ $pengaduan->user->name ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <p class="text-gray-500 text-xs mt-2">
                                            <i class="fas fa-clock mr-1"></i>
                                            Diajukan:
                                            {{ $pengaduan->tgl_pengaduan ? \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d M Y H:i') : '-' }}
                                        </p>
                                    </div>
                                @endif

                                <!-- Actions -->
                                <div class="flex gap-3 pt-4 border-t border-gray-200">
                                    @if ($pengaduan)
                                        <a href="{{ route('admin.pengaduan.show', $pengaduan) }}"
                                            class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors text-center">
                                            <i class="fas fa-eye mr-2"></i>Detail Lengkap
                                        </a>

                                        <form action="{{ route('admin.pengaduan.approve-item', $pengaduan) }}"
                                            method="POST" class="flex-1"
                                            onsubmit="return confirm('Setujui barang baru ini dan tambahkan ke sistem?')">
                                            @csrf
                                            <button type="submit"
                                                class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                                                <i class="fas fa-check mr-2"></i>Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.pengaduan.reject-item', $pengaduan) }}"
                                            method="POST" class="flex-1"
                                            onsubmit="return confirm('Tolak barang baru ini? Barang tidak akan ditambahkan ke sistem.')">
                                            @csrf
                                            <button type="submit"
                                                class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                                                <i class="fas fa-times mr-2"></i>Tolak
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                    <div class="inline-block p-6 bg-gray-100 rounded-full mb-4">
                        <i class="fas fa-check-circle text-6xl text-green-500"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak Ada Validasi Pending</h3>
                    <p class="text-gray-600 mb-6">
                        Semua pengaduan dengan barang baru telah divalidasi.
                    </p>
                    <a href="{{ route('admin.dashboard') }}"
                        class="inline-block px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Auto-hide notifications
        setTimeout(() => {
            const notifications = document.querySelectorAll('.bg-green-100, .bg-red-100');
            notifications.forEach(notif => {
                if (notif.parentElement.classList.contains('mb-6')) {
                    notif.style.transition = 'opacity 0.5s';
                    notif.style.opacity = '0';
                    setTimeout(() => notif.remove(), 500);
                }
            });
        }, 5000);
    </script>
@endsection
