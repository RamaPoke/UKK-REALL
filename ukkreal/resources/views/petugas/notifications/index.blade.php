@extends('layouts.petugas')

@section('title', 'Notifikasi')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Notifikasi</h1>
        <p class="text-gray-600 mt-2">Lihat semua notifikasi Anda</p>
    </div>

    <!-- Mark all as read button -->
    @if ($notifications->count() > 0)
        <div class="mb-4 flex justify-end">
            <a href="{{ route('petugas.notifications.mark-all-read') }}"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center gap-2">
                <i class="fas fa-check-double"></i>
                Tandai Semua Sudah Dibaca
            </a>
        </div>
    @endif

    <!-- Notifications list -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        @forelse ($notifications as $notification)
            <a href="{{ route('petugas.notifications.read', $notification->id_notification) }}"
                class="block border-b border-gray-200 hover:bg-gray-50 transition-colors duration-150">
                <div class="flex items-start p-4 {{ $notification->is_read ? 'opacity-60' : '' }}">
                    <!-- Icon -->
                    <div class="flex-shrink-0 mr-4">
                        @if ($notification->type === 'new_pengaduan')
                            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-exclamation-circle text-orange-500 text-xl"></i>
                            </div>
                        @elseif($notification->type === 'item_approved')
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            </div>
                        @elseif($notification->type === 'pengaduan_status_updated')
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-info-circle text-blue-500 text-xl"></i>
                            </div>
                        @else
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-bell text-gray-500 text-xl"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $notification->title }}
                                    @if (!$notification->is_read)
                                        <span
                                            class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            Baru
                                        </span>
                                    @endif
                                </p>
                                <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                                <p class="text-xs text-gray-400 mt-2">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Arrow icon -->
                    <div class="flex-shrink-0 ml-4">
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </div>
                </div>
            </a>
        @empty
            <div class="p-12 text-center">
                <i class="fas fa-bell-slash text-gray-300 text-5xl mb-4"></i>
                <p class="text-gray-500 text-lg">Tidak ada notifikasi</p>
                <p class="text-gray-400 text-sm mt-2">Notifikasi akan muncul di sini ketika ada pengaduan baru atau update
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
@endsection
