@extends('layouts.app')

@section('title', 'Pengaduan Saya')

@section('styles')
    <style>
        .pagination-wrapper .pagination {
            @apply flex items-center space-x-1;
        }

        .pagination-wrapper .page-link {
            @apply px-3 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 hover:text-slate-800 transition-all duration-200;
        }

        .pagination-wrapper .page-item.active .page-link {
            @apply bg-indigo-600 text-white border-indigo-600 hover:bg-indigo-700;
        }

        .pagination-wrapper .page-item.disabled .page-link {
            @apply text-slate-400 cursor-not-allowed hover:bg-white;
        }

        /* Smooth hover animations */
        .hover-lift:hover {
            transform: translateY(-1px);
        }

        /* Status indicator pulse animation */
        .status-pulse {
            animation: pulse-soft 2s infinite;
        }

        @keyframes pulse-soft {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Mobile-first responsive header -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">Pengaduan Saya</h1>
            <p class="text-slate-600 mt-1">Kelola dan pantau status pengaduan Anda</p>
        </div>
        <a href="{{ route('pengguna.pengaduan.create') }}"
            class="inline-flex items-center justify-center space-x-2 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 hover-lift">
            <i class="fas fa-plus text-sm"></i>
            <span>Buat Pengaduan Baru</span>
            <i class="fas fa-arrow-right text-sm ml-1 opacity-70"></i>
        </a>
    </div>

    <!-- Enhanced alert messages -->
    @if (session('success'))
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-xl mb-6 shadow-sm"
            role="alert">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500 text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="font-bold text-green-800">Berhasil!</p>
                    <p class="text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if (session('info'))
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 text-blue-700 px-6 py-4 rounded-xl mb-6 shadow-sm"
            role="alert">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-500 text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="font-bold text-blue-800">Informasi</p>
                    <p class="text-blue-700">{{ session('info') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-xl mb-6 shadow-sm"
            role="alert">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-500 text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="font-bold text-red-800">Error!</p>
                    <p class="text-red-700">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-slate-200">
        <!-- Header Table dengan statistik -->
        <div class="bg-gradient-to-r from-indigo-50 to-blue-50 px-6 py-4 border-b border-slate-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">Daftar Pengaduan</h2>
                    <p class="text-sm text-slate-600 mt-1">Total: {{ $pengaduans->total() }} pengaduan</p>
                </div>
                <div class="flex items-center space-x-4 text-sm">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-gray-400 rounded-full"></div>
                        <span class="text-slate-600">Menunggu</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-blue-400 rounded-full"></div>
                        <span class="text-slate-600">Diproses</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                        <span class="text-slate-600">Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-file-alt text-slate-400"></i>
                                <span>Judul Pengaduan</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-calendar text-slate-400"></i>
                                <span>Tanggal</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-info-circle text-slate-400"></i>
                                <span>Status</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-slate-600 uppercase tracking-wider">
                            <div class="flex items-center justify-center space-x-2">
                                <i class="fas fa-cogs text-slate-400"></i>
                                <span>Aksi</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse ($pengaduans as $pengaduan)
                        <tr
                            class="hover:bg-gradient-to-r hover:from-indigo-50 hover:to-blue-50 transition-all duration-200 group">
                            <td class="px-6 py-4">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-200 transition-colors">
                                            @if ($pengaduan->id_item === null)
                                                <i class="fas fa-plus text-indigo-600 text-sm"></i>
                                            @else
                                                <i class="fas fa-tools text-indigo-600 text-sm"></i>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-slate-900 truncate">
                                            {{ Str::limit($pengaduan->nama_pengaduan, 35) }}
                                        </p>
                                        <div class="flex items-center mt-1 space-x-2 text-xs text-slate-500">
                                            @if ($pengaduan->id_item === null)
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">
                                                    <i class="fas fa-star text-xs mr-1"></i>
                                                    Barang Baru
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-full bg-blue-100 text-blue-800">
                                                    <i class="fas fa-check text-xs mr-1"></i>
                                                    Barang Terdaftar
                                                </span>
                                            @endif
                                            <span class="text-slate-400">•</span>
                                            <span>{{ $pengaduan->lokasi }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-slate-900 font-medium">
                                    {{ $pengaduan->created_at->format('d M Y') }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $pengaduan->created_at->format('H:i') }} WIB
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    {{-- Badge status pengaduan --}}
                                    @php
                                        $statusClasses = match ($pengaduan->status) {
                                            'Selesai' => 'bg-green-100 text-green-800 border border-green-200',
                                            'Diproses' => 'bg-blue-100 text-blue-800 border border-blue-200',
                                            'Disetujui' => 'bg-yellow-100 text-yellow-800 border border-yellow-200',
                                            'Diajukan' => 'bg-gray-100 text-gray-800 border border-gray-200',
                                            'Menunggu Validasi Admin'
                                                => 'bg-orange-100 text-orange-800 border border-orange-200',
                                            'Ditolak' => 'bg-red-100 text-red-800 border border-red-200',
                                            default => 'bg-gray-100 text-gray-800 border border-gray-200',
                                        };
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusClasses }}">

                                        @if ($pengaduan->status == 'Selesai')
                                            <i class="fas fa-check-circle mr-1.5"></i>
                                        @elseif($pengaduan->status == 'Diproses')
                                            <i class="fas fa-cog fa-spin mr-1.5"></i>
                                        @elseif($pengaduan->status == 'Diajukan')
                                            <i class="fas fa-clock mr-1.5"></i>
                                        @elseif($pengaduan->status == 'Menunggu Validasi Admin')
                                            <i class="fas fa-hourglass-half mr-1.5"></i>
                                        @elseif($pengaduan->status == 'Ditolak')
                                            <i class="fas fa-times-circle mr-1.5"></i>
                                        @else
                                            <i class="fas fa-info-circle mr-1.5"></i>
                                        @endif

                                        @if ($pengaduan->status == 'Diajukan')
                                            @if ($pengaduan->id_item === null)
                                                Menunggu Validasi Petugas
                                            @else
                                                Menunggu Tindak Lanjut Petugas
                                            @endif
                                        @elseif($pengaduan->status == 'Menunggu Validasi Admin')
                                            Menunggu Validasi Admin
                                        @elseif($pengaduan->status == 'Disetujui')
                                            @if ($pengaduan->id_item === null)
                                                Menunggu Validasi Admin
                                            @else
                                                Menunggu Tindak Lanjut Petugas
                                            @endif
                                        @elseif($pengaduan->status == 'Diproses')
                                            Sedang Diproses
                                        @elseif($pengaduan->status == 'Selesai')
                                            Selesai
                                        @elseif($pengaduan->status == 'Ditolak')
                                            Ditolak
                                        @else
                                            {{ $pengaduan->status }}
                                        @endif
                                    </span>

                                    {{-- Badge "Dihapus" jika pengaduan sudah di-soft delete --}}
                                    @if ($pengaduan->trashed())
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-700 text-white border border-slate-600">
                                            <i class="fas fa-trash-alt mr-1.5"></i>
                                            Dihapus oleh Admin
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <a href="{{ route('pengguna.pengaduan.show', $pengaduan) }}"
                                    class="inline-flex items-center space-x-2 px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-medium rounded-lg transition-all duration-200 hover:shadow-md group">
                                    <i class="fas fa-eye text-sm group-hover:scale-110 transition-transform"></i>
                                    <span class="text-sm">Lihat Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center space-y-4">
                                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-inbox text-slate-400 text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-lg font-medium text-slate-900 mb-2">Belum Ada Pengaduan</p>
                                        <p class="text-slate-500 mb-4">Anda belum pernah membuat pengaduan apapun.</p>
                                        <a href="{{ route('pengguna.pengaduan.create') }}"
                                            class="inline-flex items-center space-x-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition-all duration-200 hover:shadow-lg">
                                            <i class="fas fa-plus"></i>
                                            <span>Buat Pengaduan Pertama</span>
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pengaduans->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-gradient-to-r from-slate-50 to-gray-50">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-slate-600">
                        Menampilkan {{ $pengaduans->firstItem() }} - {{ $pengaduans->lastItem() }} dari
                        {{ $pengaduans->total() }} pengaduan
                    </div>
                    <div class="pagination-wrapper">
                        {{ $pengaduans->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add pulse animation to status indicators for "Diproses" status
            const processStatusElements = document.querySelectorAll('.fa-cog.fa-spin');
            processStatusElements.forEach(el => {
                const badge = el.closest('span');
                if (badge) {
                    badge.classList.add('status-pulse');
                }
            });

            // Enhanced row hover effect
            const tableRows = document.querySelectorAll('tbody tr:not(:last-child)');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.01)';
                    this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.1)';
                    this.style.zIndex = '10';
                    this.style.position = 'relative';
                });

                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = 'none';
                    this.style.zIndex = 'auto';
                    this.style.position = 'static';
                });
            });

            // Smooth scroll to top when clicking pagination
            const paginationLinks = document.querySelectorAll('.pagination a');
            paginationLinks.forEach(link => {
                link.addEventListener('click', function() {
                    setTimeout(() => {
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    }, 100);
                });
            });

            // Add loading state to action buttons
            const actionButtons = document.querySelectorAll('a[href*="show"]');
            actionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    const text = this.querySelector('span');

                    icon.className =
                        'fas fa-spinner fa-spin text-sm group-hover:scale-110 transition-transform';
                    text.textContent = 'Memuat...';

                    // Reset after 3 seconds if still on page
                    setTimeout(() => {
                        icon.className =
                            'fas fa-eye text-sm group-hover:scale-110 transition-transform';
                        text.textContent = 'Lihat Detail';
                    }, 3000);
                });
            });
        });
    </script>
@endsection
