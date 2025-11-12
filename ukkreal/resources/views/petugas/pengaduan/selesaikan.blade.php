   @extends('layouts.petugas')

   @section('title', 'Selesaikan Pengaduan')

   @section('content')
       <div class="container mx-auto px-4 py-6">
           <!-- Header -->
           <div class="flex items-center justify-between mb-6">
               <div>
                   <h1 class="text-2xl font-bold text-gray-800">Selesaikan Pengaduan</h1>
                   <p class="text-gray-600 mt-1">Berikan catatan hasil penanganan pengaduan</p>
               </div>
               <a href="{{ route('petugas.pengaduan.show', $pengaduan) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                   <i class="fas fa-arrow-left mr-2"></i>
                   Kembali
               </a>
           </div>

           <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
               <!-- Form Section -->
               <div class="lg:col-span-2">
                   <div class="bg-white rounded-lg shadow-lg p-6">
                       <h2 class="text-xl font-bold text-gray-800 mb-6">Form Penyelesaian</h2>

                       <form action="{{ route('petugas.pengaduan.complete', $pengaduan) }}" method="POST">
                           @csrf

                           <!-- Pengaduan Summary -->
                           <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                               <h3 class="font-semibold text-blue-800 mb-2">
                                   <i class="fas fa-info-circle mr-2"></i>
                                   Ringkasan Pengaduan
                               </h3>
                               <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                   <div>
                                       <p class="text-blue-700"><span class="font-medium">Pengaduan:</span>
                                           {{ $pengaduan->nama_pengaduan }}</p>
                                       <p class="text-blue-700"><span class="font-medium">Item:</span>
                                           {{ $pengaduan->item->nama_item ?? 'Tidak diketahui' }}</p>
                                   </div>
                                   <div>
                                       <p class="text-blue-700"><span class="font-medium">Lokasi:</span>
                                           @if ($pengaduan->item && $pengaduan->item->listLokasi)
                                               {{ $pengaduan->item->listLokasi->nama_lokasi }}
                                           @else
                                               Tidak diketahui
                                           @endif
                                       </p>
                                       <p class="text-blue-700"><span class="font-medium">Pelapor:</span>
                                           {{ $pengaduan->user->name ?? 'Tidak diketahui' }}</p>
                                   </div>
                               </div>
                           </div>

                           <!-- Catatan Petugas -->
                           <div class="mb-6">
                               <label for="saran_petugas" class="block text-sm font-medium text-gray-700 mb-2">
                                   Catatan/Saran Petugas <span class="text-red-500">*</span>
                               </label>
                               <textarea name="saran_petugas" id="saran_petugas" rows="8"
                                   placeholder="Jelaskan secara detail hasil penanganan pengaduan ini, langkah yang telah diambil, dan saran untuk kedepannya..."
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500"
                                   required>{{ old('saran_petugas') }}</textarea>

                               @error('saran_petugas')
                                   <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                               @enderror

                               <div class="mt-2 text-sm text-gray-600">
                                   <p><strong>Tips untuk catatan yang baik:</strong></p>
                                   <ul class="list-disc list-inside mt-1 space-y-1">
                                       <li>Jelaskan masalah yang ditemukan secara detail</li>
                                       <li>Sebutkan langkah-langkah perbaikan yang telah dilakukan</li>
                                       <li>Berikan saran untuk mencegah masalah serupa di masa depan</li>
                                       <li>Tuliskan kondisi akhir setelah perbaikan</li>
                                   </ul>
                               </div>
                           </div>

                           <!-- Confirmation -->
                           <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                               <div class="flex items-start">
                                   <div class="flex-shrink-0">
                                       <i class="fas fa-check-circle text-green-400 text-xl"></i>
                                   </div>
                                   <div class="ml-3">
                                       <h3 class="text-sm font-medium text-green-800">Konfirmasi Penyelesaian</h3>
                                       <div class="mt-2 text-sm text-green-700">
                                           <p>Dengan mengirim form ini, Anda menyatakan bahwa:</p>
                                           <ul class="list-disc list-inside mt-1 space-y-1">
                                               <li>Pengaduan telah selesai ditangani dengan baik</li>
                                               <li>Semua langkah perbaikan telah dilakukan</li>
                                               <li>Item/fasilitas sudah berfungsi normal kembali</li>
                                               <li>Status pengaduan akan berubah menjadi "Selesai"</li>
                                           </ul>
                                       </div>
                                   </div>
                               </div>
                           </div>

                           <!-- Action Buttons -->
                           <div class="flex flex-col sm:flex-row gap-3">
                               <button type="submit"
                                   class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg flex items-center justify-center font-medium"
                                   onclick="return confirm('Apakah Anda yakin pengaduan ini sudah selesai ditangani? Status akan berubah menjadi SELESAI dan tidak dapat diubah lagi.')">
                                   <i class="fas fa-check-circle mr-2"></i>
                                   Selesaikan Pengaduan
                               </button>

                               <a href="{{ route('petugas.pengaduan.show', $pengaduan) }}"
                                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg flex items-center justify-center font-medium">
                                   <i class="fas fa-times mr-2"></i>
                                   Batal
                               </a>
                           </div>
                       </form>
                   </div>
               </div>

               <!-- Info Sidebar -->
               <div class="lg:col-span-1">
                   <!-- Pengaduan Details -->
                   <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                       <h3 class="text-lg font-bold text-gray-800 mb-4">Detail Pengaduan</h3>

                       <div class="space-y-4">
                           <div>
                               <h4 class="text-sm font-medium text-gray-500">Nama Pengaduan</h4>
                               <p class="text-gray-900">{{ $pengaduan->pengaduan }}</p>
                           </div>

                           <div>
                               <h4 class="text-sm font-medium text-gray-500">Deskripsi</h4>
                               <p class="text-gray-900">{{ $pengaduan->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                           </div>

                           <div>
                               <h4 class="text-sm font-medium text-gray-500">Status Saat Ini</h4>
                               <span
                                   class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                   <i class="fas fa-clock mr-1"></i>
                                   Sedang Diproses
                               </span>
                           </div>

                           <div>
                               <h4 class="text-sm font-medium text-gray-500">Mulai Diproses</h4>
                               <p class="text-gray-900">
                                   {{ $pengaduan->tanggal_diproses ? \Carbon\Carbon::parse($pengaduan->tanggal_diproses)->format('d F Y, H:i') : 'Tidak diketahui' }}
                               </p>
                           </div>
                       </div>
                   </div>

                   <!-- Item Info -->
                   @if ($pengaduan->item)
                       <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                           <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Item</h3>

                           <div class="space-y-4">
                               <div>
                                   <h4 class="text-sm font-medium text-gray-500">Nama Item</h4>
                                   <p class="text-gray-900">{{ $pengaduan->item->nama_item }}</p>
                               </div>

                               <div>
                                   <h4 class="text-sm font-medium text-gray-500">Lokasi</h4>
                                   <p class="text-gray-900">
                                       @if ($pengaduan->item && $pengaduan->item->listLokasi)
                                           {{ $pengaduan->item->listLokasi->nama_lokasi }}
                                           @if ($pengaduan->item->listLokasi->lokasi)
                                               <br><span
                                                   class="text-sm text-gray-600">{{ $pengaduan->item->listLokasi->lokasi->nama_lokasi }}</span>
                                           @endif
                                       @else
                                           Tidak diketahui
                                       @endif
                                   </p>
                               </div>

                               @if ($pengaduan->item->foto)
                                   <div>
                                       <h4 class="text-sm font-medium text-gray-500 mb-2">Foto Item</h4>
                                       <img src="{{ asset('storage/' . $pengaduan->item->foto) }}" alt="Foto Item"
                                           class="w-full h-32 object-cover rounded-lg">
                                   </div>
                               @endif
                           </div>
                       </div>
                   @endif

                   <!-- Guidelines -->
                   <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                       <h3 class="text-lg font-bold text-yellow-800 mb-4">
                           <i class="fas fa-lightbulb mr-2"></i>
                           Panduan Penyelesaian
                       </h3>

                       <div class="space-y-3 text-sm text-yellow-700">
                           <div class="flex items-start">
                               <i class="fas fa-check text-yellow-600 mr-2 mt-0.5"></i>
                               <p>Pastikan masalah sudah benar-benar teratasi</p>
                           </div>
                           <div class="flex items-start">
                               <i class="fas fa-check text-yellow-600 mr-2 mt-0.5"></i>
                               <p>Tulis catatan yang jelas dan informatif</p>
                           </div>
                           <div class="flex items-start">
                               <i class="fas fa-check text-yellow-600 mr-2 mt-0.5"></i>
                               <p>Berikan saran pencegahan jika perlu</p>
                           </div>
                           <div class="flex items-start">
                               <i class="fas fa-check text-yellow-600 mr-2 mt-0.5"></i>
                               <p>Setelah diselesaikan, status tidak dapat diubah</p>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   @endsection
