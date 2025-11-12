@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('styles')
    <style>
        .detail-card {
            @apply bg-white rounded-2xl shadow-lg border border-gray-100 transition-all duration-300;
        }

        .status-badge {
            @apply inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold border transition-all duration-200;
        }

        .info-item {
            @apply flex items-center space-x-3 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors;
        }

        @keyframes pulse-soft {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        .pulse-soft {
            animation: pulse-soft 2s infinite;
        }
    </style>
@endsection

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 -m-6 p-6">
        <div class="max-w-6xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-gray-600 mb-6">
                <a href="{{ route('pengguna.dashboard') }}" class="hover:text-indigo-600 transition-colors">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <a href="{{ route('pengguna.pengaduan.index') }}" class="hover:text-indigo-600 transition-colors">
                    Pengaduan Saya
                </a>
                <i class="fas fa-chevron-right text-gray-400"></i>
                <span class="text-gray-900 font-medium">Detail Pengaduan</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Header Card -->
                    <div class="detail-card p-6 sm:p-8">
                        <div
                            class="flex flex-col sm:flex-row sm:items-start sm:justify-between mb-6 space-y-4 sm:space-y-0">
                            <div class="flex-1">
                                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3 leading-tight">
                                    {{ $pengaduan->nama_pengaduan }}
                                </h1>
                                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar-alt text-indigo-500"></i>
                                        <span>{{ $pengaduan->created_at->format('d F Y, H:i') }} WIB</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-map-marker-alt text-red-500"></i>
                                        <span>{{ $pengaduan->lokasi }}</span>
                                    </div>
                                    @if ($pengaduan->id_item === null)
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-star text-amber-500"></i>
                                            <span class="text-amber-600 font-medium">Barang Baru</span>
                                        </div>
                                    @else
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-check text-green-500"></i>
                                            <span class="text-green-600 font-medium">Barang Terdaftar</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex-shrink-0">
                                @php
                                    $statusClasses = match ($pengaduan->status) {
                                        'Selesai' => 'bg-green-100 text-green-800 border-green-200',
                                        'Diproses' => 'bg-blue-100 text-blue-800 border-blue-200',
                                        'Disetujui' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                        'Diajukan' => 'bg-gray-100 text-gray-800 border-gray-200',
                                        'Menunggu Validasi Admin' => 'bg-orange-100 text-orange-800 border-orange-200',
                                        'Ditolak' => 'bg-red-100 text-red-800 border-red-200',
                                        default => 'bg-gray-100 text-gray-800 border-gray-200',
                                    };
                                @endphp
                                <span class="status-badge {{ $statusClasses }}">

                                    @if ($pengaduan->status == 'Selesai')
                                        <i class="fas fa-check-circle mr-2"></i>
                                    @elseif($pengaduan->status == 'Diproses')
                                        <i class="fas fa-cog fa-spin mr-2 pulse-soft"></i>
                                    @elseif($pengaduan->status == 'Diajukan')
                                        <i class="fas fa-clock mr-2"></i>
                                    @elseif($pengaduan->status == 'Menunggu Validasi Admin')
                                        <i class="fas fa-hourglass-half mr-2"></i>
                                    @elseif($pengaduan->status == 'Ditolak')
                                        <i class="fas fa-times-circle mr-2"></i>
                                    @else
                                        <i class="fas fa-info-circle mr-2"></i>
                                    @endif

                                    @if ($pengaduan->status == 'Diajukan')
                                        @if ($pengaduan->id_item === null)
                                            Menunggu Validasi Petugas
                                        @else
                                            Menunggu Tindak Lanjut Petugas
                                        @endif
                                    @elseif($pengaduan->status == 'Menunggu Validasi Admin')
                                        Menunggu Validasi Admin
                                    @elseif($pengaduan->status == 'Disetujui')
                                        @if ($pengaduan->id_item === null)
                                            Menunggu Validasi Admin
                                        @else
                                            Menunggu Tindak Lanjut Petugas
                                        @endif
                                    @elseif($pengaduan->status == 'Diproses')
                                        Sedang Diproses
                                    @elseif($pengaduan->status == 'Selesai')
                                        Selesai
                                    @elseif($pengaduan->status == 'Ditolak')
                                        Ditolak
                                    @else
                                        {{ $pengaduan->status }}
                                    @endif
                                </span>

                                {{-- Badge "Dihapus" jika pengaduan sudah di-soft delete --}}
                                @if ($pengaduan->trashed())
                                    <span
                                        class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-slate-700 text-white border-2 border-slate-600 ml-2">
                                        <i class="fas fa-trash-alt mr-2"></i>
                                        Dihapus oleh Admin
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="prose prose-gray max-w-none">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-file-alt text-indigo-500 mr-2"></i>
                                Deskripsi Pengaduan
                            </h3>
                            <div class="bg-gray-50 rounded-xl p-4 text-gray-700 leading-relaxed">
                                {{ $pengaduan->deskripsi }}
                            </div>
                        </div>
                    </div>

                    <!-- Status Information Card -->
                    <div class="detail-card p-6 sm:p-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-info-circle text-indigo-500 mr-2"></i>
                            Status & Informasi
                        </h3>

                        <div class="space-y-4">
                            @if ($pengaduan->status == 'Diajukan')
                                @if ($pengaduan->id_item === null)
                                    <div
                                        class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-4">
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-clock text-blue-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-blue-800 mb-2">Siap Diproses Petugas</h4>
                                                <p class="text-blue-700 text-sm leading-relaxed mb-2">
                                                    <strong>✅ Pengaduan Anda telah diterima!</strong> Petugas dapat langsung
                                                    memproses pengaduan ini.
                                                </p>
                                                <p class="text-blue-600 text-xs leading-relaxed">
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    Item baru yang Anda laporkan sudah tercatat dan akan divalidasi admin
                                                    secara terpisah.
                                                    Petugas tidak perlu menunggu validasi admin untuk menangani pengaduan
                                                    Anda.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div
                                        class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-4">
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-clock text-blue-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-blue-800 mb-2">Menunggu Tindak Lanjut Petugas
                                                </h4>
                                                <p class="text-blue-700 text-sm leading-relaxed">
                                                    Pengaduan Anda sedang menunggu tindak lanjut dari petugas. Kami akan
                                                    segera menangani pengaduan ini.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @elseif($pengaduan->status == 'Menunggu Validasi Admin')
                                <div
                                    class="bg-gradient-to-r from-orange-50 to-red-50 border border-orange-200 rounded-xl p-4">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-hourglass-half text-orange-600 text-xl"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-orange-800 mb-2">Menunggu Validasi Admin</h4>
                                            <p class="text-orange-700 text-sm leading-relaxed">
                                                Pengaduan barang baru Anda sedang menunggu validasi dari admin untuk
                                                mendaftarkan item ke sistem.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @elseif($pengaduan->status == 'Disetujui')
                                @if ($pengaduan->id_item === null)
                                    <div
                                        class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-4">
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-check-circle text-blue-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-blue-800 mb-2">Pengaduan Disetujui - Sedang
                                                    Diproses Petugas</h4>
                                                <p class="text-blue-700 text-sm leading-relaxed mb-2">
                                                    <strong>✅ Pengaduan Anda sudah disetujui!</strong> Petugas sedang
                                                    menangani pengaduan ini.
                                                </p>
                                                <p class="text-blue-600 text-xs leading-relaxed">
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    <strong>Catatan:</strong> Item baru yang Anda laporkan akan divalidasi
                                                    oleh admin secara terpisah untuk didaftarkan ke sistem.
                                                    Proses pengaduan tidak terpengaruh oleh validasi item.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div
                                        class="bg-gradient-to-r from-yellow-50 to-amber-50 border border-yellow-200 rounded-xl p-4">
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-check-circle text-yellow-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-yellow-800 mb-2">Pengaduan Disetujui</h4>
                                                <p class="text-yellow-700 text-sm leading-relaxed">
                                                    Pengaduan Anda telah disetujui! Petugas akan segera memulai proses
                                                    penanganan.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @elseif($pengaduan->status == 'Diproses')
                                <div
                                    class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-4">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-cog fa-spin text-blue-600 text-xl pulse-soft"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-blue-800 mb-2">Sedang Diproses</h4>
                                            <p class="text-blue-700 text-sm leading-relaxed">
                                                Pengaduan Anda sedang ditangani oleh petugas.
                                                @if ($pengaduan->petugas)
                                                    <br><strong>Petugas yang menangani:</strong>
                                                    {{ $pengaduan->petugas->name }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @elseif($pengaduan->status == 'Selesai')
                                <div
                                    class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-check-double text-green-600 text-xl"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-green-800 mb-2">Pengaduan Selesai</h4>
                                            <p class="text-green-700 text-sm leading-relaxed">
                                                Pengaduan Anda telah selesai ditangani.
                                                @if ($pengaduan->petugas)
                                                    <br><strong>Ditangani oleh:</strong> {{ $pengaduan->petugas->name }}
                                                @endif
                                                @if ($pengaduan->tgl_selesai)
                                                    <br><strong>Tanggal Selesai:</strong>
                                                    {{ \Carbon\Carbon::parse($pengaduan->tgl_selesai)->format('d M Y, H:i') }}
                                                @endif
                                            </p>
                                            @if ($pengaduan->saran_petugas)
                                                <div class="mt-3 p-3 bg-white rounded-lg border border-green-200">
                                                    <h5 class="font-medium text-green-800 mb-1">Catatan Petugas:</h5>
                                                    <p class="text-green-700 text-sm">{{ $pengaduan->saran_petugas }}</p>
                                                </div>
                                            @else
                                                <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                                                    <p class="text-gray-500 text-sm italic">
                                                        <i class="fas fa-info-circle mr-1"></i>
                                                        Petugas belum memberikan catatan untuk pengaduan ini.
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @elseif($pengaduan->status == 'Ditolak')
                                <div class="bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 rounded-xl p-4">
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-times-circle text-red-600 text-xl"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-red-800 mb-2">Pengaduan Ditolak</h4>
                                            <p class="text-red-700 text-sm leading-relaxed">
                                                Maaf, pengaduan Anda tidak dapat diproses.
                                                @if ($pengaduan->petugas)
                                                    <br><strong>Ditinjau oleh:</strong> {{ $pengaduan->petugas->name }}
                                                @endif
                                            </p>
                                            @if ($pengaduan->saran_petugas)
                                                <div class="mt-3 p-3 bg-white rounded-lg border border-red-200">
                                                    <h5 class="font-medium text-red-800 mb-1">Alasan Penolakan:</h5>
                                                    <p class="text-red-700 text-sm">{{ $pengaduan->saran_petugas }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Photo Section -->
                    @if ($pengaduan->foto)
                        <div class="detail-card p-6 sm:p-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-camera text-indigo-500 mr-2"></i>
                                Foto Lampiran
                            </h3>
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto Pengaduan"
                                    class="w-full max-w-lg rounded-xl shadow-lg group-hover:shadow-xl transition-shadow duration-300 cursor-pointer"
                                    onclick="openImageModal(this.src)">
                                <div
                                    class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 rounded-xl transition-all duration-300 flex items-center justify-center">
                                    <i
                                        class="fas fa-search-plus text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></i>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Quick Info Card -->
                    <div class="detail-card p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-info text-indigo-500 mr-2"></i>
                            Informasi Pengaduan
                        </h3>

                        <div class="space-y-3">
                            <div class="info-item">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-hashtag text-indigo-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">ID Pengaduan</p>
                                    <p class="font-semibold text-gray-900">#{{ $pengaduan->id_pengaduan }}</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-user text-green-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Pelapor</p>
                                    <p class="font-semibold text-gray-900">{{ $pengaduan->user->name }}</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-calendar text-blue-500"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Tanggal Dibuat</p>
                                    <p class="font-semibold text-gray-900">{{ $pengaduan->created_at->format('d M Y') }}
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $pengaduan->created_at->format('H:i') }} WIB</p>
                                </div>
                            </div>

                            @if ($pengaduan->status == 'Diproses' && $pengaduan->tgl_diproses)
                                <div class="info-item">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-play text-blue-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Mulai Diproses</p>
                                        <p class="font-semibold text-gray-900">
                                            {{ \Carbon\Carbon::parse($pengaduan->tgl_diproses)->format('d M Y') }}</p>
                                        <p class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($pengaduan->tgl_diproses)->format('H:i') }} WIB</p>
                                    </div>
                                </div>
                            @endif

                            @if ($pengaduan->status == 'Selesai' && $pengaduan->tgl_selesai)
                                <div class="info-item">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check text-green-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Tanggal Selesai</p>
                                        <p class="font-semibold text-gray-900">
                                            {{ \Carbon\Carbon::parse($pengaduan->tgl_selesai)->format('d M Y') }}</p>
                                        <p class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($pengaduan->tgl_selesai)->format('H:i') }} WIB</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="detail-card p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-cog text-indigo-500 mr-2"></i>
                            Aksi
                        </h3>

                        <div class="space-y-3">
                            <a href="{{ route('pengguna.pengaduan.index') }}"
                                class="w-full inline-flex items-center justify-center px-4 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition-colors duration-200">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali ke Daftar
                            </a>
                        </div>
                    </div>

                    <!-- Help Card -->
                    <div class="detail-card p-6 bg-gradient-to-br from-blue-50 to-indigo-50">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <i class="fas fa-question-circle text-indigo-500 mr-2"></i>
                            Butuh Bantuan?
                        </h3>
                        <p class="text-sm text-gray-700 mb-4">
                            Jika Anda memiliki pertanyaan tentang status pengaduan ini, jangan ragu untuk menghubungi kami.
                        </p>
                        <div class="space-y-2">
                            <a href="mailto:{{ env('SUPPORT_EMAIL', 'support@sekolah.sch.id') }}?subject=Pertanyaan%20Pengaduan%20{{ urlencode($pengaduan->nama_pengaduan) }}&body=Halo%20Support%20Team,%0D%0A%0D%0ASaya%20memiliki%20pertanyaan%20tentang%20pengaduan%20saya:%0D%0A%0D%0ANama%20Pengaduan:%20{{ urlencode($pengaduan->nama_pengaduan) }}%0D%0AStatus:%20{{ $pengaduan->status }}%0D%0ATanggal%20Pengaduan:%20{{ $pengaduan->tgl_pengaduan->format('d M Y') }}%0D%0A%0D%0APertanyaan:%20"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 font-medium rounded-lg border border-gray-200 transition-colors duration-200">
                                <i class="fas fa-envelope mr-2 text-blue-500"></i>
                                Hubungi Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden items-center justify-center p-4">
        <div class="relative max-w-4xl max-h-full">
            <img id="modalImage" src="" alt="Foto Pengaduan"
                class="max-w-full max-h-full object-contain rounded-lg">
            <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white hover:text-gray-300 text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <script>
        function openImageModal(src) {
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').classList.remove('hidden');
            document.getElementById('imageModal').classList.add('flex');
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
            document.getElementById('imageModal').classList.remove('flex');
        }

        // Close modal when clicking outside the image
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImageModal();
            }
        });
    </script>
@endsection
