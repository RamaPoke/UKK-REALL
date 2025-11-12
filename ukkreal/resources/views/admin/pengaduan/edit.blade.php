@extends('layouts.admin')

@section('title', 'Update Status Pengaduan')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="max-w-2xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('admin.pengaduan.show', $pengaduan) }}"
                    class="text-blue-600 hover:text-blue-800 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Detail Pengaduan
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-white">Update Status Pengaduan #{{ $pengaduan->id_pengaduan }}
                    </h2>
                    <p class="text-blue-100 text-sm mt-1">{{ $pengaduan->nama_pengaduan }}</p>
                </div>

                <form action="{{ route('admin.pengaduan.update', $pengaduan) }}" method="POST" class="p-6">
                    @csrf
                    @method('PATCH')

                    <!-- Current Info Summary -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-700 mb-2">Informasi Saat Ini</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Status:</span>
                                <span
                                    class="ml-2 px-2 py-1 rounded-full text-xs font-semibold
                                    {{ $pengaduan->status === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $pengaduan->status === 'proses' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $pengaduan->status === 'selesai' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $pengaduan->status === 'ditolak' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst($pengaduan->status) }}
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-600">Ditangani Oleh:</span>
                                <span class="ml-2 text-gray-900">{{ $pengaduan->petugas->name ?? 'Belum ada' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Status Pengaduan <span class="text-red-500">*</span>
                        </label>
                        <select id="status" name="status" required
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-all">
                            <option value="Diajukan" {{ $pengaduan->status === 'Diajukan' ? 'selected' : '' }}>Diajukan
                                (Belum Ditangani)</option>
                            <option value="Diproses" {{ $pengaduan->status === 'Diproses' ? 'selected' : '' }}>Dalam Proses
                            </option>
                            <option value="Selesai" {{ $pengaduan->status === 'Selesai' ? 'selected' : '' }}>Selesai
                            </option>
                            <option value="Ditolak" {{ $pengaduan->status === 'Ditolak' ? 'selected' : '' }}>Ditolak
                            </option>
                        </select>
                    </div>

                    <!-- Tanggapan -->
                    <div class="mb-6">
                        <label for="tanggapan" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggapan
                        </label>
                        <textarea id="tanggapan" name="tanggapan" rows="4"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-all"
                            placeholder="Masukkan tanggapan untuk pengaduan ini...">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                        <p class="mt-1 text-sm text-gray-500">Berikan tanggapan terhadap pengaduan yang diajukan</p>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-6 flex justify-end gap-3">
                        <a href="{{ route('admin.pengaduan.show', $pengaduan) }}"
                            class="px-6 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-6 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform hover:scale-105">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            Update Pengaduan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Info Box -->
            <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm text-blue-700">
                            <strong>Info:</strong>
                            @if (auth()->user()->role === 'petugas')
                                Ketika Anda mengupdate pengaduan ini, Anda akan otomatis tercatat sebagai petugas yang
                                menangani.
                            @else
                                Petugas dapat langsung mengakses dan memproses semua pengaduan. Admin hanya perlu menyetujui
                                hasil kerja petugas.
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
