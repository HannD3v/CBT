{{-- @props mendefinisikan atribut yang bisa dikirim ke komponen <x-app-layout> beserta nilai defaultnya --}}
@props(['title' => null, 'activeMenu' => 'dashboard'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Operator ?? (null coalescing): pakai judul default jika $title bernilai null --}}
    <title>{{ $title ?? 'JoyLish - Joyful English Platform' }}</title>
    {{-- @vite memuat file CSS Tailwind dan JS hasil build Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased">
    <div class="min-h-screen">
        {{-- Tanda : sebelum activeMenu (:activeMenu) artinya mengirim variabel PHP, bukan teks biasa --}}
        <x-sidebar :activeMenu="$activeMenu" />
        
        <div class="ml-60 min-h-screen">
            <x-navbar />
            <main class="p-8">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">
                        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                {{-- {{ $slot }} tempat isi halaman utama disisipkan ke dalam layout --}}
                {{ $slot }}
                            </main>
        </div>
    </div>
</body>
</html>
