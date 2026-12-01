<x-app-layout :title="'Pengaturan'" :activeMenu="'settings'">
    <div class="flex flex-col gap-5">
        {{-- Page Heading --}}
        <div class="flex flex-col gap-1.5">
            <h1 class="text-2xl font-bold leading-8 text-neutral-800">Pengaturan</h1>
            <p class="text-sm leading-5 text-gray-500">
                @if(auth()->user()->role === 'pembina')
                    Lihat informasi akun Pembina dan perbarui password.
                @else
                    Lihat informasi akun kamu dan perbarui password.
                @endif
            </p>
        </div>

        @if(session('success'))
            <div class="flex items-center gap-2.5 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-xs font-medium text-green-800">
                <svg class="h-4 w-4 text-green-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Settings Layout --}}
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12 items-start">
            {{-- Profile Card (Read-only) --}}
            <div class="lg:col-span-5 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#e0ebff] text-blue-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <h2 class="text-base font-bold text-neutral-800">Profil {{ auth()->user()->role === 'pembina' ? 'Pembina' : 'Siswa' }}</h2>
                        <p class="text-[11px] text-gray-500">Informasi akun read-only</p>
                    </div>
                </div>

                <div class="flex flex-col gap-3.5 pt-1">
                    <div class="flex flex-col gap-1.5">
                        <span class="text-xs font-semibold text-neutral-800">Nama {{ auth()->user()->role === 'siswa' ? 'Pengguna' : '' }}</span>
                        <div class="flex h-11 items-center rounded-xl border border-slate-200 bg-[#f9fafd] px-3.5 text-xs font-medium text-neutral-800">
                            {{ auth()->user()->name }}
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <span class="text-xs font-semibold text-neutral-800">Username</span>
                        <div class="flex h-11 items-center rounded-xl border border-slate-200 bg-[#f9fafd] px-3.5 text-xs font-medium text-neutral-800">
                            {{ auth()->user()->username }}
                        </div>
                    </div>

                    @if(auth()->user()->role === 'pembina')
                        <div class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-neutral-800">Role</span>
                            <div class="flex h-11 items-center rounded-xl border border-slate-200 bg-[#f9fafd] px-3.5 text-xs font-medium text-neutral-800">
                                Pembina
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-neutral-800">Kelas</span>
                            <div class="flex h-11 items-center rounded-xl border border-slate-200 bg-[#f9fafd] px-3.5 text-xs font-medium text-neutral-800">
                                {{ auth()->user()->class?->name ?? 'Belum ditentukan' }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Change Password Card --}}
            <div class="lg:col-span-7 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)]">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#e0ebff] text-blue-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <h2 class="text-base font-bold text-neutral-800">Ubah Password</h2>
                        <p class="text-[11px] text-gray-500">Gunakan password yang kuat untuk menjaga keamanan akun.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('password.change') }}" class="flex flex-col gap-4 pt-1">
                    @csrf

                    {{-- Password Saat Ini --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="current_password" class="text-xs font-semibold text-neutral-800">Password Saat Ini</label>
                        <div class="relative">
                            <input id="current_password" type="password" name="current_password" required autocomplete="current-password" placeholder="Masukkan password saat ini" class="h-11 w-full rounded-xl border border-slate-200 bg-white px-3.5 pr-10 text-xs text-neutral-800 outline-none transition focus:ring-2 focus:ring-blue-500">
                            <button type="button" onclick="togglePassword('current_password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg class="h-4 w-4 eye-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="text-xs font-semibold text-neutral-800">Password Baru</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Masukkan password baru" class="h-11 w-full rounded-xl border border-slate-200 bg-white px-3.5 pr-10 text-xs text-neutral-800 outline-none transition focus:ring-2 focus:ring-blue-500">
                            <button type="button" onclick="togglePassword('password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg class="h-4 w-4 eye-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-[11px] text-gray-500">Password minimal 8 karakter dan tidak boleh sama dengan password lama.</p>
                        @error('password')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="flex flex-col gap-1.5">
                        <label for="password_confirmation" class="text-xs font-semibold text-neutral-800">Konfirmasi</label>
                        <div class="relative">
                            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Masukkan kembali password baru" class="h-11 w-full rounded-xl border border-slate-200 bg-white px-3.5 pr-10 text-xs text-neutral-800 outline-none transition focus:ring-2 focus:ring-blue-500">
                            <button type="button" onclick="togglePassword('password_confirmation', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg class="h-4 w-4 eye-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-[11px] text-gray-500">Konfirmasi password harus sama dengan password baru.</p>
                    </div>

                    {{-- Password Rules Checklist --}}
                    <div class="flex flex-col gap-2 rounded-xl bg-[#f9fafd] p-3 border border-slate-100">
                        <div class="flex items-center gap-2">
                            <svg class="h-3.5 w-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-[10.5px] text-gray-500">Minimal 8 karakter</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="h-3.5 w-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-[10.5px] text-gray-500">Konfirmasi harus sama</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="h-3.5 w-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-[10.5px] text-gray-500">Tidak boleh sama dengan password lama</span>
                        </div>
                    </div>

                    {{-- Action Button --}}
                    <div class="flex justify-end pt-1">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-500 px-5 h-10 text-xs font-bold text-white transition hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Simpan Password</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
        }
    </script>
</x-app-layout>
