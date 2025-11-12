@extends('layouts.admin')

@section('title', 'Kelola Lokasi & Sub Lokasi')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Kelola Lokasi & Sub Lokasi</h1>
                <p class="text-gray-600 mt-1">Manajemen lokasi dan sub lokasi sarana prasarana</p>
            </div>
            <button onclick="openLokasiModal()"
                class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Tambah Lokasi
            </button>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Lokasi Cards dengan Sub Lokasi -->
        <div class="space-y-6">
            @forelse($lokasi as $lok)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <!-- Lokasi Header -->
                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                                    <i class="fas fa-map-marker-alt text-white text-xl"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-white">{{ $lok->nama_lokasi }}</h2>
                                    <p class="text-blue-100 text-sm">
                                        {{ $lok->listLokasi->count() }} Sub Lokasi • 
                                        {{ $lok->items->count() }} Total Barang
                                    </p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="editLokasi({{ $lok->id_lokasi }}, '{{ $lok->nama_lokasi }}')"
                                    class="px-3 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-lg transition">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.sarpras.lokasi.destroy', $lok) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin hapus lokasi ini? Semua sub lokasi dan barang akan terhapus!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-2 bg-red-500 bg-opacity-80 hover:bg-opacity-100 text-white rounded-lg transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Sub Lokasi Section -->
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Sub Lokasi</h3>
                            <button onclick="openSubLokasiModal({{ $lok->id_lokasi }}, '{{ $lok->nama_lokasi }}')"
                                class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg transition">
                                <i class="fas fa-plus mr-1"></i>
                                Tambah Sub Lokasi
                            </button>
                        </div>

                        <!-- Sub Lokasi Table -->
                        @if ($lok->listLokasi->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No
                                            </th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                Nama Sub Lokasi</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                Jumlah Barang</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach ($lok->listLokasi as $index => $subLok)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 text-sm text-gray-900">{{ $index + 1 }}</td>
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-building text-gray-400 mr-2"></i>
                                                        <span class="text-sm font-medium text-gray-900">
                                                            {{ $subLok->nama_lokasi }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <span
                                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                        {{ $subLok->items->count() }} barang
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <div class="flex space-x-2">
                                                        <button
                                                            onclick="editSubLokasi({{ $subLok->id_list }}, '{{ $subLok->nama_lokasi }}', {{ $lok->id_lokasi }})"
                                                            class="text-blue-600 hover:text-blue-900">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <form
                                                            action="{{ route('admin.sarpras.sub-lokasi.destroy', $subLok) }}"
                                                            method="POST" class="inline"
                                                            onsubmit="return confirm('Yakin hapus sub lokasi ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-600 hover:text-red-900">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-8 bg-gray-50 rounded-lg">
                                <i class="fas fa-inbox text-gray-300 text-4xl mb-2"></i>
                                <p class="text-gray-500">Belum ada sub lokasi</p>
                                <button onclick="openSubLokasiModal({{ $lok->id_lokasi }}, '{{ $lok->nama_lokasi }}')"
                                    class="mt-2 text-green-600 hover:text-green-800 text-sm font-medium">
                                    <i class="fas fa-plus mr-1"></i>
                                    Tambah Sub Lokasi Pertama
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                    <i class="fas fa-map-marked-alt text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Lokasi</h3>
                    <p class="text-gray-500 mb-4">Mulai dengan menambahkan lokasi pertama Anda</p>
                    <button onclick="openLokasiModal()"
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Lokasi Pertama
                    </button>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Tambah/Edit Lokasi -->
    <div id="lokasiModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
            <h3 id="lokasiModalTitle" class="text-xl font-bold text-gray-900 mb-4">Tambah Lokasi</h3>
            <form id="lokasiForm" method="POST">
                @csrf
                <input type="hidden" id="lokasiMethod" name="_method" value="POST">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lokasi <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_lokasi" id="lokasiNama" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Contoh: Gedung A, Lantai 2, dll">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeLokasiModal()"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah/Edit Sub Lokasi -->
    <div id="subLokasiModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
            <h3 id="subLokasiModalTitle" class="text-xl font-bold text-gray-900 mb-4">Tambah Sub Lokasi</h3>
            <form id="subLokasiForm" method="POST">
                @csrf
                <input type="hidden" id="subLokasiMethod" name="_method" value="POST">
                <input type="hidden" name="id_lokasi" id="subLokasiIdLokasi">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Utama</label>
                    <input type="text" id="subLokasiLokasiName" readonly
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Sub Lokasi <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama_lokasi" id="subLokasiNama" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        placeholder="Contoh: Ruang 201, Lab Komputer, dll">
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeSubLokasiModal()"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            // Lokasi Modal Functions
            function openLokasiModal() {
                document.getElementById('lokasiModalTitle').textContent = 'Tambah Lokasi';
                document.getElementById('lokasiForm').action = '{{ route('admin.sarpras.lokasi.store') }}';
                document.getElementById('lokasiMethod').value = 'POST';
                document.getElementById('lokasiNama').value = '';
                document.getElementById('lokasiModal').classList.remove('hidden');
                document.getElementById('lokasiModal').classList.add('flex');
            }

            function editLokasi(id, nama) {
                document.getElementById('lokasiModalTitle').textContent = 'Edit Lokasi';
                document.getElementById('lokasiForm').action = `/admin/sarpras/lokasi/${id}`;
                document.getElementById('lokasiMethod').value = 'PATCH';
                document.getElementById('lokasiNama').value = nama;
                document.getElementById('lokasiModal').classList.remove('hidden');
                document.getElementById('lokasiModal').classList.add('flex');
            }

            function closeLokasiModal() {
                document.getElementById('lokasiModal').classList.add('hidden');
                document.getElementById('lokasiModal').classList.remove('flex');
            }

            // Sub Lokasi Modal Functions
            function openSubLokasiModal(idLokasi, namaLokasi) {
                document.getElementById('subLokasiModalTitle').textContent = 'Tambah Sub Lokasi';
                document.getElementById('subLokasiForm').action = '{{ route('admin.sarpras.sub-lokasi.store') }}';
                document.getElementById('subLokasiMethod').value = 'POST';
                document.getElementById('subLokasiIdLokasi').value = idLokasi;
                document.getElementById('subLokasiLokasiName').value = namaLokasi;
                document.getElementById('subLokasiNama').value = '';
                document.getElementById('subLokasiModal').classList.remove('hidden');
                document.getElementById('subLokasiModal').classList.add('flex');
            }

            function editSubLokasi(id, nama, idLokasi) {
                document.getElementById('subLokasiModalTitle').textContent = 'Edit Sub Lokasi';
                document.getElementById('subLokasiForm').action = `/admin/sarpras/sub-lokasi/${id}`;
                document.getElementById('subLokasiMethod').value = 'PATCH';
                document.getElementById('subLokasiIdLokasi').value = idLokasi;
                document.getElementById('subLokasiNama').value = nama;
                document.getElementById('subLokasiModal').classList.remove('hidden');
                document.getElementById('subLokasiModal').classList.add('flex');
            }

            function closeSubLokasiModal() {
                document.getElementById('subLokasiModal').classList.add('hidden');
                document.getElementById('subLokasiModal').classList.remove('flex');
            }

            // Close modal when clicking outside
            document.getElementById('lokasiModal').addEventListener('click', function(e) {
                if (e.target === this) closeLokasiModal();
            });

            document.getElementById('subLokasiModal').addEventListener('click', function(e) {
                if (e.target === this) closeSubLokasiModal();
            });
        </script>
    @endpush
@endsection
