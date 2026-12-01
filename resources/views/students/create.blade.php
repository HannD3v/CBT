<x-app-layout :title="'Tambah Siswa'" :activeMenu="'students'">
    <div class="flex flex-col gap-5">
        <div class="flex flex-col gap-1.5">
            <h1 class="text-2xl font-bold leading-8 text-neutral-800">Tambah Siswa</h1>
            <p class="text-sm leading-5 text-gray-500">Buat akun siswa baru dan tempatkan ke kelas yang sesuai.</p>
        </div>

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
            <form method="POST" action="{{ route('students.store') }}" class="w-full shrink-0 rounded-2xl bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200 lg:w-[640px]">
                @csrf
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <h2 class="text-base font-bold text-neutral-800">Informasi Siswa</h2>
                        <p class="text-xs font-normal text-gray-500">Kolom bertanda * wajib diisi sebelum menyimpan.</p>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="name" class="text-xs font-semibold text-neutral-800">Nama <span class="text-red-700">*</span></label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" autocomplete="name" class="h-11 w-full rounded-xl bg-white px-3.5 text-xs leading-5 text-neutral-800 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') outline outline-2 outline-offset-[-2px] outline-red-700 @else outline outline-1 outline-offset-[-1px] outline-slate-200 @enderror">
                        @error('name')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="username" class="text-xs font-semibold text-neutral-800">Username <span class="text-red-700">*</span></label>
                        <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="mkhnapi9090" autocomplete="username" class="h-11 w-full rounded-xl bg-white px-3.5 text-xs leading-5 text-neutral-800 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('username') outline outline-2 outline-offset-[-2px] outline-red-700 @else outline outline-1 outline-offset-[-1px] outline-slate-200 @enderror">
                        @error('username')
                            <p class="text-xs leading-4 text-red-700">{{ $message }}</p>
                        @else
                            <p class="text-xs leading-4 text-gray-500">Gunakan huruf kecil tanpa spasi agar mudah diingat.</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="class_id" class="text-xs font-semibold text-neutral-800">Kelas <span class="text-red-700">*</span></label>
                        <div class="relative">
                            <select id="class_id" name="class_id" class="h-11 w-full appearance-none rounded-xl bg-white px-3.5 pr-10 text-xs text-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('class_id') outline outline-2 outline-offset-[-2px] outline-red-700 @else outline outline-1 outline-offset-[-1px] outline-slate-200 @enderror">
                                <option value="">Pilih Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        @error('class_id')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-4">
                        <p class="text-xs font-normal text-gray-500">Periksa data sebelum menyimpan.</p>
                        <div class="flex items-start gap-2.5">
                            <a href="{{ route('students.index') }}" class="rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200 transition hover:bg-slate-50">Batal</a>
                            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <aside class="flex-1 rounded-2xl bg-indigo-100 p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white">
                            <svg class="h-4 w-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2v1.5a2 2 0 01-2 2h-1v4a2 2 0 01-4 0v-4H9a2 2 0 01-2-2V9a2 2 0 012-2h1V6a3 3 0 016 0v1z"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-neutral-800">Password default otomatis</h3>
                    </div>
                    <p class="text-xs leading-5 text-gray-500">Password default akan dibuat setelah akun disimpan dan hanya ditampilkan satu kali. Salin lalu berikan langsung kepada siswa.</p>
                    <div class="flex flex-col gap-[5px] rounded-xl bg-white p-3">
                        <p class="text-[10px] font-bold uppercase text-blue-600">Setelah berhasil disimpan</p>
                        <p class="text-xs font-semibold text-neutral-800">Password: ditampilkan satu kali</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
