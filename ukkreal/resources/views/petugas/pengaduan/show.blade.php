@extends('layouts.petugas')

@section('title', 'Detail Pengaduan')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Pengaduan</h1>
                <p class="text-gray-600 mt-1">Informasi lengkap tentang pengaduan</p>
            </div>
            <a href="{{ route('petugas.pengaduan.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>

        <!-- Alert Barang Baru Ditolak Admin -->
        @if (isset($rejectedTempItem) && $rejectedTempItem)
            <div class="bg-red-50 border-l-4 border-red-500 p-6 mb-6 rounded-lg shadow-md">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-lg font-bold text-red-800 mb-2">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Barang Baru Ditolak oleh Admin
                        </h3>
                        <div class="bg-white rounded-lg p-4 border border-red-200 mb-3">
                            <p class="text-sm text-gray-600 mb-2"><strong>Nama Barang:</strong>
                                {{ $rejectedTempItem->nama_barang_baru }}</p>
                            <p class="text-sm text-gray-600 mb-3"><strong>Lokasi:</strong>
                                {{ $rejectedTempItem->listLokasi->lokasi->nama_lokasi ?? '-' }} -
                                {{ $rejectedTempItem->listLokasi->nama_lokasi ?? '-' }}</p>
                            <div class="bg-red-50 p-3 rounded border border-red-200">
                                <p class="text-sm text-gray-700"><strong class="text-red-700">Pengaduan Ditolak</strong></p>
                                <p class="text-sm text-gray-800 mt-1">
                                    {{ $pengaduan->saran_petugas ?? 'Barang baru tidak dapat divalidasi oleh admin.' }}
                                </p>
                            </div>
                        </div>
                        <p class="text-sm text-red-700 mb-3">
                            <strong>Status:</strong> Pengaduan ini telah ditolak karena barang baru tidak dapat divalidasi
                            oleh admin.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Basic Info -->
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-800">{{ $pengaduan->pengaduan }}</h2>

                        @if ($pengaduan->status == 'Diajukan')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-2"></i>
                                Menunggu Persetujuan
                            </span>
                        @elseif ($pengaduan->status == 'Disetujui')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-2"></i>
                                Disetujui - Siap Diproses
                            </span>
                        @elseif($pengaduan->status == 'Diproses')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-cog fa-spin mr-2"></i>
                                Sedang Diproses
                            </span>
                        @elseif($pengaduan->status == 'Selesai')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-2"></i>
                                Selesai
                            </span>
                        @elseif($pengaduan->status == 'Ditolak')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times-circle mr-2"></i>
                                Ditolak
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Deskripsi Pengaduan</h3>
                            <p class="text-gray-900">{{ $pengaduan->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                        </div>

                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-1">Tanggal Pengaduan</h3>
                            <p class="text-gray-900">
                                {{ $pengaduan->tgl_pengaduan ? \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d F Y, H:i') : 'Tidak diketahui' }}
                            </p>
                        </div>
                    </div>

                    @if ($pengaduan->foto)
                        <div class="mt-6">
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Foto Pengaduan</h3>
                            <div class="relative inline-block">
                                <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto Pengaduan"
                                    class="w-full max-w-md h-64 object-cover rounded-lg shadow-md cursor-pointer"
                                    onclick="openImageModal(this.src)">
                                <div
                                    class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-10 transition-opacity rounded-lg flex items-center justify-center opacity-0 hover:opacity-100">
                                    <i class="fas fa-search-plus text-white text-xl"></i>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Item Information -->
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Item</h2>

                    @if ($temporaryItem)
                        {{-- Ada temporary item - ini adalah barang baru --}}
                        <div class="border-l-4 border-orange-500 bg-orange-50 p-4 mb-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-plus-circle text-orange-600 mr-2"></i>
                                    <span class="text-orange-800 font-medium">
                                        @if ($temporaryItem->id_item)
                                            Item Baru - Sudah Divalidasi Admin
                                        @elseif($pengaduan->status === 'Disetujui')
                                            Item Baru - Menunggu Validasi Admin
                                        @else
                                            Item Baru - Perlu Validasi
                                        @endif
                                    </span>
                                </div>
                                @if (!$temporaryItem->id_item && $pengaduan->status === 'Diajukan')
                                    <span class="bg-orange-200 text-orange-800 px-3 py-1 rounded-full text-xs font-medium">
                                        Menunggu Aksi Petugas
                                    </span>
                                @elseif(!$temporaryItem->id_item && $pengaduan->status === 'Disetujui')
                                    <span class="bg-purple-200 text-purple-800 px-3 py-1 rounded-full text-xs font-medium">
                                        Menunggu Admin
                                    </span>
                                @elseif($temporaryItem->id_item)
                                    <span class="bg-green-200 text-green-800 px-3 py-1 rounded-full text-xs font-medium">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Divalidasi Admin
                                    </span>
                                @endif
                            </div>
                            <p class="text-orange-700 text-sm mt-1">
                                @if ($temporaryItem->id_item)
                                    Item baru ini telah divalidasi dan didaftarkan oleh admin. Sekarang dapat diproses.
                                @else
                                    Pengguna melaporkan item baru yang belum terdaftar dalam sistem.
                                @endif
                            </p>
                        </div>

                        {{-- Data dari temporary_item (input asli user) --}}
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <h3 class="text-sm font-semibold text-blue-900 mb-2">
                                <i class="fas fa-user-edit mr-1"></i>
                                Data yang Diinputkan User:
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="text-xs font-medium text-gray-500 mb-1">Nama Barang Baru</h4>
                                    <p class="text-gray-900 font-medium">{{ $temporaryItem->nama_barang_baru }}</p>
                                </div>

                                <div>
                                    <h4 class="text-xs font-medium text-gray-500 mb-1">Lokasi</h4>
                                    <p class="text-gray-900">{{ $temporaryItem->listLokasi->lokasi->nama_lokasi ?? '-' }} -
                                        {{ $temporaryItem->listLokasi->nama_lokasi ?? '-' }}</p>
                                </div>

                                <div class="md:col-span-2">
                                    <h4 class="text-xs font-medium text-gray-500 mb-1">Deskripsi</h4>
                                    <p class="text-gray-900">{{ $temporaryItem->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                                </div>

                                <div>
                                    <h4 class="text-xs font-medium text-gray-500 mb-1">Status Validasi</h4>
                                    <p class="text-gray-900">
                                        @if (!$temporaryItem->id_item && $pengaduan->status === 'Diajukan')
                                            Menunggu Validasi Petugas
                                        @elseif(!$temporaryItem->id_item && $pengaduan->status === 'Disetujui')
                                            Dikirim ke Admin
                                        @elseif($temporaryItem->id_item)
                                            Disetujui Admin
                                        @elseif($pengaduan->status === 'Ditolak')
                                            Ditolak
                                        @else
                                            Menunggu
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if ($temporaryItem->foto)
                            <div class="mt-4">
                                <h3 class="text-sm font-medium text-gray-500 mb-2">Foto Item Baru (Upload User)</h3>
                                <img src="{{ asset('storage/' . $temporaryItem->foto) }}" alt="Foto Item Baru"
                                    class="w-32 h-32 object-cover rounded-lg shadow-md cursor-pointer"
                                    onclick="openImageModal(this.src)">
                            </div>
                        @endif

                        @if ($pengaduan->item && $temporaryItem->id_item)
                            {{-- Tampilkan juga data setelah didaftarkan admin --}}
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mt-4">
                                <h3 class="text-sm font-semibold text-green-900 mb-2">
                                    <i class="fas fa-check-double mr-1"></i>
                                    Data Setelah Didaftarkan Admin:
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <h4 class="text-xs font-medium text-gray-500 mb-1">Nama Item (Terdaftar)</h4>
                                        <p class="text-gray-900 font-medium">{{ $pengaduan->item->nama_item }}</p>
                                    </div>

                                    <div>
                                        <h4 class="text-xs font-medium text-gray-500 mb-1">Lokasi (Sistem)</h4>
                                        <p class="text-gray-900">
                                            @if ($pengaduan->item && $pengaduan->item->listLokasi)
                                                {{ $pengaduan->item->listLokasi->nama_lokasi }}
                                                @if ($pengaduan->item->listLokasi->lokasi)
                                                    <br><span
                                                        class="text-xs text-gray-600">{{ $pengaduan->item->listLokasi->lokasi->nama_lokasi }}</span>
                                                @endif
                                            @else
                                                {{ $pengaduan->item->lokasi }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @elseif ($pengaduan->item)
                        {{-- Item yang memang sudah terdaftar sejak awal (bukan barang baru) --}}
                        <div class="border-l-4 border-blue-500 bg-blue-50 p-4 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-box text-blue-600 mr-2"></i>
                                <span class="text-blue-800 font-medium">Item Terdaftar</span>
                            </div>
                            <p class="text-blue-700 text-sm mt-1">Item ini sudah terdaftar dalam sistem inventory.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Nama Item</h3>
                                <p class="text-gray-900">{{ $pengaduan->item->nama_item }}</p>
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Sub-Lokasi</h3>
                                <p class="text-gray-900">
                                    @if ($pengaduan->item && $pengaduan->item->listLokasi)
                                        {{ $pengaduan->item->listLokasi->nama_lokasi }}
                                    @else
                                        Tidak diketahui
                                    @endif
                                </p>
                            </div>

                            @if ($pengaduan->item && $pengaduan->item->listLokasi && $pengaduan->item->listLokasi->lokasi)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 mb-1">Lokasi Utama</h3>
                                    <p class="text-gray-900">{{ $pengaduan->item->listLokasi->lokasi->nama_lokasi }}</p>
                                </div>
                            @endif

                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Deskripsi Item</h3>
                                <p class="text-gray-900">{{ $pengaduan->item->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                            </div>
                        </div>

                        @if ($pengaduan->item->foto)
                            <div class="mt-6">
                                <h3 class="text-sm font-medium text-gray-500 mb-2">Foto Item</h3>
                                <img src="{{ asset('storage/' . $pengaduan->item->foto) }}" alt="Foto Item"
                                    class="w-32 h-32 object-cover rounded-lg shadow-md cursor-pointer"
                                    onclick="openImageModal(this.src)">
                            </div>
                        @endif
                    @else
                        {{-- Item baru - diperlakukan sama seperti item terdaftar --}}
                        {{-- Tidak ada box warning khusus, admin yang akan validasi secara terpisah --}}

                        {{-- Informasi item baru dari pengaduan --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Nama Item (Dilaporkan)</h3>
                                <p class="text-gray-900">{{ $pengaduan->nama_pengaduan ?: 'Tidak disebutkan' }}</p>
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Lokasi (Dilaporkan)</h3>
                                <p class="text-gray-900">{{ $pengaduan->lokasi ?: 'Tidak disebutkan' }}</p>
                            </div>

                            <div class="md:col-span-2">
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Deskripsi</h3>
                                <p class="text-gray-900">{{ $pengaduan->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                            </div>
                        </div>

                        @if ($pengaduan->foto)
                            <div class="mt-6">
                                <h3 class="text-sm font-medium text-gray-500 mb-2">Foto Item</h3>
                                <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto Item"
                                    class="w-32 h-32 object-cover rounded-lg shadow-md cursor-pointer"
                                    onclick="openImageModal(this.src)">
                            </div>
                        @endif

                        {{-- Section validasi item baru tahap 1 dihapus - petugas langsung approve/reject di panel Aksi --}}
                    @endif
                </div>

                <!-- Petugas Notes (if completed) -->
                @if ($pengaduan->status == 'Selesai' && $pengaduan->saran_petugas)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <h2 class="text-xl font-bold text-green-800 mb-4">
                            <i class="fas fa-comments mr-2"></i>
                            Catatan Petugas
                        </h2>
                        <p class="text-green-700">{{ $pengaduan->saran_petugas }}</p>
                        <p class="text-sm text-green-600 mt-2">
                            Diselesaikan pada:
                            {{ $pengaduan->tanggal_selesai ? \Carbon\Carbon::parse($pengaduan->tanggal_selesai)->format('d F Y, H:i') : 'Tidak diketahui' }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Pelapor Info -->
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Informasi Pelapor</h2>

                    @if ($pengaduan->user)
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $pengaduan->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ ucfirst($pengaduan->user->role) }}</p>
                                </div>
                            </div>

                            @if ($pengaduan->user->email)
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-envelope mr-2"></i>
                                    {{ $pengaduan->user->email }}
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-500">Informasi pelapor tidak ditemukan.</p>
                    @endif
                </div>

                <!-- Action Panel -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Aksi</h2>

                    <div class="space-y-3">
                        @if ($pengaduan->status == 'Diajukan')
                            {{-- Semua pengaduan diperlakukan sama, tidak peduli barang baru atau terdaftar --}}
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                                <div class="flex items-center text-yellow-800 mb-2">
                                    <i class="fas fa-clock mr-2"></i>
                                    <span class="font-medium">Menunggu Persetujuan</span>
                                </div>
                                <p class="text-sm text-yellow-700 mb-4">
                                    Anda dapat menyetujui atau menolak pengaduan ini.
                                </p>
                            </div>

                            <div class="flex space-x-3">
                                <form action="{{ route('petugas.pengaduan.approve', $pengaduan) }}" method="POST"
                                    class="flex-1">
                                    @csrf
                                    <button type="submit"
                                        class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center justify-center"
                                        onclick="return confirm('Setujui pengaduan ini?')">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        ✅ Setujui
                                    </button>
                                </form>

                                <form action="{{ route('petugas.pengaduan.reject', $pengaduan) }}" method="POST"
                                    class="flex-1">
                                    @csrf
                                    <button type="submit"
                                        class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center justify-center"
                                        onclick="return confirm('Tolak pengaduan ini?')">
                                        <i class="fas fa-times-circle mr-2"></i>
                                        ❌ Tolak
                                    </button>
                                </form>
                            </div>
                        @elseif ($pengaduan->status == 'Disetujui')
                            {{-- Pengaduan sudah disetujui, siap diproses oleh petugas manapun --}}
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                                <div class="flex items-center text-green-800 mb-2">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <span class="font-medium">Siap Diproses</span>
                                </div>
                                <p class="text-sm text-green-700 mb-4">
                                    Pengaduan ini sudah disetujui dan siap ditangani. Klik tombol di bawah untuk memproses.
                                </p>
                            </div>

                            <form action="{{ route('petugas.pengaduan.proses', $pengaduan) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center justify-center"
                                    onclick="return confirm('Proses pengaduan ini?')">
                                    <i class="fas fa-cogs mr-2"></i>
                                    🔧 Proses Pengaduan
                                </button>
                            </form>
                            <p class="text-sm text-gray-600 mt-2">
                                <i class="fas fa-info-circle text-gray-400 mr-1"></i>
                                Semua petugas dapat memproses pengaduan ini.
                            </p>
                        @elseif($pengaduan->status == 'Diproses')
                            {{-- Pengaduan sedang diproses - semua petugas bisa menyelesaikannya --}}
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                                <div class="flex items-center text-blue-800 mb-2">
                                    <i class="fas fa-cog fa-spin mr-2"></i>
                                    <span class="font-medium">Sedang Diproses</span>
                                </div>
                                <p class="text-sm text-blue-700 mb-4">
                                    Pengaduan ini sedang dalam proses. Selesaikan proses perbaikan lalu klik tombol selesai.
                                </p>
                            </div>

                            <a href="{{ route('petugas.pengaduan.selesaikan', $pengaduan) }}"
                                class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center justify-center transition-colors duration-200">
                                <i class="fas fa-check-circle mr-2"></i>
                                Selesaikan Pengaduan
                            </a>
                            <p class="text-sm text-gray-600 mt-2">
                                <i class="fas fa-info-circle text-gray-400 mr-1"></i>
                                Klik tombol merah di atas jika pengaduan sudah selesai ditangani dan berikan catatan hasil
                                perbaikan.
                            </p>
                        @elseif($pengaduan->status == 'Menunggu Validasi Admin')
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                                <div class="flex items-center text-purple-800 mb-2">
                                    <i class="fas fa-hourglass-half mr-2"></i>
                                    <span class="font-medium">Menunggu Validasi Admin</span>
                                </div>
                                <p class="text-purple-700 text-sm">
                                    Pengaduan ini telah dikirim ke admin untuk validasi item baru.
                                    Setelah admin memvalidasi dan menambahkan item, Anda dapat melanjutkan proses.
                                </p>
                            </div>
                        @elseif($pengaduan->status == 'Selesai')
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <p class="text-green-800 text-sm">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            Pengaduan ini telah selesai ditangani.
                                        </p>
                                        @if ($pengaduan->petugas)
                                            <p class="text-green-600 text-sm mt-1">
                                                Petugas: {{ $pengaduan->petugas->name }}
                                            </p>
                                        @endif
                                    </div>

                                    {{-- Tombol Delete untuk Petugas --}}
                                    <button type="button"
                                        onclick="confirmDeletePengaduan({{ $pengaduan->id_pengaduan }})"
                                        class="ml-4 inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md">
                                        <i class="fas fa-trash-alt mr-2"></i>
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @elseif($pengaduan->status == 'Ditolak')
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <p class="text-red-800 text-sm">
                                            <i class="fas fa-times-circle mr-2"></i>
                                            Pengaduan ini telah ditolak.
                                        </p>
                                        @if ($pengaduan->petugas)
                                            <p class="text-red-600 text-sm mt-1">
                                                Petugas: {{ $pengaduan->petugas->name }}
                                            </p>
                                        @endif
                                        @if ($pengaduan->saran_petugas)
                                            <p class="text-red-700 text-sm mt-2">
                                                <strong>Alasan:</strong> {{ $pengaduan->saran_petugas }}
                                            </p>
                                        @endif
                                    </div>

                                    {{-- Tombol Delete untuk Petugas --}}
                                    <button type="button"
                                        onclick="confirmDeletePengaduan({{ $pengaduan->id_pengaduan }})"
                                        class="ml-4 inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md">
                                        <i class="fas fa-trash-alt mr-2"></i>
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endif

                        {{-- Hidden form untuk delete (untuk SEMUA status Selesai/Ditolak, hanya SATU form) --}}
                        @if (in_array($pengaduan->status, ['Selesai', 'Ditolak']))
                            <form id="delete-pengaduan-form-{{ $pengaduan->id_pengaduan }}"
                                action="{{ route('petugas.pengaduan.destroy', $pengaduan->id_pengaduan) }}"
                                method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="relative max-w-4xl max-h-full">
                <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-full object-contain">
                <button onclick="closeImageModal()"
                    class="absolute top-4 right-4 text-white hover:text-gray-300 text-3xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        function openImageModal(src) {
            const modal = document.getElementById('imageModal');
            document.getElementById('modalImage').src = src;
            modal.classList.remove('hidden');
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }

        // Close modal when clicking outside image
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImageModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeImageModal();
            }
        });

        // Konfirmasi delete pengaduan
        function confirmDeletePengaduan(id) {
            if (confirm('⚠️ PERINGATAN!\n\nAnda yakin ingin menghapus pengaduan ini?\n\n' +
                    '✓ Pengaduan akan dihapus dari sistem petugas\n' +
                    '✓ Pengguna masih dapat melihat riwayat pengaduan ini\n' +
                    '✓ Tindakan ini tidak dapat dibatalkan!\n\n' +
                    'Klik OK untuk melanjutkan penghapusan.')) {
                document.getElementById('delete-pengaduan-form-' + id).submit();
            }
        }
    </script>
@endsection
