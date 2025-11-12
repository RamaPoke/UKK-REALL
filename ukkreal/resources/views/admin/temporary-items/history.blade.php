@extends('layouts.admin')

@section('title', 'Riwayat Validasi Barang')

@section('page-title', 'Riwayat Validasi Barang')
@section('page-subtitle', 'Histori approval dan penolakan barang baru')

@section('content')
    <div class="p-6">
        <!-- Alert Messages -->
        @if (session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative"
                role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
                <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
                <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3"
                    onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Validasi</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $tempItems->total() }}</p>
                    </div>
                    <div class="text-blue-500">
                        <i class="fas fa-clipboard-list text-4xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Disetujui</p>
                        <p class="text-3xl font-bold text-green-600">{{ $tempItems->where('id_item', '!=', null)->count() }}
                        </p>
                    </div>
                    <div class="text-green-500">
                        <i class="fas fa-check-circle text-4xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Menunggu</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ $tempItems->where('id_item', null)->count() }}</p>
                    </div>
                    <div class="text-yellow-500">
                        <i class="fas fa-clock text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Data Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Daftar Riwayat Validasi</h3>
                </div>
                <div class="p-6">
                    @if ($tempItems->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            No</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nama Barang</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Lokasi</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Pelapor</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Item Terdaftar</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tanggal</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($tempItems as $index => $item)
                                        @php
                                            $pengaduan = \App\Models\Pengaduan::where(
                                                'id_temporary',
                                                $item->id_temporary,
                                            )->first();
                                            $petugas =
                                                $pengaduan && $pengaduan->id_petugas
                                                    ? \App\Models\User::find($pengaduan->id_petugas)
                                                    : null;
                                            $pengaduanStatus = $pengaduan ? $pengaduan->status : null;
                                        @endphp
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $tempItems->firstItem() + $index }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                <div class="font-semibold">{{ $item->nama_barang_baru }}</div>
                                                <div class="text-xs text-gray-500">{{ Str::limit($item->deskripsi, 50) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                <div class="flex items-center">
                                                    <i class="fas fa-map-marker-alt text-red-500 mr-2"></i>
                                                    <div>
                                                        <div class="font-medium">
                                                            {{ $item->subLokasi->lokasi->nama_lokasi ?? '-' }}</div>
                                                        <div class="text-xs text-gray-500">
                                                            {{ $item->subLokasi->nama_lokasi ?? '-' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <div class="flex items-center">
                                                    <i class="fas fa-user text-blue-500 mr-2"></i>
                                                    {{ $item->user->name ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if ($item->id_item)
                                                    <span
                                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                        <i class="fas fa-check-circle mr-1"></i> Disetujui
                                                    </span>
                                                @else
                                                    @if ($pengaduanStatus === 'Ditolak')
                                                        <span
                                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                                            <i class="fas fa-times-circle mr-1"></i> Ditolak
                                                        </span>
                                                    @else
                                                        <span
                                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                                            <i class="fas fa-clock mr-1"></i> Menunggu
                                                        </span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                @if ($item->item)
                                                    <div class="flex items-center">
                                                        <i class="fas fa-box text-green-500 mr-2"></i>
                                                        <div>
                                                            <div class="font-medium">{{ $item->item->nama_item }}</div>
                                                            <div class="text-xs text-gray-500">ID:
                                                                #{{ $item->item->id_item }}</div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <div class="flex items-center">
                                                    <i class="fas fa-calendar text-indigo-500 mr-2"></i>
                                                    <div>
                                                        <div>{{ $item->updated_at->format('d/m/Y') }}</div>
                                                        <div class="text-xs text-gray-500">
                                                            {{ $item->updated_at->format('H:i') }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <button type="button"
                                                    class="inline-flex items-center px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition"
                                                    onclick="openModal{{ $item->id_temporary }}()">
                                                    <i class="fas fa-eye mr-1"></i> Detail
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Detail Modal -->
                                        <div id="detailModal{{ $item->id_temporary }}"
                                            class="hidden fixed inset-0 bg-black bg-opacity-50 z-50">
                                            <div class="flex items-center justify-center min-h-screen p-4">
                                                <div
                                                    class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                                                    <div
                                                        class="px-6 py-4 border-b border-gray-200 flex items-center justify-between sticky top-0 bg-white">
                                                        <h3 class="text-xl font-semibold text-gray-800">Detail Validasi:
                                                            {{ $item->nama_barang_baru }}</h3>
                                                        <button type="button"
                                                            onclick="closeModal{{ $item->id_temporary }}()"
                                                            class="text-gray-400 hover:text-gray-600">
                                                            <i class="fas fa-times text-2xl"></i>
                                                        </button>
                                                    </div>
                                                    <div class="p-6">
                                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                                            <!-- Informasi Barang -->
                                                            <div class="bg-gray-50 rounded-lg p-4">
                                                                <h4
                                                                    class="font-semibold text-gray-800 mb-3 flex items-center">
                                                                    <i class="fas fa-box text-indigo-500 mr-2"></i>
                                                                    Informasi Barang
                                                                </h4>
                                                                <div class="space-y-2 text-sm">
                                                                    <div class="flex justify-between">
                                                                        <span class="text-gray-600">Nama:</span>
                                                                        <span
                                                                            class="font-medium text-gray-900">{{ $item->nama_barang_baru }}</span>
                                                                    </div>
                                                                    <div class="flex justify-between">
                                                                        <span class="text-gray-600">Lokasi:</span>
                                                                        <span
                                                                            class="font-medium text-gray-900">{{ $item->subLokasi->lokasi->nama_lokasi ?? '-' }}</span>
                                                                    </div>
                                                                    <div class="flex justify-between">
                                                                        <span class="text-gray-600">Sub Lokasi:</span>
                                                                        <span
                                                                            class="font-medium text-gray-900">{{ $item->subLokasi->nama_lokasi ?? '-' }}</span>
                                                                    </div>
                                                                    <div class="pt-2 border-t">
                                                                        <span class="text-gray-600">Deskripsi:</span>
                                                                        <p class="text-gray-900 mt-1">
                                                                            {{ $item->deskripsi ?? '-' }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Timeline Validasi -->
                                                            <div class="bg-gray-50 rounded-lg p-4">
                                                                <h4
                                                                    class="font-semibold text-gray-800 mb-3 flex items-center">
                                                                    <i class="fas fa-clock text-blue-500 mr-2"></i>
                                                                    Timeline Validasi
                                                                </h4>
                                                                <div class="space-y-2 text-sm">
                                                                    <div class="flex justify-between">
                                                                        <span class="text-gray-600">Diajukan:</span>
                                                                        <span
                                                                            class="font-medium text-gray-900">{{ $item->created_at->format('d/m/Y H:i') }}</span>
                                                                    </div>
                                                                    <div class="flex justify-between">
                                                                        <span class="text-gray-600">Pelapor:</span>
                                                                        <span
                                                                            class="font-medium text-gray-900">{{ $item->user->name ?? 'N/A' }}</span>
                                                                    </div>
                                                                    @if ($petugas)
                                                                        <div class="flex justify-between">
                                                                            <span class="text-gray-600">Petugas:</span>
                                                                            <span
                                                                                class="font-medium text-gray-900">{{ $petugas->name }}</span>
                                                                        </div>
                                                                    @endif
                                                                    <div class="flex justify-between pt-2 border-t">
                                                                        <span class="text-gray-600">Status Akhir:</span>
                                                                        <span>
                                                                            @if ($item->id_item)
                                                                                <span
                                                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                                                    <i
                                                                                        class="fas fa-check-circle mr-1"></i>
                                                                                    Disetujui
                                                                                </span>
                                                                            @elseif($pengaduanStatus === 'Ditolak')
                                                                                <span
                                                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                                                                    <i
                                                                                        class="fas fa-times-circle mr-1"></i>
                                                                                    Ditolak
                                                                                </span>
                                                                            @else
                                                                                <span
                                                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                                                                    <i class="fas fa-clock mr-1"></i>
                                                                                    Menunggu
                                                                                </span>
                                                                            @endif
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Alasan Penolakan -->
                                                        @if ($pengaduanStatus === 'Ditolak' && $pengaduan && $pengaduan->saran_petugas)
                                                            <div
                                                                class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                                                                <h4
                                                                    class="font-semibold text-red-800 mb-2 flex items-center">
                                                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                                                    Alasan Penolakan
                                                                </h4>
                                                                <p class="text-red-700">{{ $pengaduan->saran_petugas }}
                                                                </p>
                                                            </div>
                                                        @endif

                                                        <!-- Item Terdaftar -->
                                                        @if ($item->item)
                                                            <div
                                                                class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                                                                <h4
                                                                    class="font-semibold text-green-800 mb-2 flex items-center">
                                                                    <i class="fas fa-check-circle mr-2"></i>
                                                                    Item Terdaftar
                                                                </h4>
                                                                <div class="text-green-700">
                                                                    <div class="font-semibold">
                                                                        {{ $item->item->nama_item }}
                                                                    </div>
                                                                    <div class="text-sm">ID: #{{ $item->item->id_item }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif

                                                        <!-- Foto -->
                                                        @if ($item->foto)
                                                            <div>
                                                                <h4
                                                                    class="font-semibold text-gray-800 mb-3 flex items-center">
                                                                    <i class="fas fa-camera text-purple-500 mr-2"></i>
                                                                    Foto Barang
                                                                </h4>
                                                                <img src="{{ asset('storage/' . $item->foto) }}"
                                                                    alt="Foto {{ $item->nama_barang_baru }}"
                                                                    class="w-full max-w-md rounded-lg shadow-lg">
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                                                        <button type="button"
                                                            onclick="closeModal{{ $item->id_temporary }}()"
                                                            class="w-full sm:w-auto px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition">
                                                            Tutup
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <script>
                                                function openModal{{ $item->id_temporary }}() {
                                                    document.getElementById('detailModal{{ $item->id_temporary }}').classList.remove('hidden');
                                                    document.body.style.overflow = 'hidden';
                                                }

                                                function closeModal{{ $item->id_temporary }}() {
                                                    document.getElementById('detailModal{{ $item->id_temporary }}').classList.add('hidden');
                                                    document.body.style.overflow = 'auto';
                                                }

                                                // Close on outside click
                                                document.getElementById('detailModal{{ $item->id_temporary }}').addEventListener('click', function(e) {
                                                    if (e.target === this) {
                                                        closeModal{{ $item->id_temporary }}();
                                                    }
                                                });
                                            </script>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $tempItems->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-history text-gray-400 text-6xl mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum ada riwayat validasi</h3>
                            <p class="text-gray-500">Riwayat validasi akan muncul setelah admin melakukan validasi barang.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endsection
