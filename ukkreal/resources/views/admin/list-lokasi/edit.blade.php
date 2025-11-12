@extends('layouts.admin')

@section('title', 'Edit Sub-Lokasi')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Edit Sub-Lokasi</h1>
                        <p class="text-gray-600 mt-1">Ubah informasi sub-lokasi / ruangan</p>
                    </div>
                    <a href="{{ route('admin.list-lokasi.index') }}"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <form action="{{ route('admin.list-lokasi.update', $listLokasi) }}" method="POST">
                    @csrf
                    @method('PATCH')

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
                                    {{ old('id_lokasi', $listLokasi->id_lokasi) == $lokasi->id_lokasi ? 'selected' : '' }}>
                                    {{ $lokasi->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_lokasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Sub-Lokasi -->
                    <div class="mb-4">
                        <label for="nama_lokasi" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Sub-Lokasi / Ruangan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_lokasi" id="nama_lokasi" required
                            value="{{ old('nama_lokasi', $listLokasi->nama_lokasi) }}"
                            class="w-full rounded-lg shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Contoh: Ruang 101, Lab Komputer, Aula, dsb...">
                        @error('nama_lokasi')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Warning Box (if items exist) -->
                    @if ($listLokasi->items->count() > 0)
                        <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 mr-3"></i>
                                <div class="text-sm text-yellow-800">
                                    <p class="font-medium mb-1">Perhatian!</p>
                                    <p>Sub-lokasi ini memiliki <strong>{{ $listLokasi->items->count() }} item</strong> yang
                                        terkait. Perubahan nama tidak akan mempengaruhi item yang sudah ada.</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Buttons -->
                    <div class="flex justify-end items-center gap-3 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.list-lokasi.index') }}"
                            class="px-4 py-2 text-gray-700 hover:text-gray-900 font-medium">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
