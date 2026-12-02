@props(['url', 'title'])

<div class="relative">
    <button type="button" data-share-toggle aria-label="Bagikan berita" aria-expanded="false"
            class="rounded-full p-1 text-neutral-400 transition hover:bg-neutral-100 hover:text-black">
        <x-heroicon-s-ellipsis-horizontal class="size-5" />
    </button>

    <div data-share-menu class="absolute bottom-full right-0 z-20 mb-2 hidden w-48 rounded-xl bg-white p-1 text-sm shadow-xl ring-1 ring-black/10">
        <button type="button" data-copy="{{ $url }}" class="block w-full rounded-lg px-3 py-2 text-left transition hover:bg-neutral-100">
            Salin tautan
        </button>
        <a href="https://wa.me/?text={{ urlencode($title.' '.$url) }}" target="_blank" rel="noopener"
           class="block rounded-lg px-3 py-2 transition hover:bg-neutral-100">
            Bagikan ke WhatsApp
        </a>
    </div>
</div>