@extends('layouts.petugas')

@section('title', 'Kelola Pengaduan')

@section('content')
    @php
        // Fallback untuk memastikan variabel tersedia
        $currentStatus = $currentStatus ?? 'all';
        $currentPetugasId = $currentPetugasId ?? null;
    @endphp

    <div class="container mx-auto px-4 py-6">
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6 shadow">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <!-- Header with Filter -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Pengaduan</h1>
                <p class="text-gray-600 mt-1">Tangani pengaduan yang telah disetujui admin</p>
            </div>

            <!-- Status Filter -->
            <div class="mt-4 sm:mt-0">
                <div class="flex rounded-md shadow-sm flex-wrap">
                    <a href="{{ route('petugas.pengaduan.index') }}"
                        class="px-4 py-2 text-sm font-medium {{ $currentStatus == 'all' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }} rounded-l-md">
                        Semua
                    </a>
                    <a href="{{ route('petugas.pengaduan.index', ['status' => 'diajukan']) }}"
                        class="px-4 py-2 text-sm font-medium {{ $currentStatus == 'diajukan' ? 'bg-orange-600 text-white' : 'bg-white text-gray-700 border-t border-b border-gray-300 hover:bg-gray-50' }} -ml-px">
                        Diajukan
                    </a>
                    <a href="{{ route('petugas.pengaduan.index', ['status' => 'diproses']) }}"
                        class="px-4 py-2 text-sm font-medium {{ $currentStatus == 'diproses' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border-t border-b border-gray-300 hover:bg-gray-50' }} -ml-px">
                        Diproses
                    </a>
                    <a href="{{ route('petugas.pengaduan.index', ['status' => 'selesai']) }}"
                        class="px-4 py-2 text-sm font-medium {{ $currentStatus == 'selesai' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 border-t border-b border-gray-300 hover:bg-gray-50' }} -ml-px">
                        Selesai
                    </a>
                    <a href="{{ route('petugas.pengaduan.index', ['status' => 'ditolak']) }}"
                        class="px-4 py-2 text-sm font-medium {{ $currentStatus == 'ditolak' ? 'bg-red-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }} -ml-px rounded-r-md">
                        Ditolak
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-paper-plane text-orange-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-orange-800">Diajukan</p>
                        <p class="text-lg font-bold text-orange-900">
                            {{ $stats['diajukan'] ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-spinner text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-blue-800">Diproses</p>
                        <p class="text-lg font-bold text-blue-900">
                            {{ $stats['diproses'] ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">Selesai</p>
                        <p class="text-lg font-bold text-green-900">
                            {{ $stats['selesai'] ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">Ditolak</p>
                        <p class="text-lg font-bold text-red-900">
                            {{ $stats['ditolak'] ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pengaduan List -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if ($pengaduan->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Pengaduan
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Item & Lokasi
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Pelapor
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($pengaduan as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div>
                                            <h3 class="text-sm font-medium text-gray-900">{{ $item->nama_pengaduan }}</h3>
                                            <p class="text-sm text-gray-500">{{ Str::limit($item->deskripsi, 50) }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div>
                                            @if ($item->id_temporary)
                                                {{-- Barang Temporary - Perlu Validasi Admin --}}
                                                <p class="text-sm font-medium text-orange-900">
                                                    {{ $item->temporaryItem->nama_barang_baru ?? 'Barang Baru' }}
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    {{ $item->subLokasi->nama_lokasi ?? 'Sub-lokasi tidak diketahui' }}
                                                    @if ($item->subLokasi && $item->subLokasi->lokasi)
                                                        <br><span
                                                            class="text-xs">{{ $item->subLokasi->lokasi->nama_lokasi }}</span>
                                                    @endif
                                                </p>
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800 mt-1">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    Barang Temporary - Menunggu Validasi Admin
                                                </span>
                                            @elseif($item->item)
                                                {{-- Item yang memang sudah terdaftar --}}
                                                <p class="text-sm font-medium text-gray-900">
                                                    {{ $item->item->nama_item }}
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    @if ($item->item->listLokasi)
                                                        {{ $item->item->listLokasi->nama_lokasi }}
                                                        @if ($item->item->listLokasi->lokasi)
                                                            <br><span
                                                                class="text-xs">{{ $item->item->listLokasi->lokasi->nama_lokasi }}</span>
                                                        @endif
                                                    @else
                                                        Sub-lokasi tidak diketahui
                                                    @endif
                                                </p>
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                                                    <i class="fas fa-box mr-1"></i>
                                                    Item Terdaftar
                                                </span>
                                            @else
                                                {{-- Fallback jika tidak ada item --}}
                                                <p class="text-sm font-medium text-gray-500">Item tidak ditemukan</p>
                                                <p class="text-sm text-gray-400">
                                                    {{ $item->listLokasi->nama_lokasi ?? '-' }}</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $item->user->name ?? 'User tidak ditemukan' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($item->status == 'Diajukan')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <i class="fas fa-paper-plane mr-1"></i>
                                                Diajukan
                                            </span>
                                        @elseif($item->status == 'Menunggu Validasi Admin')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                <i class="fas fa-hourglass-half mr-1"></i>
                                                Menunggu Admin
                                            </span>
                                        @elseif($item->status == 'Disetujui')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-exclamation-circle mr-1"></i>
                                                Menunggu Penanganan
                                            </span>
                                        @elseif($item->status == 'Diproses')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <i class="fas fa-clock mr-1"></i>
                                                Sedang Diproses
                                            </span>
                                        @elseif($item->status == 'Selesai')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Selesai
                                            </span>
                                        @elseif($item->status == 'Ditolak')
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i>
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $item->tgl_pengaduan ? \Carbon\Carbon::parse($item->tgl_pengaduan)->format('d/m/Y') : ($item->created_at ? $item->created_at->format('d/m/Y') : '-') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('petugas.pengaduan.show', $item) }}"
                                                class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1 rounded-md">
                                                <i class="fas fa-eye mr-1"></i>
                                                Detail
                                            </a>

                                            @if (in_array($item->status, ['Diajukan', 'Disetujui']))
                                                {{-- Petugas bisa langsung proses pengaduan dengan status Diajukan atau Disetujui --}}
                                                <form action="{{ route('petugas.pengaduan.proses', $item) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-md"
                                                        onclick="return confirm('Apakah Anda yakin ingin memproses pengaduan ini?')">
                                                        <i class="fas fa-play mr-1"></i>
                                                        Proses
                                                    </button>
                                                </form>
                                            @elseif($item->status == 'Diproses' && $currentPetugasId && $item->id_petugas == $currentPetugasId)
                                                <a href="{{ route('petugas.pengaduan.selesaikan', $item) }}"
                                                    class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1 rounded-md">
                                                    <i class="fas fa-check mr-1"></i>
                                                    Selesaikan
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Pengaduan</h3>
                                            <p class="text-gray-500">
                                                @if ($currentStatus == 'disetujui')
                                                    Tidak ada pengaduan baru yang perlu ditangani.
                                                @elseif($currentStatus == 'diproses')
                                                    Tidak ada pengaduan yang sedang Anda proses.
                                                @elseif($currentStatus == 'selesai')
                                                    Belum ada pengaduan yang Anda selesaikan.
                                                @else
                                                    Tidak ada pengaduan untuk ditampilkan.
                                                @endif
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if (method_exists($pengaduan, 'hasPages') && $pengaduan->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $pengaduan->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="p-12 text-center">
                    <i class="fas fa-inbox text-gray-400 text-5xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Pengaduan</h3>
                    <p class="text-gray-500">Belum ada pengaduan yang perlu ditangani.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
