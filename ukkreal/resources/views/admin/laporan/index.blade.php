@extends('layouts.admin')

@section('title', 'Laporan Pengaduan')
@section('page-title', 'Laporan Pengaduan')
@section('page-subtitle', 'Kelola dan analisis data pengaduan')

@section('content')
    <div class="p-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Pengaduan</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $totalPengaduan }}</p>
                    </div>
                    <div class="text-blue-500">
                        <i class="fas fa-clipboard-list text-4xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Belum Ditangani</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ $pengaduanBelumDitangani }}</p>
                    </div>
                    <div class="text-yellow-500">
                        <i class="fas fa-clock text-4xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Sedang Diproses</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $pengaduanDiproses }}</p>
                    </div>
                    <div class="text-blue-500">
                        <i class="fas fa-spinner text-4xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Selesai</p>
                        <p class="text-3xl font-bold text-green-600">{{ $pengaduanSelesai }}</p>
                    </div>
                    <div class="text-green-500">
                        <i class="fas fa-check-circle text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="p-6">
                <form method="GET" action="{{ route('admin.laporan') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari deskripsi atau nama pelapor..."
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Semua Status</option>
                                <option value="Dilaporkan" {{ request('status') == 'Dilaporkan' ? 'selected' : '' }}>
                                    Dilaporkan</option>
                                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses
                                </option>
                                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai
                                </option>
                            </select>
                        </div>

                        <!-- Petugas Filter (Admin Only) -->
                        @if (Auth::user()->role === 'admin' && count($petugasList) > 0)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Petugas</label>
                                <select name="petugas_id"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Semua Petugas</option>
                                    @foreach ($petugasList as $petugas)
                                        <option value="{{ $petugas->id_petugas }}"
                                            {{ request('petugas_id') == $petugas->id_petugas ? 'selected' : '' }}>
                                            {{ $petugas->nama_petugas }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Date Range -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Month & Year -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bulan & Tahun</label>
                            <div class="flex gap-2">
                                <select name="bulan"
                                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Bulan</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}"
                                            {{ request('bulan') == $i ? 'selected' : '' }}>
                                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                                <input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun"
                                    min="2020" max="{{ date('Y') }}"
                                    class="w-24 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-between items-center pt-4">
                        <div class="space-x-2">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition">
                                <i class="fas fa-filter mr-2"></i>Filter
                            </button>
                            <a href="{{ route('admin.laporan') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium transition inline-block">
                                <i class="fas fa-redo mr-2"></i>Reset
                            </a>
                        </div>

                        <div class="space-x-2">
                            <a href="{{ route('admin.laporan.export', request()->query()) }}"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium transition inline-block">
                                <i class="fas fa-file-excel mr-2"></i>Export CSV
                            </a>
                            <a href="{{ route('admin.laporan.print', request()->query()) }}" target="_blank"
                                class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-2 rounded-lg font-medium transition inline-block">
                                <i class="fas fa-print mr-2"></i>Cetak
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelapor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Petugas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($pengaduans as $index => $pengaduan)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $pengaduans->firstItem() + $index }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $pengaduan->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $pengaduan->user->name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ Str::limit($pengaduan->deskripsi, 50) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $pengaduan->lokasi->nama_lokasi ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($pengaduan->status == 'Dilaporkan')
                                            <span
                                                class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                {{ $pengaduan->status }}
                                            </span>
                                        @elseif($pengaduan->status == 'Diproses')
                                            <span
                                                class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                {{ $pengaduan->status }}
                                            </span>
                                        @else
                                            <span
                                                class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ $pengaduan->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $pengaduan->petugasHandled->nama_petugas ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <a href="{{ route('admin.pengaduan.show', $pengaduan->id_pengaduan) }}"
                                            class="text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                        <i class="fas fa-inbox text-5xl mb-4 text-gray-300"></i>
                                        <p>Tidak ada data pengaduan</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $pengaduans->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
