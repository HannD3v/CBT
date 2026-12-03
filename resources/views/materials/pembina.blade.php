<x-app-layout :title="'Materi Pembelajaran'" :activeMenu="'materials'">
    <div class="flex flex-col gap-5">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <h1 class="text-2xl font-bold leading-8 text-neutral-800">Materi Pembelajaran</h1>
                <p class="text-sm leading-5 text-gray-500">Susun dan perbarui materi Bahasa Inggris untuk seluruh siswa.</p>
            </div>
            <a href="{{ route('materials.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"></path>
                </svg>
                + Tambah Materi
            </a>
        </div>

        {{-- Filter kategori materi via GET --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('materials.index') }}" class="w-52">
                <div class="relative">
                    <select name="category_id" onchange="this.form.submit()" class="h-10 w-full rounded-xl bg-white px-3 pr-9 text-xs font-medium text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"></path>
                        </svg>
                    </div>
                </div>
            </form>

            <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200 transition hover:bg-slate-50">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"></path>
                </svg>
                Kelola Kategori
            </a>
        </div>

        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-neutral-800">Daftar Materi</h2>
                <span class="rounded-[999px] bg-indigo-100 px-2.5 py-[5px] text-xs font-semibold text-blue-600">{{ $materials->total() }} materi</span>
            </div>

            <div class="overflow-hidden rounded-2xl bg-white shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b border-slate-200 bg-slate-50">
                            <tr>
                                <th class="w-80 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Judul</th>
                                <th class="w-44 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Kategori</th>
                                <th class="w-36 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Tanggal</th>
                                <th class="flex-1 px-4 py-3 text-left text-xs font-bold uppercase text-gray-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($materials as $material)
                                @php
                                    $badgeClasses = match ($material->category->name) {
                                        'Grammar' => 'bg-indigo-100 text-blue-600',
                                        'Writing' => 'bg-violet-100 text-violet-600',
                                        default => 'bg-slate-50 text-gray-500',
                                    };
                                @endphp
                                <tr class="min-h-14 border-b border-slate-200 last:border-0">
                                    <td class="px-4 py-2.5 text-xs font-semibold text-neutral-800">{{ $material->title }}</td>
                                    <td class="px-4 py-2.5">
                                        <span class="inline-flex rounded-[999px] px-2.5 py-[5px] text-xs font-semibold {{ $badgeClasses }}">{{ $material->category->name }}</span>
                                    </td>
                                    <td class="px-4 py-2.5 text-xs font-normal leading-4 text-neutral-800">{{ $material->created_at?->format('d M Y') }}</td>
                                    <td class="px-4 py-2.5">
                                        <div class="flex items-center gap-2.5">
                                            <a href="{{ route('materials.edit', $material) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Edit</a>
                                            <form method="POST" action="{{ route('materials.destroy', $material) }}" onsubmit="return confirm('Yakin hapus materi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-800">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">Belum ada materi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($materials->hasPages())
                    <div class="border-t border-slate-200 px-6 py-4">
                        {{ $materials->withQueryString()->links('pagination.tailwind-custom') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
