@php
    $isEditing = isset($material);
    $selectedCategoryId = (string) old('category_id', request('category_id', $material->category_id ?? ''));
@endphp

<div class="flex flex-col gap-5">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <h1 class="text-2xl font-bold leading-8 text-neutral-800">{{ $isEditing ? 'Edit Materi' : 'Tambah Materi' }}</h1>
            <p class="text-sm leading-5 text-gray-500">Lengkapi informasi dan konten materi. Kolom bertanda * wajib diisi.</p>
        </div>
    </div>

    <form method="POST" action="{{ $isEditing ? route('materials.update', $material) : route('materials.store') }}" class="flex flex-col gap-4 rounded-2xl bg-white p-5 shadow-[0px_3px_12px_0px_rgba(16,24,40,0.06)] outline outline-1 outline-offset-[-1px] outline-slate-200">
        @csrf
        @if($isEditing)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="title" class="text-xs font-semibold text-neutral-800">Judul <span class="text-red-700">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title', $material->title ?? '') }}" placeholder="Understanding Simple Past Tense" class="h-11 w-full rounded-xl bg-white px-3.5 text-xs leading-5 text-neutral-800 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') outline outline-2 outline-offset-[-2px] outline-red-700 @else outline outline-1 outline-offset-[-1px] outline-slate-200 @enderror">
                @error('title')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-1 flex-col gap-1.5">
                <label for="category_id" class="text-xs font-semibold text-neutral-800">Kategori <span class="text-red-700">*</span></label>
                <div class="relative">
                    <select id="category_id" name="category_id" class="h-11 w-full appearance-none rounded-xl bg-white px-3.5 pr-9 text-xs leading-5 text-neutral-800 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('category_id') outline outline-2 outline-offset-[-2px] outline-red-700 @else outline outline-1 outline-offset-[-1px] outline-slate-200 @enderror">
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected($selectedCategoryId === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-500">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"></path>
                        </svg>
                    </div>
                </div>
                @error('category_id')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
                <p class="text-xs font-normal leading-4 text-gray-500">Pilih kategori materi yang sesuai.</p>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="button" onclick="document.getElementById('category-dialog').showModal()" class="inline-flex items-center gap-2 rounded-xl bg-indigo-100 px-4 py-2.5 text-xs font-bold text-blue-600 outline outline-1 outline-offset-[-1px] outline-indigo-100 transition hover:bg-indigo-200">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"></path>
                </svg>
                + Tambah kategori baru
            </button>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="content" class="text-xs font-semibold text-neutral-800">Konten <span class="text-red-700">*</span></label>
            <div class="flex h-96 flex-col overflow-hidden rounded-xl bg-white outline outline-1 outline-offset-[-1px] outline-slate-200 @error('content') outline-red-700 @enderror">
                <div class="flex h-11 shrink-0 items-center gap-1.5 border-b border-slate-200 bg-slate-50 px-3">
                    <button type="button" data-command="bold" title="Tebal" class="flex h-7 w-7 items-center justify-center rounded-md bg-indigo-100 text-xs font-bold text-blue-500">B</button>
                    <button type="button" data-command="italic" title="Miring" class="flex h-7 w-7 items-center justify-center rounded-md bg-white text-xs italic text-gray-500">I</button>
                    <button type="button" data-command="underline" title="Garis bawah" class="flex h-7 w-7 items-center justify-center rounded-md bg-white text-xs underline text-gray-500">U</button>
                    <button type="button" data-command="insertUnorderedList" title="Daftar" class="flex h-7 w-7 items-center justify-center rounded-md bg-white text-xs text-gray-500">≡</button>
                    <button type="button" data-command="createLink" title="Tautan" class="flex h-7 w-7 items-center justify-center rounded-md bg-white text-xs text-gray-500">↗</button>
                    <button type="button" data-command="removeFormat" title="Hapus format" class="flex h-7 w-7 items-center justify-center rounded-md bg-white text-xs text-gray-500">⌫</button>
                    <select id="content-format" title="Format paragraf" class="ml-1 h-7 rounded-md bg-white px-2.5 text-xs text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200">
                        <option value="p">Paragraf</option>
                        <option value="h1">Judul 1</option>
                        <option value="h2">Judul 2</option>
                    </select>
                </div>
                <textarea id="content" name="content" rows="10" placeholder="Tulis konten materi di sini..." class="flex-1 resize-none bg-white p-4 text-xs leading-5 text-neutral-800 placeholder:text-gray-500 focus:outline-none">{{ old('content', $material->content ?? '') }}</textarea>
            </div>
            @error('content')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-wrap justify-end gap-2.5">
            <a href="{{ route('materials.index') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200 transition hover:bg-slate-50">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500 transition hover:bg-blue-600">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                Simpan
            </button>
        </div>
    </form>
</div>

<dialog id="category-dialog" class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl outline outline-1 outline-offset-[-1px] outline-slate-200 backdrop:bg-slate-900/40">
    <form method="POST" action="{{ route('categories.store') }}" class="flex flex-col gap-3.5">
        @csrf
        <input type="hidden" name="redirect_to" value="{{ url()->current() }}">
        <h2 class="text-base font-bold text-neutral-800">Tambah kategori baru</h2>
        <p class="text-xs leading-4 text-gray-500">Kategori baru akan langsung tersedia pada form ini.</p>
        <div class="flex flex-col gap-1.5">
            <label for="new_category_name" class="text-xs font-semibold text-neutral-800">Nama Kategori <span class="text-red-700">*</span></label>
            <input id="new_category_name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Conversation" class="h-11 w-full rounded-xl bg-white px-3.5 text-xs text-neutral-800 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 outline outline-1 outline-offset-[-1px] outline-slate-200">
            @error('name')<p class="text-xs leading-4 text-red-700">{{ $message }}</p>@enderror
        </div>
        <div class="flex justify-end gap-2.5">
            <button type="button" onclick="document.getElementById('category-dialog').close()" class="rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-neutral-800 outline outline-1 outline-offset-[-1px] outline-slate-200">Batal</button>
            <button type="submit" class="rounded-xl bg-blue-500 px-4 py-2.5 text-xs font-bold text-white outline outline-1 outline-offset-[-1px] outline-blue-500">Simpan Kategori</button>
        </div>
    </form>
</dialog>

<script>
    document.querySelectorAll('[data-command]').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('content').focus();
            document.execCommand(button.dataset.command, false, null);
        });
    });

    document.getElementById('content-format').addEventListener('change', function (event) {
        document.getElementById('content').focus();
        document.execCommand('formatBlock', false, event.target.value);
    });
</script>
