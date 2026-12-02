<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' | ' : '' }}Tasty Food</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Penanda JS aktif: animasi muncul-saat-scroll hanya berlaku jika JS berjalan --}}
    <script>document.documentElement.classList.add('js')</script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-brand-black antialiased">
    {{ $slot }}

    <x-footer />

    <button id="to-top" type="button" aria-label="Kembali ke atas" data-visible="false"
            class="pointer-events-none fixed bottom-6 right-6 z-40 grid size-12 translate-y-4 place-items-center rounded-full bg-black text-white opacity-0 shadow-lg transition duration-300 hover:bg-neutral-800 data-[visible=true]:pointer-events-auto data-[visible=true]:translate-y-0 data-[visible=true]:opacity-100">
        <x-heroicon-s-chevron-up class="size-5" />
    </button>
</body>
</html>