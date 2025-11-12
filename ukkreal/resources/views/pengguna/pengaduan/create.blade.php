@extends('layouts.app')

@section('title', 'Buat Pengaduan Baru')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 py-4 sm:py-8 px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Header Section -->
            <div class="text-center mb-6 sm:mb-8 animate-fadeIn">
                <div
                    class="inline-flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full mb-3 sm:mb-4 shadow-lg">
                    <i class="fas fa-file-alt text-white text-xl sm:text-2xl"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">Formulir Pengaduan</h1>
                <p class="text-sm sm:text-base text-gray-600 max-w-2xl mx-auto px-4">Silakan isi detail pengaduan Anda di
                    bawah ini dengan lengkap dan
                    jelas</p>
            </div>

            <!-- Alert Messages -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 rounded-lg p-4 shadow-md animate-slideDown">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                        </div>
                        <div class="ml-3 flex-1">
                            <h4 class="text-sm font-semibold text-red-800 mb-2">Terdapat kesalahan dalam form:</h4>
                            <ul class="text-sm text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="flex items-start">
                                        <i class="fas fa-circle text-red-400 text-xs mt-1.5 mr-2"></i>
                                        <span>{{ $error }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 rounded-lg p-4 shadow-md animate-slideDown">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        <div>
                            <h4 class="text-sm font-semibold text-green-800">Berhasil!</h4>
                            <p class="text-sm text-green-700 mt-1">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('info'))
                <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 rounded-lg p-4 shadow-md animate-slideDown">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-500 text-xl mr-3"></i>
                        <div>
                            <h4 class="text-sm font-semibold text-blue-800">Informasi</h4>
                            <p class="text-sm text-blue-700 mt-1">{{ session('info') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Form Card -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl overflow-hidden">
                <!-- Form Header -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-4 sm:px-8 py-4 sm:py-6">
                    <div class="flex items-center text-white">
                        <i class="fas fa-edit text-xl sm:text-2xl mr-2 sm:mr-3"></i>
                        <div>
                            <h2 class="text-lg sm:text-xl font-semibold">Detail Pengaduan</h2>
                            <p class="text-blue-100 text-xs sm:text-sm mt-1">Lengkapi informasi berikut dengan benar</p>
                        </div>
                    </div>
                </div>

                <!-- Form Body -->
                <form method="POST" action="{{ route('pengguna.pengaduan.store') }}" enctype="multipart/form-data"
                    class="p-4 sm:p-8">
                    @csrf

                    <div class="space-y-8">
                        <!-- Section 1: Informasi Dasar -->
                        <div class="space-y-6">
                            <div class="flex items-center space-x-3 pb-3 border-b-2 border-gray-200">
                                <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full">
                                    <span class="text-blue-600 font-bold text-sm">1</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Informasi Dasar</h3>
                            </div>

                            <!-- Nama Pengaduan -->
                            <div class="group">
                                <label for="nama_pengaduan" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-heading text-blue-500 mr-2"></i>
                                    Judul Pengaduan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nama_pengaduan" id="nama_pengaduan"
                                    value="{{ old('nama_pengaduan') }}"
                                    class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 placeholder-gray-400"
                                    placeholder="Contoh: Lampu ruang kelas rusak" required>
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Berikan judul yang jelas dan deskriptif
                                </p>
                                @error('nama_pengaduan')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Lokasi -->
                            <div class="group">
                                <label for="lokasi_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                                    Lokasi <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <select name="lokasi_id" id="lokasi_id" required
                                        class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 appearance-none bg-white">
                                        <option value="">-- Pilih Lokasi --</option>
                                        @foreach ($lokasi as $lok)
                                            <option value="{{ $lok->id_lokasi }}"
                                                {{ old('lokasi_id') == $lok->id_lokasi ? 'selected' : '' }}>
                                                {{ $lok->nama_lokasi }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                                @error('lokasi_id')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Sub Lokasi / Ruangan -->
                            <div class="group">
                                <label for="sub_lokasi_select" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-door-open text-blue-500 mr-2"></i>
                                    Sub Lokasi / Ruangan <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <select name="sub_lokasi_id" id="sub_lokasi_select" required
                                        class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 appearance-none bg-white">
                                        <option value="">-- Pilih Lokasi Terlebih Dahulu --</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                        <i class="fas fa-chevron-down text-gray-400"></i>
                                    </div>
                                </div>
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Sub lokasi akan muncul setelah memilih lokasi
                                </p>
                                @error('sub_lokasi_id')
                                    <p class="mt-2 text-sm text-red-600 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Section 2: Jenis Item -->
                        <div class="space-y-6">
                            <div class="flex items-center space-x-3 pb-3 border-b-2 border-gray-200">
                                <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full">
                                    <span class="text-blue-600 font-bold text-sm">2</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Pilih Jenis Item</h3>
                            </div>

                            <!-- Jenis Item Options -->
                            <div class="grid md:grid-cols-2 gap-4">
                                <!-- Existing Item Card -->
                                <div class="relative">
                                    <input type="radio" name="item_option" id="existing_item" value="existing"
                                        class="peer sr-only"
                                        {{ old('item_option', 'existing') == 'existing' ? 'checked' : '' }}
                                        onclick="changeItemDropdown('existing');">
                                    <label for="existing_item"
                                        class="flex flex-col p-5 bg-white border-2 border-gray-300 rounded-xl cursor-pointer hover:bg-blue-50 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all duration-200 h-full">
                                        <div class="flex items-start justify-between mb-3">
                                            <div class="flex items-center space-x-3">
                                                <div
                                                    class="flex items-center justify-center w-10 h-10 bg-green-100 rounded-lg">
                                                    <i class="fas fa-box text-green-600 text-lg"></i>
                                                </div>
                                                <div>
                                                    <h4 class="font-semibold text-gray-800">Barang Terdaftar</h4>
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 mt-1">
                                                        <i class="fas fa-bolt mr-1"></i>Proses Cepat
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="peer-checked:block hidden">
                                                <i class="fas fa-check-circle text-blue-600 text-xl"></i>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600">
                                            Item sudah ada di database dan langsung diproses oleh petugas
                                        </p>
                                    </label>
                                </div>

                                <!-- New Item Card -->
                                <div class="relative">
                                    <input type="radio" name="item_option" id="new_item" value="new"
                                        class="peer sr-only" {{ old('item_option') == 'new' ? 'checked' : '' }}
                                        onclick="changeItemDropdown('new');">
                                    <label for="new_item"
                                        class="flex flex-col p-5 bg-white border-2 border-gray-300 rounded-xl cursor-pointer hover:bg-orange-50 peer-checked:border-orange-600 peer-checked:bg-orange-50 transition-all duration-200 h-full">
                                        <div class="flex items-start justify-between mb-3">
                                            <div class="flex items-center space-x-3">
                                                <div
                                                    class="flex items-center justify-center w-10 h-10 bg-orange-100 rounded-lg">
                                                    <i class="fas fa-plus-circle text-orange-600 text-lg"></i>
                                                </div>
                                                <div>
                                                    <h4 class="font-semibold text-gray-800">Barang Baru</h4>
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-orange-100 text-orange-800 mt-1">
                                                        <i class="fas fa-clock mr-1"></i>Perlu Validasi
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="peer-checked:block hidden">
                                                <i class="fas fa-check-circle text-orange-600 text-xl"></i>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600">
                                            Barang belum terdaftar, memerlukan validasi petugas dan admin
                                        </p>
                                    </label>
                                </div>
                            </div>
                            @error('item_option')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- 🔹 DROPDOWN ITEM YANG DINAMIS - Untuk existing items -->
                        <div id="item_field" style="display: none;">
                            <div class="flex items-center space-x-3 pb-3 border-b-2 border-gray-200 mb-6">
                                <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full">
                                    <span class="text-blue-600 font-bold text-sm">3</span>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">Pilih Barang</h3>
                            </div>

                            <label for="item_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-box text-blue-500 mr-2"></i>
                                Pilih Barang yang Bermasalah <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="item_id" id="item_id"
                                    class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 appearance-none bg-white">
                                    <option value="">-- Pilih Sub Lokasi Dulu untuk Melihat Barang --</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                            <div id="item_loading" class="hidden mt-2">
                                <p class="text-sm text-blue-600">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>Memuat daftar barang...
                                </p>
                            </div>
                            <div id="item_empty" class="hidden mt-2">
                                <p class="text-sm text-orange-600">
                                    <i class="fas fa-info-circle mr-2"></i>Tidak ada barang di lokasi ini. Silakan pilih
                                    "Barang Baru" untuk mengajukan barang baru.
                                </p>
                            </div>
                            <p class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-1"></i>
                                Daftar barang akan muncul setelah memilih sub lokasi
                            </p>
                            @error('item_id')
                                <p class="mt-2 text-sm text-red-600 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- 🔹 FIELDS UNTUK BARANG BARU - Muncul jika pilih "Barang baru" -->
                        <div id="new_item_additional_fields" style="display: none;">
                            <div
                                class="bg-gradient-to-r from-orange-50 to-yellow-50 border border-orange-200 rounded-lg p-4 mb-4">
                                <div class="flex items-start">
                                    <i class="fas fa-clock text-orange-500 mt-1 mr-3"></i>
                                    <div>
                                        <h4 class="text-sm font-medium text-orange-800">📋 Informasi Barang Baru</h4>
                                        <p class="text-sm text-orange-700 mt-1">
                                            Barang akan masuk ke <strong>temporary_item</strong> dengan status
                                            <strong>pending</strong>.
                                            Petugas akan review dan admin akan memasukkan ke database resmi.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label for="nama_barang_baru_field"
                                        class="block text-sm font-medium text-slate-700 mb-1">
                                        Nama Barang Baru <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="nama_barang_baru" id="nama_barang_baru_field"
                                        value="{{ old('nama_barang_baru') }}"
                                        class="w-full rounded-lg shadow-sm border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 transition"
                                        placeholder="Contoh: Projector LCD, Kursi Kantor, dsb...">
                                    @error('nama_barang_baru')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1">
                                Deskripsi Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea name="deskripsi" id="deskripsi" rows="5"
                                class="w-full rounded-lg shadow-sm border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 transition"
                                required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Foto -->
                        <div>
                            <label for="foto" class="block text-sm font-medium text-slate-700 mb-1">Lampirkan Foto
                                (Opsional)</label>
                            <input type="file" name="foto" id="foto" accept="image/*"
                                class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                            @error('foto')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex flex-col sm:flex-row justify-end items-stretch sm:items-center gap-3 pt-4">
                            <a href="{{ route('pengguna.pengaduan.index') }}"
                                class="text-center sm:text-left text-sm font-medium text-slate-600 hover:text-slate-800 py-2 sm:py-0 sm:mr-3">
                                Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center justify-center space-x-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 sm:py-2.5 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5">
                                <i class="fas fa-paper-plane"></i>
                                <span>Kirim Pengaduan</span>
                            </button>
                        </div>
                </form>
            </div>
        </div>

        <script>
            // 🔧 DATA ITEMS DARI BACKEND
            const allItems = {!! json_encode(
                $items->map(function ($item) {
                    return [
                        'id' => $item->id_item,
                        'nama' => $item->nama_item,
                        'lokasi_id' => $item->listLokasi->id_lokasi ?? null,
                        'lokasi_nama' => $item->listLokasi->nama_lokasi ?? '-',
                    ];
                }),
            ) !!};

            // 🔹 DATA SUB LOKASI DARI BACKEND
            const allSubLokasi = {!! json_encode(
                $lokasi->flatMap(function ($lok) {
                    return $lok->listLokasi->map(function ($subLok) use ($lok) {
                        return [
                            'id' => $subLok->id_list,
                            'nama_ruang' => $subLok->nama_lokasi, // FIX: Ganti dari nama_ruang ke nama_lokasi
                            'id_lokasi' => $lok->id_lokasi,
                        ];
                    });
                }),
            ) !!};

            // DEBUG: Tampilkan data sub lokasi di console
            console.log('📍 Total Sub Lokasi:', allSubLokasi.length);
            console.log('� Data Sub Lokasi:', allSubLokasi);

            // �🔄 Update sub lokasi dropdown ketika lokasi dipilih
            document.getElementById('lokasi_id').addEventListener('change', function() {
                const lokasiId = this.value;
                const subLokasiSelect = document.getElementById('sub_lokasi_select');

                console.log('🔄 Lokasi dipilih:', lokasiId);

                // Clear dropdown
                subLokasiSelect.innerHTML = '<option value="">-- Pilih Sub Lokasi --</option>';

                if (lokasiId) {
                    // Filter sub lokasi berdasarkan lokasi yang dipilih
                    const filteredSubLokasi = allSubLokasi.filter(sub => sub.id_lokasi == lokasiId);

                    console.log('✅ Sub Lokasi untuk lokasi', lokasiId, ':', filteredSubLokasi);

                    if (filteredSubLokasi.length > 0) {
                        // Ada sub lokasi, populate dropdown
                        filteredSubLokasi.forEach(subLok => {
                            const option = new Option(subLok.nama_ruang, subLok.id);
                            subLokasiSelect.add(option);
                        });

                        // Enable dan ubah style
                        subLokasiSelect.disabled = false;
                        subLokasiSelect.classList.remove('bg-gray-100', 'cursor-not-allowed');
                    } else {
                        // Tidak ada sub lokasi
                        console.warn('⚠️ Tidak ada sub lokasi untuk lokasi ID:', lokasiId);
                        const option = new Option('⚠️ Lokasi ini belum punya ruangan. Hubungi admin.', '');
                        option.disabled = true;
                        subLokasiSelect.add(option);

                        // Disable dan ubah style
                        subLokasiSelect.disabled = true;
                        subLokasiSelect.classList.add('bg-gray-100', 'cursor-not-allowed');
                    }
                } else {
                    // Lokasi tidak dipilih, disable dropdown
                    subLokasiSelect.disabled = true;
                    subLokasiSelect.classList.add('bg-gray-100', 'cursor-not-allowed');
                }
            });

            // 🔄 Load items ketika sub lokasi dipilih
            document.getElementById('sub_lokasi_select').addEventListener('change', function() {
                const subLokasiId = this.value;
                const itemSelect = document.getElementById('item_id');
                const itemLoading = document.getElementById('item_loading');
                const itemEmpty = document.getElementById('item_empty');

                console.log('🔄 Sub Lokasi dipilih:', subLokasiId);

                // Reset item dropdown
                itemSelect.innerHTML = '<option value="">-- Memuat... --</option>';
                itemEmpty.classList.add('hidden');

                if (subLokasiId) {
                    // Show loading
                    itemLoading.classList.remove('hidden');

                    // AJAX call untuk load items - gunakan URL manual
                    const url = `/pengguna/items-by-sublokasi/${subLokasiId}`;
                    fetch(url)
                        .then(response => response.json())
                        .then(data => {
                            itemLoading.classList.add('hidden');

                            if (data.success && data.items.length > 0) {
                                // Ada items, populate dropdown
                                itemSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
                                data.items.forEach(item => {
                                    const option = new Option(
                                        item.nama_item,
                                        item.id_item
                                    );
                                    itemSelect.add(option);
                                });
                                console.log('✅ Loaded', data.items.length, 'items');
                            } else {
                                // Tidak ada items
                                itemSelect.innerHTML =
                                    '<option value="">-- Tidak ada barang di lokasi ini --</option>';
                                itemEmpty.classList.remove('hidden');
                                console.warn('⚠️ Tidak ada barang di sub lokasi:', subLokasiId);
                            }
                        })
                        .catch(error => {
                            itemLoading.classList.add('hidden');
                            itemSelect.innerHTML = '<option value="">-- Error memuat data --</option>';
                            console.error('❌ Error loading items:', error);
                        });
                } else {
                    // Sub lokasi tidak dipilih
                    itemSelect.innerHTML = '<option value="">-- Pilih Sub Lokasi Dulu --</option>';
                }
            });

            // 🔄 FUNGSI UNTUK MENGUBAH ISI DROPDOWN ITEM
            function changeItemDropdown(type) {
                const itemField = document.getElementById('item_field');
                const additionalFields = document.getElementById('new_item_additional_fields');

                if (type === 'existing') {
                    // 🔹 EXISTING ITEMS: Tampilkan dropdown items
                    console.log('📦 Showing existing items dropdown...');

                    // Tampilkan dropdown field
                    itemField.style.display = 'block';

                    // Hide new item fields
                    additionalFields.style.display = 'none';

                } else if (type === 'new') {
                    // 🔹 NEW ITEMS: Sembunyikan dropdown, tampilkan input fields
                    console.log('🆕 Hiding dropdown, showing new item fields...');

                    // SEMBUNYIKAN DROPDOWN
                    itemField.style.display = 'none';

                    // Tampilkan input fields untuk barang baru
                    additionalFields.style.display = 'block';
                }
            }

            // 🔧 FORM INITIALIZATION
            document.addEventListener('DOMContentLoaded', function() {
                console.log('🚀 Form loaded');

                // Set initial state based on checked radio
                const existingChecked = document.getElementById('existing_item').checked;
                const newChecked = document.getElementById('new_item').checked;

                console.log('🔧 Form init - existing checked:', existingChecked);
                console.log('🔧 Form init - new checked:', newChecked);

                if (existingChecked) {
                    changeItemDropdown('existing');
                } else if (newChecked) {
                    changeItemDropdown('new');
                } else {
                    // Default to existing
                    changeItemDropdown('existing');
                }

                // 🔧 Set initial state: Sub lokasi disabled sampai lokasi dipilih
                const subLokasiSelect = document.getElementById('sub_lokasi_select');
                const lokasiSelect = document.getElementById('lokasi_id');

                if (!lokasiSelect.value) {
                    subLokasiSelect.disabled = true;
                    subLokasiSelect.classList.add('bg-gray-100', 'cursor-not-allowed');
                }

                // 🔧 Validation sebelum submit form
                document.querySelector('form').addEventListener('submit', function(e) {
                    const newItemOption = document.getElementById('new_item');
                    const hiddenInput = document.getElementById('hidden_item_id');
                    const subLokasiSelect = document.getElementById('sub_lokasi_select');
                    const lokasiSelect = document.getElementById('lokasi_id');

                    // Validasi Sub Lokasi harus dipilih
                    if (!subLokasiSelect.value || subLokasiSelect.value === '') {
                        e.preventDefault();
                        alert('❌ Sub Lokasi / Ruangan harus dipilih!\n\n' +
                            'Langkah:\n' +
                            '1. Pilih Lokasi Utama terlebih dahulu\n' +
                            '2. Pilih Sub Lokasi yang muncul di dropdown\n' +
                            '3. Jika dropdown kosong, berarti lokasi tersebut belum punya ruangan. Hubungi admin.'
                        );

                        // Scroll ke field sub lokasi
                        subLokasiSelect.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        subLokasiSelect.focus();
                        return false;
                    }

                    // Validasi Lokasi harus dipilih
                    if (!lokasiSelect.value || lokasiSelect.value === '') {
                        e.preventDefault();
                        alert('❌ Lokasi harus dipilih terlebih dahulu!');
                        lokasiSelect.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        lokasiSelect.focus();
                        return false;
                    }

                    console.log('📝 Form submit - Item option:', newItemOption.checked ? 'new' : 'existing');
                    console.log('📝 Form submit - Hidden input value:', hiddenInput ? hiddenInput.value :
                        'not found');

                    if (newItemOption.checked) {
                        // Pastikan hidden input ada untuk new item dan valuenya benar
                        if (!hiddenInput || hiddenInput.value !== 'new_item') {
                            e.preventDefault();
                            console.error('❌ Hidden input error for new item');
                            alert(
                                'Error: Terjadi masalah pada form. Hidden input tidak valid. Silakan refresh halaman dan coba lagi.'
                            );
                            return false;
                        }
                        console.log('✅ Form validation passed for new item');
                    } else {
                        // Untuk existing item, pastikan hidden input kosong atau berisi ID yang valid
                        if (hiddenInput && hiddenInput.value === 'new_item') {
                            // Reset jika masih berisi 'new_item' padahal pilih existing
                            hiddenInput.value = '';
                            console.log('✅ Hidden input cleared for existing item on submit');
                        }
                    }
                });

                // 🔧 Auto-refresh CSRF token setiap 10 menit untuk mencegah error 419
                setInterval(function() {
                    fetch('/csrf-token', {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.csrf_token) {
                                document.querySelector('input[name="_token"]').value = data.csrf_token;
                                document.querySelector('meta[name="csrf-token"]').content = data.csrf_token;
                                console.log('🔄 CSRF token refreshed');
                            }
                        })
                        .catch(error => console.log('⚠️ CSRF refresh failed:', error));
                }, 600000); // 10 menit
            });
        </script>
    @endsection
