@extends('layouts.admin')

@section('page-title', 'Notifikasi')
@section('page-subtitle', 'Kelola semua notifikasi Anda')

@section('content')
    <div class="p-6">
        <!-- Header Actions -->
        <div class="mb-6 flex items-center justify-between bg-white rounded-lg shadow p-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Semua Notifikasi</h2>
                <p class="text-sm text-gray-600 mt-1">
                    Total: {{ $notifications->total() }} notifikasi
                </p>
            </div>

            @if ($notifications->where('is_read', false)->count() > 0)
                <a href="{{ route('admin.notifications.mark-all-read') }}"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-check-double mr-2"></i>Tandai Semua Dibaca
                </a>
            @endif
        </div>

        <!-- Notifications List -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @forelse ($notifications as $notification)
                <div class="border-b border-gray-200 last:border-b-0 {{ !$notification->is_read ? 'bg-blue-50' : '' }}">
                    <div class="p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start space-x-4">
                            <!-- Icon -->
                            <div class="flex-shrink-0">
                                <div
                                    class="w-12 h-12 rounded-full flex items-center justify-center
                                    @if ($notification->type === 'new_item_validation') bg-orange-100
                                    @elseif ($notification->type === 'item_approved') bg-green-100
                                    @elseif ($notification->type === 'item_rejected') bg-red-100
                                    @else bg-blue-100 @endif">
                                    @if ($notification->type === 'new_item_validation')
                                        <i class="fas fa-box text-orange-600 text-xl"></i>
                                    @elseif ($notification->type === 'item_approved')
                                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                    @elseif ($notification->type === 'item_rejected')
                                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                                    @else
                                        <i class="fas fa-bell text-blue-600 text-xl"></i>
                                    @endif
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="text-base font-bold text-gray-900 mb-1">
                                            {{ $notification->title }}
                                            @if (!$notification->is_read)
                                                <span
                                                    class="ml-2 px-2 py-0.5 bg-blue-600 text-white text-xs rounded-full">Baru</span>
                                            @endif
                                        </h3>
                                        <p class="text-sm text-gray-700 mb-2">{{ $notification->message }}</p>
                                        <p class="text-xs text-gray-500">
                                            <i class="fas fa-clock mr-1"></i>
                                            {{ $notification->created_at->diffForHumans() }}
                                            <span class="mx-2">•</span>
                                            {{ $notification->created_at->format('d M Y, H:i') }} WIB
                                        </p>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="mt-3 flex items-center space-x-3">
                                    @if ($notification->type === 'new_item_validation')
                                        <a href="{{ route('admin.notifications.read', $notification->id_notification) }}"
                                            class="text-sm text-blue-600 hover:text-blue-800 font-semibold">
                                            <i class="fas fa-eye mr-1"></i>Lihat & Validasi
                                        </a>
                                    @else
                                        <a href="{{ route('admin.notifications.read', $notification->id_notification) }}"
                                            class="text-sm text-blue-600 hover:text-blue-800 font-semibold">
                                            <i class="fas fa-eye mr-1"></i>Lihat Detail
                                        </a>
                                    @endif

                                    <form
                                        action="{{ route('admin.notifications.destroy', $notification->id_notification) }}"
                                        method="POST" onsubmit="return confirm('Hapus notifikasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-sm text-red-600 hover:text-red-800 font-semibold">
                                            <i class="fas fa-trash mr-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <i class="fas fa-bell-slash text-gray-300 text-5xl mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Tidak Ada Notifikasi</h3>
                    <p class="text-gray-500">Anda belum memiliki notifikasi saat ini</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($notifications->hasPages())
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
@endsection
