@extends('layouts.admin')

@section('title', 'Review Items Baru')

@section('content')
    <div class="container mx-auto px-4 py-6">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold">Review Items Baru</h1>
                <p class="text-gray-600">Setujui atau tolak pengajuan barang baru dari pengguna</p>
            </div>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Temporary Items List --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @forelse($temporaryItems as $item)
                <div class="border-b border-gray-200 p-6">
                    <div class="flex items-start justify-between">
                        {{-- Item Info --}}
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang_baru }}"
                                        class="w-16 h-16 rounded-lg object-cover mr-4">
                                @else
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center mr-4">
                                        <i class="fas fa-box text-gray-400 text-xl"></i>
                                    </div>
                                @endif
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $item->nama_barang_baru }}</h3>
                                    <p class="text-sm text-gray-600">Diajukan oleh: {{ $item->user->name ?? 'Unknown' }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Lokasi Barang</label>
                                    <p class="text-sm text-gray-900">{{ $item->listLokasi->lokasi->nama_lokasi ?? '-' }} -
                                        {{ $item->listLokasi->nama_lokasi ?? '-' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Status</label>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>
                            </div>

                            @if ($item->deskripsi)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                                    <p class="text-sm text-gray-900">{{ $item->deskripsi }}</p>
                                </div>
                            @endif

                            <div class="text-xs text-gray-500">
                                Diajukan pada: {{ $item->created_at->format('d M Y H:i') }}
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex space-x-2 ml-6">
                            <form action="{{ route('admin.sarpras.temporary-item.approve', $item) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg flex items-center"
                                    onclick="return confirm('Yakin ingin menyetujui item ini?')">
                                    <i class="fas fa-check mr-2"></i>
                                    Setujui
                                </button>
                            </form>

                            <form action="{{ route('admin.sarpras.temporary-item.reject', $item) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg flex items-center"
                                    onclick="return confirm('Yakin ingin menolak item ini?')">
                                    <i class="fas fa-times mr-2"></i>
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <i class="fas fa-clipboard-check text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada item pending</h3>
                    <p class="text-gray-600">Semua pengajuan item baru sudah direview.</p>
                </div>
            @endforelse
        </div>

        {{-- Back Button --}}
        <div class="mt-6">
            <a href="{{ route('admin.sarpras.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Dashboard Sarpras
            </a>
        </div>
    </div>
@endsection
