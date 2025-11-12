<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .stat-card {
            background: linear-gradient(135deg, var(--tw-gradient-stops));
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        /* Profile Dropdown Styles */
        .dropdown {
            position: relative;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            min-width: 240px;
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            animation: fadeIn 0.2s ease-out;
            z-index: 50;
        }

        .dropdown:hover .dropdown-menu,
        .dropdown-menu:hover {
            display: block;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            transition: all 0.2s;
            color: #374151;
            text-decoration: none;
        }

        .dropdown-item:hover {
            background: linear-gradient(to right, #EFF6FF, #DBEAFE);
            color: #2563EB;
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
            margin-right: 0.75rem;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <!-- Include Sidebar -->
    <?php if (isset($component)) { $__componentOriginal2880b66d47486b4bfeaf519598a469d6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2880b66d47486b4bfeaf519598a469d6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2880b66d47486b4bfeaf519598a469d6)): ?>
<?php $attributes = $__attributesOriginal2880b66d47486b4bfeaf519598a469d6; ?>
<?php unset($__attributesOriginal2880b66d47486b4bfeaf519598a469d6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2880b66d47486b4bfeaf519598a469d6)): ?>
<?php $component = $__componentOriginal2880b66d47486b4bfeaf519598a469d6; ?>
<?php unset($__componentOriginal2880b66d47486b4bfeaf519598a469d6); ?>
<?php endif; ?>

    <!-- Main Content -->
    <div class="ml-64 min-h-screen">
        <!-- Top Bar - Sesuai dengan Sidebar Biru -->
        <div class="bg-white shadow-md border-b border-gray-200 sticky top-0 z-40">
            <div class="px-6 py-4 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
                    <p class="text-sm text-gray-600 mt-0.5"><?php echo $__env->yieldContent('page-subtitle', 'Selamat datang kembali!'); ?></p>
                </div>

                <!-- Enhanced Profile Section with Dropdown -->
                <div class="flex items-center space-x-5">
                    <!-- Real-time Clock -->
                    <div class="hidden md:flex items-center space-x-2 text-gray-700 bg-gray-50 px-4 py-2 rounded-lg">
                        <i class="fas fa-clock text-blue-600"></i>
                        <span id="realTimeClock" class="text-sm font-medium">--:--:--</span>
                    </div>

                    <!-- Notification Bell -->
                    <div class="relative notification-dropdown">
                        <button class="cursor-pointer hover:scale-110 transition-transform group focus:outline-none"
                            id="notificationButton" onclick="toggleNotificationDropdown()">
                            <i
                                class="fas fa-bell text-gray-600 text-xl group-hover:text-blue-600 transition-colors"></i>
                            <?php
                                $unreadCount = \App\Services\NotificationService::getUnreadCount(Auth::id());
                            ?>
                            <?php if($unreadCount > 0): ?>
                                <span
                                    class="absolute -top-1 -right-1 w-5 h-5 bg-gradient-to-r from-red-500 to-rose-600 text-white text-xs rounded-full flex items-center justify-center font-bold animate-pulse shadow-lg">
                                    <?php echo e($unreadCount > 9 ? '9+' : $unreadCount); ?>

                                </span>
                            <?php endif; ?>
                        </button>

                        <!-- Notification Dropdown -->
                        <div id="notificationDropdown"
                            class="hidden absolute right-0 mt-2 w-96 bg-white rounded-xl shadow-2xl border border-gray-200 z-50 max-h-96 overflow-hidden">
                            <!-- Header -->
                            <div class="px-4 py-3 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-cyan-50">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-bold text-gray-900">Notifikasi</h3>
                                    <?php if($unreadCount > 0): ?>
                                        <a href="<?php echo e(route('admin.notifications.mark-all-read')); ?>"
                                            class="text-xs text-blue-600 hover:text-blue-800 font-semibold">
                                            Tandai Semua Dibaca
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Notification List -->
                            <div class="overflow-y-auto max-h-80">
                                <?php
                                    $notifications = \App\Services\NotificationService::getRecent(Auth::id(), 10);
                                ?>

                                <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <a href="<?php echo e(route('admin.notifications.read', $notification->id_notification)); ?>"
                                        class="block px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-100 <?php echo e(!$notification->is_read ? 'bg-blue-50' : ''); ?>">
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0 mt-1">
                                                <?php if($notification->type === 'new_item_validation'): ?>
                                                    <i class="fas fa-box text-orange-500 text-lg"></i>
                                                <?php elseif($notification->type === 'item_approved'): ?>
                                                    <i class="fas fa-check-circle text-green-500 text-lg"></i>
                                                <?php elseif($notification->type === 'item_rejected'): ?>
                                                    <i class="fas fa-times-circle text-red-500 text-lg"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-bell text-blue-500 text-lg"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 mb-1">
                                                    <?php echo e($notification->title); ?></p>
                                                <p class="text-xs text-gray-600 line-clamp-2">
                                                    <?php echo e($notification->message); ?></p>
                                                <p class="text-xs text-gray-400 mt-1">
                                                    <?php echo e($notification->created_at->diffForHumans()); ?></p>
                                            </div>
                                            <?php if(!$notification->is_read): ?>
                                                <div class="flex-shrink-0">
                                                    <span class="w-2 h-2 bg-blue-600 rounded-full block"></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="px-4 py-8 text-center">
                                        <i class="fas fa-bell-slash text-gray-300 text-3xl mb-2"></i>
                                        <p class="text-sm text-gray-500">Tidak ada notifikasi</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Footer -->
                            <?php if($notifications->count() > 0): ?>
                                <div class="px-4 py-2 border-t border-gray-200 bg-gray-50 text-center">
                                    <a href="<?php echo e(route('admin.notifications.index')); ?>"
                                        class="text-sm text-blue-600 hover:text-blue-800 font-semibold">
                                        Lihat Semua Notifikasi
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="dropdown">
                        <div class="flex items-center space-x-3 cursor-pointer group">
                            <div class="text-right">
                                <p
                                    class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                    <?php echo e(Auth::user()->name); ?>

                                </p>
                                <p class="text-xs text-gray-600 capitalize flex items-center justify-end gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <?php echo e(Auth::user()->role); ?>

                                </p>
                            </div>
                            <div class="relative">
                                <div
                                    class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-600 to-cyan-600 flex items-center justify-center text-white font-bold text-base group-hover:scale-105 transition-transform shadow-lg shadow-blue-500/30">
                                    <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                                </div>
                                <div
                                    class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-400 rounded-full border-2 border-white">
                                </div>
                            </div>
                            <i
                                class="fas fa-chevron-down text-gray-500 text-xs group-hover:text-blue-600 transition-colors"></i>
                        </div>

                        <!-- Dropdown Menu -->
                        <div class="dropdown-menu">
                            <!-- User Info Header -->
                            <div class="px-4 py-3 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-cyan-50">
                                <p class="text-sm font-bold text-gray-900"><?php echo e(Auth::user()->name); ?></p>
                                <p class="text-xs text-gray-600"><?php echo e(Auth::user()->email ?? 'admin@sarpras.com'); ?></p>
                            </div>

                            <!-- Menu Items -->
                            <div class="py-2">
                                <a href="<?php echo e(route('profile.edit')); ?>" class="dropdown-item">
                                    <i class="fas fa-user-edit text-blue-600"></i>
                                    <span class="font-medium">Edit Profile</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Content - FULL WIDTH ABSOLUTELY NO PADDING -->
        <div class="w-full">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <script>
        // Real-time Clock
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${hours}:${minutes}:${seconds}`;

            const clockElement = document.getElementById('realTimeClock');
            if (clockElement) {
                clockElement.textContent = timeString;
            }
        }

        // Update clock immediately and then every second
        updateClock();
        setInterval(updateClock, 1000);

        // Toggle notification dropdown
        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const notificationButton = document.getElementById('notificationButton');
            const notificationDropdown = document.getElementById('notificationDropdown');

            if (notificationButton && notificationDropdown) {
                const isClickInside = notificationButton.contains(event.target) || notificationDropdown.contains(
                    event.target);

                if (!isClickInside && !notificationDropdown.classList.contains('hidden')) {
                    notificationDropdown.classList.add('hidden');
                }
            }
        });
    </script>

    <!-- Custom Scripts Stack -->
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\Laravel\UKK REALL\ukkreal\resources\views/layouts/admin.blade.php ENDPATH**/ ?>