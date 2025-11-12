@extends('layouts.admin')

@section('title', 'Validasi Barang Baru')

@section('page-title', 'Barang Baru Menunggu Validasi')
@section('page-subtitle', 'Review dan validasi barang yang diajukan petugas')

@section('content')
    <div class="fadeIn">
        <!-- Alert Messages -->
        @if (session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-r-lg shadow-sm"
                role="alert">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3 text-green-500"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-r-lg shadow-sm"
                role="alert">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Data Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">Daftar Barang Menunggu Validasi</h3>
                <p class="text-sm text-gray-500 mt-1">Total: {{ $tempItems->total() }} barang menunggu approval</p>
            </div>
            <div class="p-6">
                @if ($tempItems->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        No</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Nama Barang</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Lokasi</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Pelapor</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Status Pengaduan</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Tanggal Pengajuan</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Status Validasi</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($tempItems as $index => $item)
                                    @php
                                        $pengaduan = $item->pengaduan->first();

                                        $statusClasses = match ($pengaduan?->status) {
                                            'Diajukan' => 'bg-gray-100 text-gray-700',
                                            'Disetujui' => 'bg-green-100 text-green-700',
                                            'Diproses' => 'bg-blue-100 text-blue-700',
                                            'Selesai' => 'bg-green-100 text-green-700',
                                            'Ditolak' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-700',
                                        };
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 py-4 text-sm text-gray-700">{{ $tempItems->firstItem() + $index }}
                                        </td>
                                        <td class="px-4 py-4">
                                            <p class="text-sm font-semibold text-gray-900">{{ $item->nama_barang_baru }}</p>
                                            <p class="text-xs text-gray-500 mt-1">{{ Str::limit($item->deskripsi, 60) }}</p>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            {{ $item->listLokasi->lokasi->nama_lokasi ?? '-' }} -
                                            {{ $item->listLokasi->nama_lokasi ?? '-' }}</td>
                                        <td class="px-4 py-4">
                                            <p class="text-sm text-gray-900">{{ $item->user->name ?? 'N/A' }}</p>
                                            <p class="text-xs text-gray-500">{{ $item->user->email ?? 'N/A' }}</p>
                                        </td>
                                        <td class="px-4 py-4">
                                            @if ($pengaduan)
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $statusClasses }}">
                                                    {{ $pengaduan->status }}
                                                </span>
                                            @else
                                                <span class="text-xs text-gray-400">Tidak ada pengaduan</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            {{ $item->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-4">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                                Menunggu Admin
                                            </span>
                                        </td>
                                        <td class="px-4 py-4">
                                            <a href="{{ route('admin.temp-items.show', $item) }}"
                                                class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors">
                                                <i class="fas fa-eye mr-2"></i> Review
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6 flex justify-center">
                        {{ $tempItems->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 mb-4">
                            <i class="fas fa-check-circle text-green-600 text-3xl"></i>
                        </div>
                        <h5 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada barang yang menunggu validasi</h5>
                        <p class="text-sm text-gray-500">Semua barang baru telah divalidasi.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "pageLength": 10,
                "searching": true,
                "ordering": true,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                }
            });
        });
    </script>
@endpush
