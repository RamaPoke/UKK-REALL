@extends('layouts.admin')

@section('title', 'Edit Lokasi')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Lokasi</h1>

            <form action="{{ route('admin.sarpras.lokasi.update', $lokasi) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label for="nama_lokasi" class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi</label>
                    <input type="text" name="nama_lokasi" id="nama_lokasi"
                        value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}"
                        class="w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        required>
                    @error('nama_lokasi')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.sarpras.lokasi.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg mr-3">Batal</a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection
