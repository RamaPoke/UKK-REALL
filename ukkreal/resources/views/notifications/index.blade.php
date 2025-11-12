@extends('layouts.' . auth()->user()->role)

@section('title', 'Notifikasi')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">🔔 Notifikasi</h1>
                <p class="text-gray-600 mt-1">Semua notifikasi dan pembaruan untuk Anda</p>
            </div>

            @if ($notifications->where('is_read', false)->count() > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors text-sm">
                        <i class="fas fa-check-double mr-2"></i>Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        @if (session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center">
                <i class="fas fa-check-circle mr-3"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Notifications List -->
        <div class="bg-white rounded-lg shadow">
            @forelse($notifications as $notification)
                <div
                    class="border-b border-gray-200 {{ !$notification->is_read ? 'bg-blue-50' : '' }} hover:bg-gray-50 transition-colors">
                    <div class="p-4 flex items-start gap-4">
                        <!-- Icon -->
                        <div class="flex-shrink-0">
                            @if ($notification->type === 'item_approved')
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                </div>
                            @elseif($notification->type === 'item_rejected')
                                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                                </div>
                            @elseif($notification->type === 'pengaduan_status_updated')
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-sync-alt text-blue-600 text-xl"></i>
                                </div>
                            @elseif($notification->type === 'pengaduan_assigned')
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-check text-purple-600 text-xl"></i>
                                </div>
                            @elseif($notification->type === 'new_response')
                                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-comment text-yellow-600 text-xl"></i>
                                </div>
                            @else
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-bell text-gray-600 text-xl"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex-1">
                                    <h3 class="text-sm font-semibold text-gray-900">
                                        {{ $notification->title }}
                                        @if (!$notification->is_read)
                                            <span class="ml-2 inline-block w-2 h-2 bg-blue-600 rounded-full"></span>
                                        @endif
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                                    <p class="text-xs text-gray-500 mt-2">
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ $notification->created_at->diffForHumans() }}
                                    </p>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center gap-2">
                                    @if ($notification->related_type === 'pengaduan' && $notification->related_id)
                                        <a href="{{ route('pengguna.pengaduan.show', $notification->related_id) }}"
                                            class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs rounded-md transition-colors">
                                            Lihat Detail
                                        </a>
                                    @endif

                                    @if (!$notification->is_read)
                                        <form action="{{ route('notifications.read', $notification) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs rounded-md transition-colors">
                                                Tandai Dibaca
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <div class="inline-block p-6 bg-gray-100 rounded-full mb-4">
                        <i class="fas fa-bell-slash text-6xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ada Notifikasi</h3>
                    <p class="text-gray-600">Anda tidak memiliki notifikasi saat ini.</p>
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
