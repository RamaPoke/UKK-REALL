@extends('layouts.admin')

@section('title', 'Tambah Barang')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center mb-2">
                <a href="{{ route('admin.items.index') }}" class="text-gray-600 hover:text-gray-900 transition-colors mr-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Tambah Barang</h1>
            </div>
            <p class="text-gray-600">Tambahkan barang sarana dan prasarana baru</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-lg p-6 max-w-3xl">
            <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Nama Barang -->
                <div class="mb-6">
                    <label for="nama_item" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Barang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_item" id="nama_item" value="{{ old('nama_item') }}"
                        class="w-full px-4 py-2 border {{ $errors->has('nama_item') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Contoh: Kursi Kantor Ergonomis" required>
                    @error('nama_item')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lokasi -->
                <div class="mb-6">
                    <label for="lokasi_select" class="block text-sm font-medium text-gray-700 mb-2">
                        Lokasi <span class="text-red-500">*</span>
                    </label>
                    <select name="lokasi_select" id="lokasi_select"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required>
                        <option value="">Pilih Lokasi</option>
                        @foreach ($lokasi as $lok)
                            <option value="{{ $lok->id_lokasi }}">{{ $lok->nama_lokasi }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Sub Lokasi -->
                <div class="mb-6">
                    <label for="id_list" class="block text-sm font-medium text-gray-700 mb-2">
                        Sub Lokasi <span class="text-red-500">*</span>
                    </label>
                    <select name="id_list" id="id_list"
                        class="w-full px-4 py-2 border {{ $errors->has('id_list') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        required disabled>
                        <option value="">Pilih Sub Lokasi</option>
                    </select>
                    @error('id_list')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Pilih lokasi terlebih dahulu</p>
                </div>

                <!-- Lokasi Ruangan Spesifik -->
                <div class="mb-6">
                    <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-2">
                        Lokasi Ruangan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}"
                        class="w-full px-4 py-2 border {{ $errors->has('lokasi') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Contoh: Ruang Kelas - Ruang 10A, Lab Komputer - Lab 1" required>
                    @error('lokasi')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Nama spesifik ruangan/lokasi barang</p>
                </div>

                <!-- Deskripsi -->
                <div class="mb-6">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                        class="w-full px-4 py-2 border {{ $errors->has('deskripsi') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Masukkan deskripsi atau catatan tambahan tentang barang...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Foto -->
                <div class="mb-6">
                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">
                        Foto Barang
                    </label>
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <img id="preview" src="#" alt="Preview"
                                class="w-32 h-32 object-cover rounded-lg border-2 border-gray-300 hidden">
                            <div id="placeholder"
                                class="w-32 h-32 bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 text-3xl"></i>
                            </div>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/jpg"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @error('foto')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Format: JPG, JPEG, PNG. Maksimal 2MB</p>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <a href="{{ route('admin.items.index') }}"
                        class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            console.log('Script loaded!');

            // Dynamic Sub Lokasi Loading
            document.addEventListener('DOMContentLoaded', function() {
                console.log('DOM loaded!');

                const lokasiSelect = document.getElementById('lokasi_select');
                console.log('Lokasi select element:', lokasiSelect);

                if (!lokasiSelect) {
                    console.error('Lokasi select element not found!');
                    return;
                }

                lokasiSelect.addEventListener('change', function() {
                    const lokasiId = this.value;
                    const subLokasiSelect = document.getElementById('id_list');

                    // Reset sub lokasi
                    subLokasiSelect.innerHTML = '<option value="">Memuat...</option>';
                    subLokasiSelect.disabled = true;

                    if (lokasiId) {
                        // Pastikan URL benar dengan menggunakan route dari Laravel
                        const url = `/admin/get-sub-lokasi/${lokasiId}`;

                        fetch(url)
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return response.json();
                            })
                            .then(data => {
                                console.log('Sub Lokasi data:', data);
                                subLokasiSelect.innerHTML = '<option value="">Pilih Sub Lokasi</option>';

                                if (data.length === 0) {
                                    subLokasiSelect.innerHTML =
                                        '<option value="">Tidak ada sub lokasi</option>';
                                } else {
                                    data.forEach(subLokasi => {
                                        const option = document.createElement('option');
                                        option.value = subLokasi.id_list;
                                        option.textContent = subLokasi.nama_lokasi;
                                        subLokasiSelect.appendChild(option);
                                    });
                                }
                                subLokasiSelect.disabled = false;
                            })
                            .catch(error => {
                                console.error('Error loading sub lokasi:', error);
                                subLokasiSelect.innerHTML = '<option value="">Error memuat data</option>';
                                alert('Gagal memuat sub lokasi. Silakan coba lagi.');
                            });
                    } else {
                        subLokasiSelect.innerHTML = '<option value="">Pilih Sub Lokasi</option>';
                    }
                });
            }); // End DOMContentLoaded

            // Image Preview
            document.getElementById('foto').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const preview = document.getElementById('preview');
                        const placeholder = document.getElementById('placeholder');
                        preview.src = event.target.result;
                        preview.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            });
        </script>
    @endpush
@endsection
