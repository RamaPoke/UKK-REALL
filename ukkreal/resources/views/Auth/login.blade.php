<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - UKK REALL System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .bg-gradient-custom {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
        }

        .bg-image-overlay {
            position: relative;
            background-image: url('{{ asset('images/maxresdefault.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .bg-image-overlay::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .bg-image-overlay>* {
            position: relative;
            z-index: 2;
        }

        .glass {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.5);
            border-color: #4299e1;
        }

        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .floating-animation {
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }
    </style>
</head>

<body class="min-h-screen bg-image-overlay flex items-center justify-center p-4">

    <div class="relative w-full max-w-md" style="z-index: 10;">
        <!-- Main Card -->
        <div class="glass rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="px-8 py-8 text-center bg-gradient-to-br from-indigo-600 to-purple-700">
                <div
                    class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-xl">
                    <i class="fas fa-school text-white text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">SMKN 1
                    BANTUL</h1>
                <p class="text-white text-opacity-90 font-medium" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">
                    Sistem Pengaduan Sarana Prasarana</p>
            </div>

            <!-- Form -->
            <div class="px-8 pb-8">
                <form id="loginForm" class="space-y-5" action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label for="email" class="text-gray-700 text-sm font-medium">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="w-full pl-10 pr-4 py-3 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 transition duration-300 @error('email') border-red-500 @enderror"
                                placeholder="Enter your email" required>
                        </div>
                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label for="password" class="text-gray-700 text-sm font-medium">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="password" name="password"
                                class="w-full pl-10 pr-12 py-3 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 transition duration-300 @error('password') border-red-500 @enderror"
                                placeholder="Enter your password" required>
                            <button type="button" id="togglePassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-700 transition duration-200">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember"
                                class="w-4 h-4 text-indigo-600 bg-white rounded border-gray-300 focus:ring-indigo-500 focus:ring-2">
                            <span class="ml-2 text-sm text-gray-700">Remember me</span>
                        </label>
                    </div>

                    <!-- Error Message -->
                    @if (session('error'))
                        <div class="bg-red-50 border border-red-300 rounded-lg p-3">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-600 mr-2"></i>
                                <span class="text-red-800 text-sm">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Success Message -->
                    @if (session('success'))
                        <div class="bg-green-50 border border-green-300 rounded-lg p-3">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                <span class="text-green-800 text-sm">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold py-3 px-4 rounded-lg btn-hover transition duration-300 flex items-center justify-center space-x-2 shadow-lg">
                        <span>Sign In</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                </form>
            </div>

            <!-- Footer -->
            <div class="bg-gray-100 px-8 py-4 text-center border-t border-gray-200">
                <p class="text-gray-700 text-sm">
                    Don't have an account?
                    <a href="{{ route('register') }}"
                        class="text-indigo-600 font-bold hover:text-indigo-800 hover:underline transition duration-200">
                        Sign up here
                    </a>
                </p>
            </div>
        </div>

        <!-- Additional Links -->
        <div class="text-center mt-6">
            <a href="{{ url('/') }}"
                class="text-white text-opacity-70 hover:text-white transition duration-200 flex items-center justify-center space-x-2">
                <i class="fas fa-home"></i>
                <span>Back to Home</span>
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle Password Visibility
            document.getElementById('togglePassword').addEventListener('click', function(e) {
                e.preventDefault();
                const passwordField = document.getElementById('password');
                const eyeIcon = document.getElementById('eyeIcon');

                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    eyeIcon.classList.remove('fa-eye');
                    eyeIcon.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = 'password';
                    eyeIcon.classList.remove('fa-eye-slash');
                    eyeIcon.classList.add('fa-eye');
                }
            });
        });
    </script>
</body>

</html>
