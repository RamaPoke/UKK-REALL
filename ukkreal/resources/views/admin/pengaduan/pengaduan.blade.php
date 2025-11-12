@extends('layouts.admin')

@section('title', 'Daftar Pengaduan')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Pengaduan</h1>
        </div>

        <!-- Filter Status -->
        <div class="mb-6 bg-white rounded-lg shadow p-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.pengaduan.index') }}"
                    class="px-4 py-2 rounded-md text-sm font-medium transition-colors {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-list mr-1"></i> Semua
                </a>
                <a href="{{ route('admin.pengaduan.index', ['status' => 'Diajukan']) }}"
                    class="px-4 py-2 rounded-md text-sm font-medium transition-colors {{ request('status') == 'Diajukan' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-paper-plane mr-1"></i> Diajukan
                </a>
                <a href="{{ route('admin.pengaduan.index', ['status' => 'Disetujui']) }}"
                    class="px-4 py-2 rounded-md text-sm font-medium transition-colors {{ request('status') == 'Disetujui' ? 'bg-indigo-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-check-circle mr-1"></i> Disetujui
                </a>
                <a href="{{ route('admin.pengaduan.index', ['status' => 'Menunggu Validasi Admin']) }}"
                    class="px-4 py-2 rounded-md text-sm font-medium transition-colors {{ request('status') == 'Menunggu Validasi Admin' ? 'bg-purple-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-hourglass-half mr-1"></i> Validasi Barang
                </a>
                <a href="{{ route('admin.pengaduan.index', ['status' => 'Diproses']) }}"
                    class="px-4 py-2 rounded-md text-sm font-medium transition-colors {{ request('status') == 'Diproses' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-cog mr-1"></i> Diproses
                </a>
                <a href="{{ route('admin.pengaduan.index', ['status' => 'Selesai']) }}"
                    class="px-4 py-2 rounded-md text-sm font-medium transition-colors {{ request('status') == 'Selesai' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-check-double mr-1"></i> Selesai
                </a>
                <a href="{{ route('admin.pengaduan.index', ['status' => 'Ditolak']) }}"
                    class="px-4 py-2 rounded-md text-sm font-medium transition-colors {{ request('status') == 'Ditolak' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <i class="fas fa-times-circle mr-1"></i> Ditolak
                </a>
            </div>
        </div>

        <!-- Tabel Pengaduan -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pelapor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis
                                Aduan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tanggal</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($pengaduans as $key => $pengaduan)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $pengaduans->firstItem() + $key }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div
                                                class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <i class="fas fa-user text-blue-600"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $pengaduan->user->nama ?? 'N/A' }}</div>
                                            <div class="text-xs text-gray-500">{{ $pengaduan->user->username ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ Str::limit($pengaduan->deskripsi, 40) }}</div>
                                    @if ($pengaduan->id_item)
                                        <div class="text-xs text-gray-500 mt-1">
                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                            {{ $pengaduan->item->listLokasi->nama_lokasi ?? 'Lokasi tidak tersedia' }}
                                        </div>
                                    @else
                                        <div class="text-xs text-orange-600 mt-1">
                                            <i class="fas fa-plus-circle mr-1"></i> Barang Baru
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($pengaduan->id_item && $pengaduan->item)
                                        <div class="text-sm text-gray-900">{{ $pengaduan->item->nama_item }}</div>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                            <i class="fas fa-exclamation-circle mr-1"></i> Menunggu Validasi
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusConfig = [
                                            'Diajukan' => [
                                                'bg' => 'bg-yellow-100',
                                                'text' => 'text-yellow-800',
                                                'icon' => 'fa-paper-plane',
                                            ],
                                            'Disetujui' => [
                                                'bg' => 'bg-indigo-100',
                                                'text' => 'text-indigo-800',
                                                'icon' => 'fa-check-circle',
                                            ],
                                            'Menunggu Validasi Admin' => [
                                                'bg' => 'bg-purple-100',
                                                'text' => 'text-purple-800',
                                                'icon' => 'fa-hourglass-half',
                                            ],
                                            'Diproses' => [
                                                'bg' => 'bg-blue-100',
                                                'text' => 'text-blue-800',
                                                'icon' => 'fa-cog',
                                            ],
                                            'Selesai' => [
                                                'bg' => 'bg-green-100',
                                                'text' => 'text-green-800',
                                                'icon' => 'fa-check-double',
                                            ],
                                            'Ditolak' => [
                                                'bg' => 'bg-red-100',
                                                'text' => 'text-red-800',
                                                'icon' => 'fa-times-circle',
                                            ],
                                        ];
                                        $config = $statusConfig[$pengaduan->status] ?? [
                                            'bg' => 'bg-gray-100',
                                            'text' => 'text-gray-800',
                                            'icon' => 'fa-question',
                                        ];
                                    @endphp
                                    <span
                                        class="px-2.5 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                        <i class="fas {{ $config['icon'] }} mr-1.5"></i>
                                        {{ $pengaduan->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <i class="far fa-calendar-alt mr-1 text-gray-400"></i>
                                        {{ $pengaduan->tgl_pengaduan ? \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d/m/Y') : '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $pengaduan->tgl_pengaduan ? \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->diffForHumans() : '' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Tombol Detail -->
                                        <a href="{{ route('admin.pengaduan.show', $pengaduan) }}"
                                            class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors shadow-sm"
                                            title="Lihat Detail">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </a>

                                        <!-- Tombol Hapus (untuk pengaduan yang masih bisa dibatalkan) -->
                                        @if (in_array($pengaduan->status, ['Diajukan', 'Ditolak']))
                                            <form action="{{ route('admin.pengaduan.destroy', $pengaduan) }}"
                                                method="POST" class="inline-block"
                                                onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors shadow-sm"
                                                    title="Hapus Pengaduan">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <i class="fas fa-inbox text-5xl mb-3"></i>
                                        <p class="text-lg font-medium">Tidak ada pengaduan yang ditemukan</p>
                                        <p class="text-sm mt-1">Belum ada pengaduan
                                            {{ request('status') ? 'dengan status ' . request('status') : '' }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($pengaduans->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $pengaduans->links() }}
                </div>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="fixed bottom-4 right-4">
            <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
                {{ session('success') }}
            </div>
        </div>
    @endif

@endsection
