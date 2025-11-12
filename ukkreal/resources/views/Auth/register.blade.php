<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - Sistem Pengaduan SARPRAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .bg-gradient-register {
            background-image: url('{{ asset('images/maxresdefault.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
            border-color: #667eea;
            outline: none;
        }

        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .floating {
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-register flex items-center justify-center p-4 overflow-y-auto">
    <div class="relative w-full max-w-lg my-8 z-10">
        <!-- Main Card -->
        <div class="glass rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-8 py-6 text-center">
                <div
                    class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-plus text-white text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Buat Akun Baru</h1>
                <p class="text-white text-opacity-90">Daftar sebagai Pengguna - Sistem Pengaduan SARPRAS</p>
            </div>

            <!-- Form -->
            <div class="px-8 py-6 bg-white">
                <form id="registerForm" class="space-y-5" action="{{ route('register.post') }}" method="POST">
                    @csrf

                    <!-- Name Field -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-user text-purple-600 mr-2"></i>Nama Lengkap
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="w-full px-4 py-3 bg-gray-50 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('name') border-2 border-red-500 @else border border-gray-300 @enderror"
                            placeholder="Masukkan nama lengkap Anda" required minlength="3">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1"><i
                                    class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Username Field -->
                    <div class="space-y-2">
                        <label for="username" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-at text-purple-600 mr-2"></i>Username
                        </label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                            class="w-full px-4 py-3 bg-gray-50 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('username') border-2 border-red-500 @else border border-gray-300 @enderror"
                            placeholder="Masukkan username" required minlength="3">
                        @error('username')
                            <p class="text-red-500 text-sm mt-1"><i
                                    class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @else
                            <p class="text-xs text-gray-500 mt-1">Minimal 3 karakter, tanpa spasi</p>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-envelope text-purple-600 mr-2"></i>Alamat Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="w-full px-4 py-3 bg-gray-50 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('email') border-2 border-red-500 @else border border-gray-300 @enderror"
                            placeholder="Masukkan alamat email" required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1"><i
                                    class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-lock text-purple-600 mr-2"></i>Password
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password"
                                class="w-full px-4 py-3 pr-12 bg-gray-50 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('password') border-2 border-red-500 @else border border-gray-300 @enderror"
                                placeholder="Buat password" required minlength="8">
                            <button type="button" id="togglePassword"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-purple-600 transition duration-200">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1"><i
                                    class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @else
                            <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                        @enderror
                    </div>

                    <!-- Password Confirmation Field -->
                    <div class="space-y-2">
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-lock text-purple-600 mr-2"></i>Konfirmasi Password
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="w-full px-4 py-3 bg-gray-50 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 @error('password_confirmation') border-2 border-red-500 @else border border-gray-300 @enderror"
                            placeholder="Konfirmasi password" required minlength="8">
                        @error('password_confirmation')
                            <p class="text-red-500 text-sm mt-1"><i
                                    class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-3 rounded-lg transition duration-300 btn-hover shadow-lg mt-6">
                        <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                    </button>

                    <!-- Login Link -->
                    <div class="text-center mt-6 pt-6 border-t border-gray-200">
                        <p class="text-gray-600">
                            Sudah punya akun?
                            <a href="{{ route('login') }}"
                                class="text-purple-600 hover:text-purple-800 font-semibold hover:underline">
                                Masuk di sini
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div
            class="fixed top-4 right-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 max-w-md rounded shadow-lg z-50">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-500"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Please fix the following errors:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Messages -->
    @if (session('success'))
        <div
            class="fixed top-4 right-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 max-w-md rounded shadow-lg z-50">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <script>
        // Toggle password visibility
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const password = document.getElementById('password');
                    const eyeIcon = document.getElementById('eyeIcon');

                    if (password.type === 'password') {
                        password.type = 'text';
                        eyeIcon.classList.remove('fa-eye');
                        eyeIcon.classList.add('fa-eye-slash');
                    } else {
                        password.type = 'password';
                        eyeIcon.classList.remove('fa-eye-slash');
                        eyeIcon.classList.add('fa-eye');
                    }
                });
            }

            // Auto-hide success/error messages after 5 seconds
            setTimeout(function() {
                const messages = document.querySelectorAll('.fixed.top-4.right-4');
                messages.forEach(function(message) {
                    message.style.display = 'none';
                });
            }, 5000);

            // Form validation feedback
            const registerForm = document.getElementById('registerForm');
            if (registerForm) {
                registerForm.addEventListener('submit', function(e) {
                    const password = document.getElementById('password').value;
                    const confirmPassword = document.getElementById('password_confirmation').value;

                    if (password !== confirmPassword) {
                        e.preventDefault();
                        alert('Password and confirmation password do not match!');
                        return false;
                    }
                });
            }
        });
    </script>
</body>

</html>
