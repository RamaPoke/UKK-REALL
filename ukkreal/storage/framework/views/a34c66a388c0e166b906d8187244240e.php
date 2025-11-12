<!-- Sidebar Component - Dynamic based on User Role -->
<div class="fixed left-0 top-0 h-full w-64 bg-white shadow-lg border-r border-gray-200 flex flex-col z-50">
    <!-- Logo Section -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                <i class="fas fa-school text-white text-xl"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">SARPRAS UKK</h2>
                <p class="text-xs text-gray-500">Management System</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 overflow-y-auto py-4">
        <?php if(Auth::user()->role === 'admin'): ?>
            <!-- Admin Menu -->
            <a href="<?php echo e(route('admin.dashboard')); ?>"
                class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                <i class="fas fa-home mr-3"></i>
                <span>Dashboard</span>
            </a>

            <!-- Pengaduan Section -->
            <div class="mt-4">
                <p class="px-6 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Pengaduan</p>
                <a href="<?php echo e(route('admin.pengaduan.index')); ?>"
                    class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('admin.pengaduan.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                    <i class="fas fa-clipboard-list mr-3"></i>
                    <span>Kelola Pengaduan</span>
                </a>
            </div>

            <!-- Administrasi Section -->
            <div class="mt-4">
                <p class="px-6 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Administrasi</p>
                <a href="<?php echo e(route('admin.pending-validations')); ?>"
                    class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('admin.pending-validations') || request()->routeIs('admin.validation-history') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                    <i class="fas fa-check-circle mr-3"></i>
                    <span>Validasi Barang</span>
                </a>
                <a href="<?php echo e(route('admin.items.index')); ?>"
                    class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('admin.items.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                    <i class="fas fa-boxes mr-3"></i>
                    <span>Kelola Barang</span>
                </a>
                <a href="<?php echo e(route('admin.sarpras.lokasi.index')); ?>"
                    class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('admin.sarpras.lokasi.*') || request()->routeIs('admin.sarpras.sub-lokasi.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                    <i class="fas fa-map-marker-alt mr-3"></i>
                    <span>Kelola Lokasi</span>
                </a>
                <a href="<?php echo e(route('admin.users.index')); ?>"
                    class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('admin.users.*') || request()->routeIs('admin.user.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                    <i class="fas fa-users mr-3"></i>
                    <span>Kelola User</span>
                </a>
            </div>

            <!-- Laporan Section -->
            <div class="mt-4">
                <p class="px-6 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Laporan</p>
                <a href="<?php echo e(route('admin.laporan')); ?>"
                    class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('admin.laporan') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                    <i class="fas fa-chart-bar mr-3"></i>
                    <span>Laporan Pengaduan</span>
                </a>
            </div>
        <?php elseif(Auth::user()->role === 'petugas'): ?>
            <!-- Petugas Menu -->
            <a href="<?php echo e(route('petugas.dashboard')); ?>"
                class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('petugas.dashboard') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                <i class="fas fa-home mr-3"></i>
                <span>Dashboard</span>
            </a>

            <!-- Pengaduan Section -->
            <div class="mt-4">
                <p class="px-6 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Pengaduan</p>
                <a href="<?php echo e(route('petugas.pengaduan.index')); ?>"
                    class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('petugas.pengaduan.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                    <i class="fas fa-clipboard-list mr-3"></i>
                    <span>Kelola Pengaduan</span>
                </a>
            </div>
        <?php elseif(Auth::user()->role === 'pengguna'): ?>
            <!-- Pengguna Menu -->
            <a href="<?php echo e(route('pengguna.dashboard')); ?>"
                class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('pengguna.dashboard') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                <i class="fas fa-home mr-3"></i>
                <span>Dashboard</span>
            </a>

            <!-- Pengaduan Section -->
            <div class="mt-4">
                <p class="px-6 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Pengaduan</p>
                <a href="<?php echo e(route('pengguna.pengaduan.index')); ?>"
                    class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('pengguna.pengaduan.index') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                    <i class="fas fa-list mr-3"></i>
                    <span>Pengaduan Saya</span>
                </a>
                <a href="<?php echo e(route('pengguna.pengaduan.create')); ?>"
                    class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition <?php echo e(request()->routeIs('pengguna.pengaduan.create') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : ''); ?>">
                    <i class="fas fa-plus-circle mr-3"></i>
                    <span>Buat Pengaduan</span>
                </a>
            </div>
        <?php endif; ?>
    </nav>

    <!-- User Info & Logout -->
    <div class="border-t border-gray-200 p-4">
        <div class="flex items-center space-x-3 mb-3 bg-gray-50 rounded-lg p-3">
            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold text-gray-800"><?php echo e(Auth::user()->name); ?></p>
                <p class="text-xs text-green-600 font-medium capitalize"><?php echo e(Auth::user()->role); ?> • Online</p>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('logout.post')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 px-4 rounded-lg font-medium transition flex items-center justify-center space-x-2">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>
<?php /**PATH D:\Laravel\UKK REALL\ukkreal\resources\views/components/sidebar.blade.php ENDPATH**/ ?>