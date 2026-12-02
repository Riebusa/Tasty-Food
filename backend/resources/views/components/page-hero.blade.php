@props(['title'])

<section class="relative h-[320px] overflow-hidden bg-brand-black text-white md:h-[470px]">
    <div data-parallax
         class="absolute inset-x-0 -top-32 bottom-0 bg-cover bg-center will-change-transform"
         style="background-image: url('{{ \App\Models\Pengaturan::heroBg() }}')"></div>
    <div class="absolute inset-0 bg-black/40"></div>

    <x-navbar theme="light" />

    <div class="container-site relative flex h-full items-center pt-16">
        <h1 class="animate-hero-in font-heading text-4xl font-extrabold uppercase md:text-6xl">{{ $title }}</h1>
    </div>
</section>