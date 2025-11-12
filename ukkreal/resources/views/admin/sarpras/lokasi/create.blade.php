@extends('layouts.admin')

@section('title', 'Tambah Lokasi')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Lokasi Baru</h1>

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.sarpras.lokasi.store') }}" method="POST">
                @csrf

                <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Lokasi</h2>

                    <div class="mb-4">
                        <label for="nama_lokasi" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Lokasi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_lokasi" id="nama_lokasi" value="{{ old('nama_lokasi') }}"
                            class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Contoh: Gedung A, Gedung Utama" required>
                        @error('nama_lokasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold text-gray-800">Sub Lokasi / Ruangan</h2>
                        <button type="button" onclick="addSubLokasi()"
                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                            + Tambah Sub Lokasi
                        </button>
                    </div>

                    <p class="text-sm text-gray-600 mb-4">Anda dapat menambahkan sub lokasi / ruangan sekaligus atau lewati
                        untuk menambahkan nanti.</p>

                    <div id="sub-lokasi-container">
                        <!-- Sub lokasi items will be added here dynamically -->
                    </div>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.sarpras.lokasi.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg mr-3">Batal</a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let subLokasiCount = 0;

        function addSubLokasi() {
            const container = document.getElementById('sub-lokasi-container');
            const index = subLokasiCount++;

            const div = document.createElement('div');
            div.className = 'border border-gray-200 rounded-lg p-4 mb-3 bg-gray-50';
            div.id = `sub-lokasi-${index}`;
            div.innerHTML = `
                <div class="flex justify-between items-start mb-3">
                    <h3 class="text-sm font-medium text-gray-700">Sub Lokasi #${index + 1}</h3>
                    <button type="button" onclick="removeSubLokasi(${index})" 
                        class="text-red-500 hover:text-red-700 text-sm">
                        Hapus
                    </button>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Ruangan
                    </label>
                    <input type="text" name="sub_lokasi[${index}][nama_ruang]" 
                        class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Contoh: Ruang 101, Lab Komputer, Gudang">
                </div>
            `;

            container.appendChild(div);
        }

        function removeSubLokasi(index) {
            const element = document.getElementById(`sub-lokasi-${index}`);
            if (element) {
                element.remove();
            }
        }

        // Validasi form sebelum submit
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');

            form.addEventListener('submit', function(e) {
                // Hapus semua input sub lokasi yang kosong sebelum submit
                const subLokasiInputs = document.querySelectorAll('input[name^="sub_lokasi"]');

                subLokasiInputs.forEach(function(input) {
                    if (!input.value || input.value.trim() === '') {
                        // Hapus parent container jika input kosong
                        const container = input.closest('[id^="sub-lokasi-"]');
                        if (container) {
                            container.remove();
                        }
                    }
                });
            });
        });
    </script>
@endsection
