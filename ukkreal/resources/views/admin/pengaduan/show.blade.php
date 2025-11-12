@extends('layouts.admin')

@section('title', 'Detail Pengaduan')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('admin.pengaduan.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar Pengaduan
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-bold text-gray-800">Detail Pengaduan #{{ $pengaduan->id_pengaduan }}</h2>
                        <span
                            class="px-3 py-1 text-sm font-semibold rounded-full
                        {{ $pengaduan->status === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $pengaduan->status === 'proses' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $pengaduan->status === 'selesai' ? 'bg-green-100 text-green-800' : '' }}">
                            {{ ucfirst($pengaduan->status) }}
                        </span>
                    </div>
                </div>

                <div class="p-6 md:p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Left Column: Photo -->
                        <div class="lg:col-span-1">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Kerusakan</h3>
                            @if ($pengaduan->foto)
                                <a href="{{ Storage::url($pengaduan->foto) }}" target="_blank" title="Lihat gambar penuh">
                                    <img src="{{ Storage::url($pengaduan->foto) }}" alt="Foto Pengaduan"
                                        class="w-full h-auto rounded-lg shadow-md object-cover hover:shadow-lg transition-shadow duration-300">
                                </a>
                            @else
                                <div class="w-full h-48 flex items-center justify-center bg-gray-100 rounded-lg">
                                    <p class="text-gray-500">Tidak ada foto</p>
                                </div>
                            @endif
                        </div>

                        <!-- Right Column: Details -->
                        <div class="lg:col-span-2">
                            <!-- Complaint Details -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengaduan</h3>
                                <div class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                                    <div class="font-medium text-gray-500">Nama Pengaduan:</div>
                                    <div class="text-gray-900">{{ $pengaduan->nama_pengaduan }}</div>

                                    <div class="font-medium text-gray-500">Lokasi:</div>
                                    <div class="text-gray-900">{{ $pengaduan->lokasi }}</div>

                                    <div class="font-medium text-gray-500">Item Terdampak:</div>
                                    <div class="text-gray-900">{{ $pengaduan->item->nama ?? 'N/A' }}</div>
                                </div>
                            </div>

                            <!-- Additional Info -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Tambahan</h3>
                                <div class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                                    <div class="font-medium text-gray-500">Nama Pelapor:</div>
                                    <div class="text-gray-900">{{ $pengaduan->user->name }} (ID:
                                        {{ $pengaduan->user->id }})</div>

                                    <div class="font-medium text-gray-500">Tanggal Lapor:</div>
                                    <div class="text-gray-900">
                                        {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->isoFormat('D MMMM YYYY, HH:mm') }}
                                    </div>

                                    <div class="font-medium text-gray-500">Ditangani Oleh:</div>
                                    <div class="text-gray-900">
                                        {{ $pengaduan->petugas->name ?? 'Belum ditugaskan' }}
                                        @if ($pengaduan->id_petugas)
                                            (ID: {{ $pengaduan->id_petugas }})
                                        @endif
                                    </div>

                                    @if ($pengaduan->tanggal_penanganan)
                                        <div class="font-medium text-gray-500">Tanggal Penanganan:</div>
                                        <div class="text-gray-900">
                                            {{ \Carbon\Carbon::parse($pengaduan->tanggal_penanganan)->isoFormat('D MMMM YYYY, HH:mm') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi Lengkap</h3>
                                <p class="text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-lg">
                                    {{ $pengaduan->deskripsi }}</p>
                            </div>

                            <!-- Response -->
                            @if ($pengaduan->tanggapan)
                                <div class="mb-6">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Tanggapan Petugas</h3>
                                    <p
                                        class="text-gray-700 leading-relaxed bg-blue-50 p-4 rounded-lg border border-blue-200">
                                        {{ $pengaduan->tanggapan }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                @if (auth()->user()->role === 'admin')
                    @if ($pengaduan->status !== 'Selesai')
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                            <!-- Check if this is a new item (id_item is null) and status is validatable -->
                            @if ($pengaduan->id_item === null && in_array($pengaduan->status, ['Diajukan', 'Menunggu Validasi Admin', 'Disetujui']))
                                <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <p class="text-sm text-yellow-800 mb-3">
                                        <strong>Barang Baru:</strong> Pengaduan ini mengajukan barang baru yang belum
                                        terdaftar.
                                        Silakan validasi terlebih dahulu sebelum memproses pengaduan.
                                    </p>
                                    <div class="flex gap-3">
                                        <form action="{{ route('admin.pengaduan.approve-item', $pengaduan) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition-colors"
                                                onclick="return confirm('Setujui barang baru ini dan tambahkan ke sistem?')">
                                                <i class="fas fa-check mr-2"></i>Setujui Barang
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.pengaduan.reject-item', $pengaduan) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition-colors"
                                                onclick="return confirm('Tolak barang baru ini? Pengaduan akan ditolak secara otomatis.')">
                                                <i class="fas fa-times mr-2"></i>Tolak Barang
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif

                            <!-- Quick Action Buttons -->
                            @if (!in_array($pengaduan->status, ['Selesai', 'Ditolak']))
                                <div
                                    class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-4 mb-4">
                                    <h4 class="text-lg font-semibold text-gray-800 mb-3">
                                        <i class="fas fa-bolt mr-2 text-yellow-500"></i>Quick Actions
                                    </h4>
                                    <div class="flex flex-wrap gap-3">
                                        <!-- Tombol Proses -->
                                        @if (in_array($pengaduan->status, ['Diajukan', 'Disetujui']))
                                            <form action="{{ route('admin.pengaduan.proses', $pengaduan->id_pengaduan) }}"
                                                method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-sm"
                                                    onclick="return confirm('Ubah status pengaduan menjadi Diproses?')">
                                                    <i class="fas fa-play mr-2"></i>
                                                    Proses Sekarang
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Tombol Selesaikan -->
                                        @if (in_array($pengaduan->status, ['Diajukan', 'Disetujui', 'Diproses']))
                                            <button type="button" onclick="showSelesaikanModal()"
                                                class="inline-flex items-center px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors shadow-sm">
                                                <i class="fas fa-check-circle mr-2"></i>
                                                Selesaikan
                                            </button>
                                        @endif

                                        <!-- Tombol Tolak -->
                                        @if (in_array($pengaduan->status, ['Diajukan', 'Disetujui', 'Diproses']))
                                            <button type="button" onclick="showRejectModal()"
                                                class="inline-flex items-center px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors shadow-sm">
                                                <i class="fas fa-times-circle mr-2"></i>
                                                Tolak
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="px-6 py-4 bg-green-50 border-t border-green-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <p class="text-sm text-green-800">
                                        <strong>Pengaduan ini telah
                                            {{ $pengaduan->status === 'Selesai' ? 'selesai' : 'ditolak' }}.</strong>
                                        @if (auth()->user()->role === 'admin')
                                            Anda dapat menghapus pengaduan ini jika diperlukan.
                                        @else
                                            Status tidak dapat diubah lagi.
                                        @endif
                                    </p>
                                </div>

                                @if (auth()->user()->role === 'admin')
                                    <!-- Tombol Delete untuk Admin -->
                                    <button type="button"
                                        onclick="confirmDeletePengaduan({{ $pengaduan->id_pengaduan }})"
                                        class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                                        <i class="fas fa-trash mr-2"></i>
                                        Hapus Pengaduan
                                    </button>

                                    <!-- Form Delete Hidden -->
                                    <form id="delete-pengaduan-form-{{ $pengaduan->id_pengaduan }}"
                                        action="{{ route('admin.pengaduan.destroy', $pengaduan) }}" method="POST"
                                        class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endif
                @elseif (auth()->user()->role === 'petugas')
                    @if ($pengaduan->status !== 'selesai')
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                            <a href="{{ route('admin.pengaduan.edit', $pengaduan) }}"
                                class="inline-flex items-center px-6 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-transform transform hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                                Update Status Pengaduan
                            </a>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="fixed bottom-4 right-4 z-50">
            <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="fixed bottom-4 right-4 z-50">
            <div class="bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        </div>
    @endif

    <script>
        // Auto-hide notifications after 5 seconds
        setTimeout(() => {
            const notifications = document.querySelectorAll('.fixed.bottom-4');
            notifications.forEach(notif => {
                notif.style.transition = 'opacity 0.5s';
                notif.style.opacity = '0';
                setTimeout(() => notif.remove(), 500);
            });
        }, 5000);

        // Show Selesaikan Modal
        function showSelesaikanModal() {
            const tanggapan = prompt('✅ Masukkan tanggapan untuk menyelesaikan pengaduan:\n\n(Minimal 10 karakter)', '');
            if (tanggapan !== null) {
                if (tanggapan.length < 10) {
                    alert('⚠️ Tanggapan minimal 10 karakter!');
                    return;
                }
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('admin.pengaduan.selesaikan', $pengaduan->id_pengaduan) }}';

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';

                const tanggapanInput = document.createElement('input');
                tanggapanInput.type = 'hidden';
                tanggapanInput.name = 'tanggapan';
                tanggapanInput.value = tanggapan;

                form.appendChild(csrfInput);
                form.appendChild(tanggapanInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Show Reject Modal
        function showRejectModal() {
            const alasan = prompt('❌ Masukkan alasan penolakan:\n\n(Minimal 10 karakter)', '');
            if (alasan !== null) {
                if (alasan.length < 10) {
                    alert('⚠️ Alasan penolakan minimal 10 karakter!');
                    return;
                }
                if (confirm('⚠️ Yakin tolak pengaduan ini?\n\nAlasan: ' + alasan)) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route('admin.pengaduan.reject', $pengaduan->id_pengaduan) }}';

                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = '{{ csrf_token() }}';

                    const alasanInput = document.createElement('input');
                    alasanInput.type = 'hidden';
                    alasanInput.name = 'alasan_penolakan';
                    alasanInput.value = alasan;

                    form.appendChild(csrfInput);
                    form.appendChild(alasanInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        }

        // Confirm Delete Pengaduan
        function confirmDeletePengaduan(id) {
            if (confirm(
                    '⚠️ Apakah Anda yakin ingin menghapus pengaduan ini?\n\n⚡ Data yang dihapus tidak dapat dikembalikan!\n\n✅ Pastikan pengaduan ini sudah tidak diperlukan lagi.'
                )) {
                document.getElementById('delete-pengaduan-form-' + id).submit();
            }
        }
    </script>
@endsection
