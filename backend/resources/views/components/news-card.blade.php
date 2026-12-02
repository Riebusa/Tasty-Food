@props(['berita'])

<article class="group flex flex-col overflow-hidden rounded-xl bg-white shadow-md ring-1 ring-black/5 transition duration-300 hover:-translate-y-1.5 hover:shadow-xl">
    <a href="{{ route('berita.show', $berita->slug) }}" class="block overflow-hidden">
        <img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}"
             class="h-44 w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
    </a>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="font-heading text-xl font-bold uppercase">{{ $berita->judul }}</h3>
        <p class="mt-3 line-clamp-4 text-sm leading-6">{{ $berita->ringkasan }}</p>

        <div class="mt-auto flex items-center justify-between pt-6 text-sm">
            <a href="{{ route('berita.show', $berita->slug) }}" class="text-brand-accent underline-offset-4 hover:underline">
                Baca selengkapnya
                <span aria-hidden="true" class="inline-block transition duration-300 group-hover:translate-x-1">&rarr;</span>
            </a>
            <x-share-menu :url="route('berita.show', $berita->slug)" :title="$berita->judul" />
        </div>
    </div>
</article>