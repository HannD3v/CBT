<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JoyLish</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans antialiased">
    <div class="flex min-h-screen">
        <!-- Left Panel: Hero Branding -->
        <div class="hidden lg:flex lg:w-1/2 bg-[#3B82F6] relative overflow-hidden">
            <!-- Ornamen Background Circles -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <!-- Lingkaran Kanan Atas -->
                <div class="absolute -top-28 -right-20 w-[480px] h-[480px] rounded-full bg-white/[0.08]"></div>
                <div class="absolute -top-52 -right-44 w-[660px] h-[660px] rounded-full bg-white/[0.04]"></div>
                <!-- Lingkaran Kanan Tengah -->
                <div class="absolute top-1/4 -right-28 w-[380px] h-[380px] rounded-full bg-white/[0.05]"></div>
                <!-- Lingkaran Kanan Bawah -->
                <div class="absolute -bottom-32 -right-24 w-[520px] h-[520px] rounded-full bg-white/[0.08]"></div>
                <!-- Lingkaran Kiri Bawah -->
                <div class="absolute -bottom-44 -left-28 w-[580px] h-[580px] rounded-full bg-white/[0.06]"></div>
            </div>
            
            <div class="relative z-10 flex flex-col justify-between p-12 w-full">
                <!-- Logo & Brand -->
                <div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                            <span class="text-blue-500 text-sm font-bold">JL</span>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-white leading-tight">JoyLish</h2>
                            <p class="text-white/80 text-xs">Joyful English Platform</p>
                        </div>
                    </div>
                </div>

                <!-- Center Content -->
                <div class="max-w-md">
                    <h1 class="text-4xl font-extrabold text-white mb-5 leading-tight">
                        Your English workspace awaits.
                    </h1>
                    <p class="text-white/85 text-sm leading-relaxed">
                        Masuk dengan akun siswa ekskul kamu untuk mulai mengakses modul belajar, berkolaborasi dengan pembina, dan memantau kemajuan belajarmu hari ini.
                    </p>
                </div>

                <!-- Footer / Helper -->
                <div class="flex items-center gap-2 text-white/80 text-xs">
                    <svg class="w-4 h-4 text-white/90 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span>Kontak Pembina jika kamu lupa kredensial akun.</span>
                </div>
            </div>
        </div>

        <!-- Right Panel: Login Form -->
        <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-5 lg:p-20">
            <div class="w-full max-w-md flex flex-col justify-between min-h-[calc(100vh-10rem)]">
                <!-- Mobile Logo (visible only on mobile) -->
                <div class="lg:hidden mb-8 text-center">
                    <div class="inline-flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center">
                            <span class="text-white text-base font-bold">JL</span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900">JoyLish</h2>
                    </div>
                </div>

                <!-- Form Header -->
                <div class="mb-8">
                    <h2 class="text-3xl font-extrabold text-neutral-800 mb-2">Selamat Datang Kembali</h2>
                    <p class="text-sm text-gray-500">Silakan masuk untuk melanjutkan aktivitas belajarmu</p>
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Username Input -->
                    <div>
                        <label for="username" class="block text-xs font-semibold text-neutral-800 mb-2">Username</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </span>
                            <input 
                                type="text" 
                                id="username"
                                name="username" 
                                value="{{ old('username') }}"
                                class="w-full h-12 pl-12 pr-4 bg-slate-50 border border-slate-200 rounded-xl text-sm text-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                placeholder="username"
                                autofocus>
                        </div>
                        @error('username')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-neutral-800 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </span>
                            <input 
                                type="password" 
                                id="password"
                                name="password"
                                class="w-full h-12 pl-12 pr-12 bg-slate-50 border border-slate-200 rounded-xl text-sm text-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                placeholder="••••••••••••">
                            <button 
                                type="button" 
                                onclick="togglePassword()"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
                                <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        class="w-full h-12 bg-blue-500 hover:bg-blue-600 text-white text-sm font-bold rounded-xl transition-colors shadow-lg shadow-blue-500/30">
                        Masuk Sekarang
                    </button>
                </form>

                <!-- Footer Links -->
                <div class="mt-6 text-center">
                    <p class="text-xs font-medium text-blue-500 hover:text-blue-600 cursor-pointer">
                        Butuh bantuan masuk? Hubungi Administrator
                    </p>
                </div>

                <div class="flex items-center justify-center gap-1.5 text-xs text-gray-400 mt-8">
                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" stroke-width="2"></circle>
                        <path stroke-linecap="round" stroke-width="2" d="M12 16v-4m0-4h.01"></path>
                    </svg>
                    <span>JoyLish • SMK Wikrama Bogor</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        }
    </script>
</body>
</html>
