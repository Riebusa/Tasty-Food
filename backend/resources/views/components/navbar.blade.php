@props(['theme' => 'light'])

@php
    $menus = [
        ['label' => 'Home',    'route' => 'home'],
        ['label' => 'Tentang', 'route' => 'tentang'],
        ['label' => 'Berita',  'route' => 'berita'],
        ['label' => 'Galeri',  'route' => 'galeri'],
        ['label' => 'Kontak',  'route' => 'kontak'],
    ];

    // light: teks putih di atas gambar, menu di kanan (halaman dalam)
    // dark : teks gelap di atas background abu, menu di samping logo (Home)
    $textColor = $theme === 'light' ? 'text-white' : 'text-brand-black';
    $tataLetak = $theme === 'light' ? 'justify-between' : 'justify-between md:justify-start md:gap-16';
@endphp

<header data-scrolled="false"
        class="group fixed inset-x-0 top-0 z-30 transition-all duration-300 data-[scrolled=true]:bg-brand-black/90 data-[scrolled=true]:text-white data-[scrolled=true]:shadow-lg data-[scrolled=true]:backdrop-blur {{ $textColor }}">
    <div class="container-site relative flex items-center py-8 transition-all duration-300 group-data-[scrolled=true]:py-4 {{ $tataLetak }}">
        <a href="{{ route('home') }}" class="font-heading text-2xl font-bold uppercase tracking-wide transition hover:opacity-80">
            Tasty Food
        </a>

        <button id="menu-toggle" type="button" class="md:hidden" aria-label="Buka menu" aria-expanded="false">
            <x-heroicon-o-bars-3 class="size-7" />
        </button>

        <nav id="menu" class="absolute inset-x-0 top-full hidden bg-brand-black px-6 py-5 text-white md:static md:flex md:bg-transparent md:p-0 md:text-inherit">
            <ul class="flex flex-col gap-4 md:flex-row md:gap-10">
                @foreach ($menus as $menu)
                    @php $aktif = request()->routeIs($menu['route'].'*'); @endphp
                    <li>
                        <a href="{{ route($menu['route']) }}"
                           class="relative font-heading text-sm font-medium uppercase transition after:absolute after:-bottom-1.5 after:left-0 after:h-0.5 after:bg-current after:transition-all after:duration-300 {{ $aktif ? 'font-bold after:w-full' : 'after:w-0 hover:after:w-full' }}">
                            {{ $menu['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>