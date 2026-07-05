<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventaris Telkomsel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif}</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-700 via-red-800 to-red-950 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-white/15 flex items-center justify-center text-white font-extrabold text-xl mb-3">TI</div>
            <h1 class="text-white text-2xl font-bold">Sistem Inventaris</h1>
            <p class="text-red-100 text-sm">PT Telkomsel — Manajemen Aset & Barang Kantor</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-1">Masuk ke Akun</h2>
            <p class="text-sm text-gray-400 mb-6">Silakan login untuk melanjutkan</p>

            <?php if($errors->any()): ?>
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-600 px-4 py-3 text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                        placeholder="nama@telkomsel.test">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                        placeholder="••••••••">
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-red-600">
                        <span class="text-gray-600">Ingat saya</span>
                    </label>
                    <a href="<?php echo e(route('password.request')); ?>" class="text-red-600 hover:underline">Lupa password?</a>
                </div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-lg transition">
                    Masuk
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="text-red-600 font-semibold hover:underline">Daftar</a>
            </p>

            <div class="mt-6 pt-6 border-t border-gray-100">
                <p class="text-xs text-gray-400 mb-2 font-semibold">AKUN TESTING:</p>
                <div class="grid grid-cols-3 gap-2 text-[11px] text-gray-500">
                    <div class="bg-gray-50 rounded p-2 text-center">
                        <p class="font-semibold text-gray-700">Admin</p>
                        <p>admin@telkomsel.test</p>
                    </div>
                    <div class="bg-gray-50 rounded p-2 text-center">
                        <p class="font-semibold text-gray-700">Staff</p>
                        <p>staff@telkomsel.test</p>
                    </div>
                    <div class="bg-gray-50 rounded p-2 text-center">
                        <p class="font-semibold text-gray-700">Manager</p>
                        <p>manager@telkomsel.test</p>
                    </div>
                </div>
                <p class="text-center text-[11px] text-gray-400 mt-2">Password: password123</p>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\alifah\inventaris-telkomsel\resources\views/auth/login.blade.php ENDPATH**/ ?>