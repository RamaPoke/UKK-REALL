

<?php $__env->startSection('title', 'Edit Barang'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center mb-2">
            <a href="<?php echo e(route('admin.items.index')); ?>" class="text-gray-600 hover:text-gray-900 transition-colors mr-3">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Edit Barang</h1>
        </div>
        <p class="text-gray-600">Perbarui informasi barang</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-lg shadow-lg p-6 max-w-3xl">
        <form action="<?php echo e(route('admin.items.update', $item->id_item)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- Nama Barang -->
            <div class="mb-6">
                <label for="nama_item" class="block text-sm font-medium text-gray-700 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                <input type="text" name="nama_item" id="nama_item" value="<?php echo e(old('nama_item', $item->nama_item)); ?>"
                    class="w-full px-4 py-2 border <?php echo e($errors->has('nama_item') ? 'border-red-500' : 'border-gray-300'); ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required>
                <?php $__errorArgs = ['nama_item'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Lokasi -->
            <div class="mb-6">
                <label for="lokasi_select" class="block text-sm font-medium text-gray-700 mb-2">Lokasi <span class="text-red-500">*</span></label>
                <select name="lokasi_select" id="lokasi_select"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required>
                    <option value="">Pilih Lokasi</option>
                    <?php $__currentLoopData = $lokasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($lok->id_lokasi); ?>" <?php echo e($lok->id_lokasi == $item->listLokasi->id_lokasi ? 'selected' : ''); ?>>
                            <?php echo e($lok->nama_lokasi); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Sub Lokasi -->
            <div class="mb-6">
                <label for="id_list" class="block text-sm font-medium text-gray-700 mb-2">Sub Lokasi <span class="text-red-500">*</span></label>
                <select name="id_list" id="id_list"
                    class="w-full px-4 py-2 border <?php echo e($errors->has('id_list') ? 'border-red-500' : 'border-gray-300'); ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required>
                    <option value="<?php echo e($item->id_list); ?>"><?php echo e($item->listLokasi->nama_lokasi); ?></option>
                </select>
                <?php $__errorArgs = ['id_list'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Lokasi Ruangan -->
            <div class="mb-6">
                <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-2">Lokasi Ruangan <span class="text-red-500">*</span></label>
                <input type="text" name="lokasi" id="lokasi" value="<?php echo e(old('lokasi', $item->lokasi)); ?>"
                    class="w-full px-4 py-2 border <?php echo e($errors->has('lokasi') ? 'border-red-500' : 'border-gray-300'); ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Contoh: Ruang Kelas - Ruang 10A, Lab Komputer - Lab 1" required>
                <?php $__errorArgs = ['lokasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <p class="text-xs text-gray-500 mt-1">Nama spesifik ruangan/lokasi barang</p>
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                    class="w-full px-4 py-2 border <?php echo e($errors->has('deskripsi') ? 'border-red-500' : 'border-gray-300'); ?> rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?php echo e(old('deskripsi', $item->deskripsi)); ?></textarea>
                <?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Foto -->
            <div class="mb-6">
                <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">Foto Barang</label>
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <?php if($item->foto): ?>
                            <img id="preview" src="<?php echo e(asset('storage/' . $item->foto)); ?>" alt="<?php echo e($item->nama_item); ?>"
                                class="w-32 h-32 object-cover rounded-lg border-2 border-gray-300">
                        <?php else: ?>
                            <img id="preview" src="#" alt="Preview"
                                class="w-32 h-32 object-cover rounded-lg border-2 border-gray-300 hidden">
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/jpg"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-500"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <p class="mt-1 text-xs text-gray-500">Format: JPG, JPEG, PNG. Maksimal 2MB</p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-between items-center pt-4 border-t">
                <a href="<?php echo e(route('admin.items.index')); ?>"
                    class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dynamic Sub Lokasi Loading
    const lokasiSelect = document.getElementById('lokasi_select');
    const subLokasiSelect = document.getElementById('id_list');

    lokasiSelect.addEventListener('change', function() {
        const lokasiId = this.value;
        subLokasiSelect.innerHTML = '<option>Memuat...</option>';

        if (lokasiId) {
            fetch(`/admin/get-sub-lokasi/${lokasiId}`)
                .then(res => res.json())
                .then(data => {
                    subLokasiSelect.innerHTML = '<option value="">Pilih Sub Lokasi</option>';
                    data.forEach(sub => {
                        const option = document.createElement('option');
                        option.value = sub.id_list;
                        option.textContent = sub.nama_lokasi;
                        subLokasiSelect.appendChild(option);
                    });
                })
                .catch(() => {
                    subLokasiSelect.innerHTML = '<option>Error memuat data</option>';
                });
        } else {
            subLokasiSelect.innerHTML = '<option value="">Pilih Sub Lokasi</option>';
        }
    });

    // Preview Foto
    document.getElementById('foto').addEventListener('change', e => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = ev => {
                const preview = document.getElementById('preview');
                preview.src = ev.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel\UKK REALL\ukkreal\resources\views/admin/items/edit.blade.php ENDPATH**/ ?>