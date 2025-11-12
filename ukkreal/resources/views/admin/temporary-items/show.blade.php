@extends('layouts.admin')

@section('title', 'Validasi Barang: ' . $tempItem->nama_barang_baru)

@section('page-title', 'Detail Validasi Barang')
@section('page-subtitle', 'Review dan validasi barang yang diajukan')

@section('content')
    <div class="fadeIn">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.pending-validations') }}"
                class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Validasi
            </a>
        </div>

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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Side: Item Details - Spans 2 columns -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Informasi Barang -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-box text-blue-600 mr-3"></i>
                        Informasi Barang
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Nama Barang</p>
                                <p class="text-sm text-gray-900 font-medium">{{ $tempItem->nama_barang_baru }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Lokasi</p>
                                <p class="text-sm text-gray-900">{{ $tempItem->listLokasi->lokasi->nama_lokasi ?? '-' }} -
                                    {{ $tempItem->listLokasi->nama_lokasi ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Deskripsi</p>
                                <p class="text-sm text-gray-700">{{ $tempItem->deskripsi ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Pelapor</p>
                                <p class="text-sm text-gray-900">{{ $tempItem->user->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $tempItem->user->email ?? '' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Disetujui Petugas</p>
                                <p class="text-sm text-gray-900">{{ $tempItem->petugasApprover->nama_petugas ?? 'N/A' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Tanggal Pengajuan</p>
                                <p class="text-sm text-gray-700">{{ $tempItem->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    @if ($tempItem->foto)
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Foto Barang</p>
                            <img src="{{ asset('storage/' . $tempItem->foto) }}"
                                alt="Foto {{ $tempItem->nama_barang_baru }}"
                                class="rounded-lg shadow-md w-full max-w-md object-cover">
                        </div>
                    @endif
                </div>

                <!-- Related Pengaduan -->
                @if ($relatedPengaduan)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-clipboard-list text-indigo-600 mr-3"></i>
                            Pengaduan Terkait
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">ID Pengaduan</p>
                                <p class="text-sm text-gray-900">#{{ $relatedPengaduan->id_pengaduan }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Status</p>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                    {{ $relatedPengaduan->status }}
                                </span>
                            </div>
                            <div class="col-span-2">
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Judul Pengaduan</p>
                                <p class="text-sm text-gray-900">{{ $relatedPengaduan->nama_pengaduan }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Tanggal Pengaduan</p>
                                <p class="text-sm text-gray-700">{{ $relatedPengaduan->tgl_pengaduan->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Side: Action Panel -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-tasks text-yellow-600 mr-3"></i>
                        Aksi Validasi
                    </h3>

                    <!-- Informasi yang akan didaftarkan -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <p class="text-xs font-semibold text-blue-700 uppercase mb-3">Data yang akan didaftarkan:</p>
                        <div class="space-y-2 text-sm">
                            <div>
                                <span class="text-gray-600">Nama Barang:</span>
                                <p class="font-medium text-gray-900">{{ $tempItem->nama_barang_baru }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Lokasi:</span>
                                <p class="font-medium text-gray-900">
                                    {{ $tempItem->listLokasi->lokasi->nama_lokasi ?? '-' }} -
                                    {{ $tempItem->listLokasi->nama_lokasi ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Kategori:</span>
                                <p class="font-medium text-gray-900">{{ $tempItem->listLokasi->nama_lokasi ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Approve Form -->
                    <form action="{{ route('admin.temp-items.approve', $tempItem) }}" method="POST" class="mb-6">
                        @csrf
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-4 py-3 rounded-lg font-semibold shadow-sm hover:shadow transition-all"
                            onclick="return confirm('Setujui dan daftarkan barang ini ke inventaris?')">
                            <i class="fas fa-check mr-2"></i> Setujui & Daftarkan
                        </button>
                    </form>

                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Atau Tolak Pengajuan</h4>

                        <!-- Reject Form -->
                        <form action="{{ route('admin.temp-items.reject', $tempItem) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="alasan_penolakan" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Alasan Penolakan <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    id="alasan_penolakan" name="alasan_penolakan" rows="3" placeholder="Jelaskan alasan penolakan..." required></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-3 rounded-lg font-semibold shadow-sm hover:shadow transition-all"
                                onclick="return confirm('Tolak pengajuan barang ini? Pengaduan terkait akan ditolak.')">
                                <i class="fas fa-times mr-2"></i> Tolak Pengajuan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
