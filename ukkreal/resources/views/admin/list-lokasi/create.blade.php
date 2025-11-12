@extends('layouts.admin')

@section('title', 'Tambah Sub-Lokasi')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Tambah Sub-Lokasi Baru</h1>
                        <p class="text-gray-600 mt-1">Tambahkan ruangan atau area baru ke dalam lokasi</p>
                    </div>
                    <a href="{{ route('admin.list-lokasi.index') }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <form action="{{ route('admin.list-lokasi.store') }}" method="POST">
                    @csrf

                    <!-- Lokasi Utama -->
                    <div class="mb-4">
                        <label for="id_lokasi" class="block text-sm font-medium text-gray-700 mb-2">
                            Lokasi Utama <span class="text-red-500">*</span>
                        </label>
                        <select name="id_lokasi" id="id_lokasi" required
                            class="w-full rounded-lg shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Pilih Lokasi Utama --</option>
                            @foreach ($lokasis as $lokasi)
                                <option value="{{ $lokasi->id_lokasi }}"
                                    {{ old('id_lokasi') == $lokasi->id_lokasi ? 'selected' : '' }}>
                                    {{ $lokasi->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_lokasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            Pilih gedung atau area utama terlebih dahulu
                        </p>
                    </div>

                    <!-- Nama Sub-Lokasi -->
                    <div class="mb-4">
                        <label for="nama_lokasi" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Sub-Lokasi / Ruangan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_lokasi" id="nama_lokasi" required value="{{ old('nama_lokasi') }}"
                            class="w-full rounded-lg shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Contoh: Ruang 101, Lab Komputer, Aula, dsb...">
                        @error('nama_lokasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">
                            <i class="fas fa-lightbulb mr-1"></i>
                            Masukkan nama ruangan atau area spesifik
                        </p>
                    </div>

                    <!-- Info Box -->
                    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                            <div class="text-sm text-blue-800">
                                <p class="font-medium mb-1">Contoh Penggunaan:</p>
                                <ul class="list-disc list-inside space-y-1 text-blue-700">
                                    <li><strong>Gedung A</strong> → Ruang 101, Ruang 102, Lab A</li>
                                    <li><strong>Gedung B</strong> → Aula, Ruang Guru, Perpustakaan</li>
                                    <li><strong>Area Luar</strong> → Lapangan, Parkiran, Taman</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end items-center gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.list-lokasi.index') }}"
                            class="px-4 py-2 text-gray-700 hover:text-gray-900 font-medium">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Tambah Sub-Lokasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
