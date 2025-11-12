@extends('layouts.admin')

@section('title', 'Manajemen Sarpras')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-3xl font-bold mb-6">Manajemen Sarana Prasarana</h1>

        {{-- Statistik Overview --}}
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Statistik Sarpras</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-2">Total Lokasi</h3>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalLokasi }}</p>
                    <p class="text-sm text-gray-500 mt-2">Area utama sekolah</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-2">Total Sub-Lokasi</h3>
                    <p class="text-3xl font-bold text-green-600">{{ $totalSubLokasi }}</p>
                    <p class="text-sm text-gray-500 mt-2">Ruangan detail</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-2">Total Items</h3>
                    <p class="text-3xl font-bold text-purple-600">{{ $totalItems }}</p>
                    <p class="text-sm text-gray-500 mt-2">Barang terdaftar</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-2">Item Pending</h3>
                    <p class="text-3xl font-bold text-orange-600">{{ $pendingItems }}</p>
                    <p class="text-sm text-gray-500 mt-2">Menunggu persetujuan</p>
                </div>
            </div>
        </div>

        {{-- Menu Manajemen Sarpras --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Manajemen Lokasi --}}
            <a href="{{ route('admin.sarpras.lokasi.index') }}"
                class="bg-blue-500 hover:bg-blue-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform">
                <i class="fas fa-map-marker-alt text-4xl mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Manajemen Lokasi</h3>
                <p class="text-sm">Kelola area utama sekolah</p>
            </a>

            {{-- Manajemen Sub-Lokasi --}}
            <a href="{{ route('admin.sarpras.sub-lokasi.index') }}"
                class="bg-green-500 hover:bg-green-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform">
                <i class="fas fa-building text-4xl mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Manajemen Sub-Lokasi</h3>
                <p class="text-sm">Kelola ruangan detail</p>
            </a>

            {{-- Manajemen Items --}}
            <a href="{{ route('admin.items.index') }}"
                class="bg-purple-500 hover:bg-purple-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform">
                <i class="fas fa-box text-4xl mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Kelola Barang</h3>
                <p class="text-sm">Manajemen barang sarpras</p>
            </a>

            {{-- Review Items Baru --}}
            <a href="{{ route('admin.sarpras.temporary-item.index') }}"
                class="bg-orange-500 hover:bg-orange-600 text-white rounded-lg p-6 text-center transform hover:scale-105 transition-transform">
                <i class="fas fa-clipboard-check text-4xl mb-4"></i>
                <h3 class="text-lg font-semibold mb-2">Review Items Baru</h3>
                <p class="text-sm">Setujui barang baru</p>
                @if ($pendingItems > 0)
                    <span class="inline-block mt-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                        {{ $pendingItems }} pending
                    </span>
                @endif
            </a>
        </div>

        {{-- Informasi Alur Manajemen --}}
        <div class="mt-8 bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Alur Manajemen Sarpras</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="text-center">
                    <div
                        class="bg-blue-100 text-blue-600 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2">
                        <span class="font-bold">1</span>
                    </div>
                    <h4 class="font-semibold text-sm">Buat Lokasi</h4>
                    <p class="text-xs text-gray-600">Area utama sekolah</p>
                </div>
                <div class="text-center">
                    <div
                        class="bg-green-100 text-green-600 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2">
                        <span class="font-bold">2</span>
                    </div>
                    <h4 class="font-semibold text-sm">Buat Sub-Lokasi</h4>
                    <p class="text-xs text-gray-600">Ruangan dalam lokasi</p>
                </div>
                <div class="text-center">
                    <div
                        class="bg-purple-100 text-purple-600 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2">
                        <span class="font-bold">3</span>
                    </div>
                    <h4 class="font-semibold text-sm">Tambah Items</h4>
                    <p class="text-xs text-gray-600">Barang dalam ruangan</p>
                </div>
                <div class="text-center">
                    <div
                        class="bg-orange-100 text-orange-600 rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-2">
                        <span class="font-bold">4</span>
                    </div>
                    <h4 class="font-semibold text-sm">Review Items Baru</h4>
                    <p class="text-xs text-gray-600">Setujui pengajuan</p>
                </div>
            </div>
        </div>
    </div>
@endsection
