<x-app-layout :title="'Kelola Kategori'" :activeMenu="'materials'">
    <div class="flex flex-col gap-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">Kelola Kategori</h1>
                <p class="text-sm leading-5 text-gray-500">Atur kategori yang digunakan untuk mengelompokkan materi pembelajaran.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"></path>
                </svg>
                + Tambah Kategori
            </a>
        </div>

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
            <div class="flex-1">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-base font-bold text-neutral-800">Daftar Kategori</h2>
                    <span class="rounded-[999px] bg-indigo-100 px-2.5 py-[5px] text-xs font-semibold text-blue-600">{{ $categories->total() }} kategori</span>
                </div>

                <div class="overflow-hidden rounded-2xl bg-white shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b border-slate-200 bg-slate-50">
                                <tr>
                                    <th class="w-64 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Nama Kategori</th>
                                    <th class="w-44 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Jumlah Materi</th>
                                    <th class="flex-1 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $category)
                                    <tr class="min-h-14 border-b border-slate-200 last:border-0">
                                        <td class="px-4 py-2.5 text-xs font-semibold text-neutral-800">{{ $category->name }}</td>
                                        <td class="px-4 py-2.5 text-xs font-normal leading-4 text-neutral-800">{{ $category->materials_count }} materi</td>
                                        <td class="px-4 py-2.5">
                                            <div class="flex items-center gap-2.5">
                                                <a href="{{ route('categories.edit', $category) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Edit</a>
                                                @if($category->materials_count > 0)
                                                    <span class="text-xs font-semibold text-gray-500">Tidak dapat dihapus</span>
                                                @else
                                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Yakin hapus kategori ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-800">Hapus</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-10 text-center text-sm text-gray-500">Belum ada kategori.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($categories->hasPages())
                        <div class="border-t border-slate-200 px-6 py-4">
                            {{ $categories->links('pagination.tailwind-custom') }}
                        </div>
                    @endif
                </div>
            </div>

            <aside class="w-full shrink-0 rounded-2xl bg-white p-4 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200 lg:w-72">
                <h2 class="text-base font-bold text-neutral-800">Tambah / Edit Kategori</h2>

                <form method="POST" action="{{ isset($editingCategory) ? route('categories.update', $editingCategory) : route('categories.store') }}" class="mt-3.5 flex flex-col gap-3.5">
                    @csrf
                    @if(isset($editingCategory))
                        @method('PUT')
                    @endif

                    <div class="flex flex-col gap-1.5">
                        <label for="category_name" class="text-xs font-semibold text-neutral-800">Nama Kategori <span class="text-red-700">*</span></label>
                        <input id="category_name" type="text" name="name" value="{{ old('name', $editingCategory->name ?? '') }}" placeholder="Contoh: Conversation" class="h-11 w-full rounded-xl bg-white px-3.5 text-xs leading-5 text-neutral-800 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') outline outline-2 outline-offset-[-2px] outline-red-700 @else outline outline-1 outline-offset-[-1px] outline-slate-200 @enderror">
                        @error('name')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Kategori
                    </button>
                </form>

                <div class="mt-3.5 flex items-start gap-2 rounded-xl bg-amber-100 p-3">
                    <svg class="h-4 w-4 shrink-0 text-yellow-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path>
                    </svg>
                    <p class="flex-1 text-xs font-normal leading-4 text-gray-500">Kategori yang masih memiliki materi tidak dapat dihapus. Pindahkan materi terlebih dahulu.</p>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
