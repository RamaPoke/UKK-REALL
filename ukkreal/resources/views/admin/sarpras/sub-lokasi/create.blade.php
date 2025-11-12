@extends('layouts.admin')

@section('title', 'Tambah Sub-Lokasi')

@section('content')
    <div class="container mx-auto px-4 py-6">
        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-3xl font-bold">Tambah Sub-Lokasi</h1>
            <p class="text-gray-600">Tambah ruangan detail di dalam lokasi utama</p>
        </div>

        {{-- Form --}}
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('admin.sarpras.sub-lokasi.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nama Sub-Lokasi --}}
                    <div>
                        <label for="nama_lokasi" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Sub-Lokasi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama_lokasi" name="nama_lokasi" value="{{ old('nama_lokasi') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                            placeholder="Contoh: Lab Komputer 1, Ruang Kelas 10A" required>
                        @error('nama_lokasi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Lokasi Utama --}}
                    <div>
                        <label for="id_lokasi" class="block text-sm font-medium text-gray-700 mb-2">
                            Lokasi Utama <span class="text-red-500">*</span>
                        </label>
                        <select id="id_lokasi" name="id_lokasi"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                            required>
                            <option value="">Pilih Lokasi Utama</option>
                            @if (isset($lokasi) && is_iterable($lokasi))
                                @foreach ($lokasi as $item)
                                    <option value="{{ $item->id_lokasi }}"
                                        {{ old('id_lokasi') == $item->id_lokasi ? 'selected' : '' }}>
                                        {{ $item->nama_lokasi }}
                                    </option>
                                @endforeach
                            @else
                                <option value="">Data lokasi tidak tersedia</option>
                            @endif
                        </select>
                        @error('id_lokasi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="mt-6">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                        placeholder="Deskripsi detail tentang sub-lokasi ini">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end space-x-4 mt-6">
                    <a href="{{ route('admin.sarpras.sub-lokasi.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        Batal
                    </a>
                    <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Sub-Lokasi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
