import './bootstrap';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

/* ============ Toast kecil ============ */
let toastTimer;

function toast(pesan) {
    let el = $('#toast');

    if (!el) {
        el = document.createElement('div');
        el.id = 'toast';
        el.setAttribute('role', 'status');
        el.className =
            'pointer-events-none fixed bottom-6 left-1/2 z-[70] -translate-x-1/2 translate-y-4 rounded-full bg-black px-5 py-3 text-sm text-white opacity-0 shadow-lg transition duration-300';
        document.body.append(el);
    }

    el.textContent = pesan;
    requestAnimationFrame(() => el.classList.remove('opacity-0', 'translate-y-4'));

    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.add('opacity-0', 'translate-y-4'), 2200);
}

/* ============ Menu mobile ============ */
const header = $('header');
const menuToggle = $('#menu-toggle');
const menu = $('#menu');

function setMenu(open) {
    if (!menu || !menuToggle) return;
    menu.classList.toggle('hidden', !open);
    menuToggle.setAttribute('aria-expanded', String(open));
}

menuToggle?.addEventListener('click', () => setMenu(menu.classList.contains('hidden')));
$$('a', menu ?? document.createElement('div')).forEach((a) => a.addEventListener('click', () => setMenu(false)));

/* ============ Scroll: navbar, tombol ke atas, parallax ============ */
const toTop = $('#to-top');
const parallaxEls = $$('[data-parallax]');
let ticking = false;

function onScroll() {
    const y = window.scrollY;

    header?.setAttribute('data-scrolled', String(y > 60));
    toTop?.setAttribute('data-visible', String(y > 600));

    if (!reduceMotion && y < 900) {
        parallaxEls.forEach((el) => {
            el.style.transform = `translate3d(0, ${y * 0.25}px, 0)`;
        });
    }

    ticking = false;
}

window.addEventListener(
    'scroll',
    () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(onScroll);
        }
    },
    { passive: true },
);
onScroll();

toTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

/* ============ Muncul saat di-scroll ============ */
if (!reduceMotion && 'IntersectionObserver' in window) {
    const targets = [];

    const stagger = (parent) =>
        [...parent.children].forEach((el, i) => targets.push([el, Math.min(i * 90, 450)]));

    $$('section .container-site').forEach((container) => {
        if (container.closest('header')) return;

        if (container.classList.contains('grid')) {
            stagger(container);
            return;
        }

        [...container.children].forEach((child) => {
            if (child.classList.contains('grid') && child.tagName !== 'FORM') {
                stagger(child);
            } else {
                targets.push([child, 0]);
            }
        });
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                const el = entry.target;
                const delay = parseInt(el.style.getPropertyValue('--reveal-delay'), 10) || 0;

                el.classList.add('is-visible');
                observer.unobserve(el);

                // Setelah animasi selesai, lepas atribut agar efek hover bisa bekerja normal
                setTimeout(() => {
                    el.removeAttribute('data-reveal');
                    el.classList.remove('is-visible');
                    el.style.removeProperty('--reveal-delay');
                }, 1000 + delay);
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -40px 0px' },
    );

    const batasLayar = window.innerHeight * 0.9;

    targets.forEach(([el, delay]) => {
        // Elemen yang sudah terlihat saat halaman dibuka tidak perlu dianimasikan
        if (el.getBoundingClientRect().top < batasLayar) return;

        el.setAttribute('data-reveal', '');
        el.style.setProperty('--reveal-delay', `${delay}ms`);
        observer.observe(el);
    });
}

/* ============ Slider galeri ============ */
$$('[data-slider]').forEach((root) => {
    const track = $('[data-slider-track]', root);
    if (!track) return;

    const slides = [...track.children];

    const index = () => Math.round(track.scrollLeft / track.clientWidth);

    const goTo = (i) => track.scrollTo({ left: i * track.clientWidth, behavior: 'smooth' });

    const go = (arah) => {
        const max = track.scrollWidth - track.clientWidth;
        const tujuan = track.scrollLeft + arah * track.clientWidth;

        track.scrollTo({
            left: tujuan < 0 ? max : tujuan > max + 1 ? 0 : tujuan, // berputar di ujung
            behavior: 'smooth',
        });
    };

    $('[data-slider-prev]', root)?.addEventListener('click', () => go(-1));
    $('[data-slider-next]', root)?.addEventListener('click', () => go(1));

    // Titik indikator
    const dots = document.createElement('div');
    dots.className = 'pointer-events-none absolute inset-x-0 bottom-4 flex justify-center gap-2';

    slides.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', `Foto ${i + 1}`);
        dot.className =
            'pointer-events-auto h-2 w-2 rounded-full bg-white/60 transition-all duration-300 data-[active=true]:w-6 data-[active=true]:bg-white';
        dot.addEventListener('click', () => goTo(i));
        dots.append(dot);
    });

    if (slides.length > 1) root.append(dots);

    const updateDots = () => {
        const aktif = index();
        [...dots.children].forEach((dot, i) => (dot.dataset.active = String(i === aktif)));
    };

    track.addEventListener('scroll', () => requestAnimationFrame(updateDots), { passive: true });
    updateDots();

    // Putar otomatis; berhenti saat disentuh/difokuskan atau tab tidak aktif
    let timer;
    const stop = () => clearInterval(timer);
    const start = () => {
        if (reduceMotion || slides.length < 2) return;
        stop();
        timer = setInterval(() => go(1), 5000);
    };

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    start();
});

/* ============ Deretan menu di Home: panah + geser ============ */
$$('[data-carousel]').forEach((root) => {
    const track = $('[data-carousel-track]', root);
    const prev = $('[data-carousel-prev]', root);
    const next = $('[data-carousel-next]', root);

    if (!track) return;

    const perilaku = reduceMotion ? 'auto' : 'smooth';

    // Lebar satu kartu + jarak antarkartu
    const langkah = () => {
        const kartu = track.firstElementChild;
        if (!kartu) return track.clientWidth;

        const jarak = parseFloat(getComputedStyle(track).columnGap) || 0;

        return kartu.getBoundingClientRect().width + jarak;
    };

    // Banyak kartu yang digeser per klik panah (minimal 1)
    const perKlik = () => Math.max(1, Math.round(track.clientWidth / langkah()) - 1);

    // Tampilkan panah hanya jika ada kartu yang tersembunyi; matikan di ujung
    const perbarui = () => {
        const sisa = track.scrollWidth - track.clientWidth;
        const adaSisa = sisa > 2;

        [prev, next].forEach((tombol) => {
            if (tombol) tombol.dataset.show = String(adaSisa);
        });

        if (prev) prev.disabled = track.scrollLeft <= 1;
        if (next) next.disabled = track.scrollLeft >= sisa - 1;
    };

    prev?.addEventListener('click', () => track.scrollBy({ left: -langkah() * perKlik(), behavior: perilaku }));
    next?.addEventListener('click', () => track.scrollBy({ left: langkah() * perKlik(), behavior: perilaku }));

    track.addEventListener('scroll', () => requestAnimationFrame(perbarui), { passive: true });
    window.addEventListener('resize', perbarui);
    window.addEventListener('load', perbarui);
    perbarui();

    // Geser dengan menahan klik mouse (di layar sentuh sudah bisa di-swipe)
    let menahan = false;
    let mulaiX = 0;
    let mulaiScroll = 0;

    track.addEventListener('pointerdown', (e) => {
        if (e.pointerType !== 'mouse') return;

        menahan = true;
        mulaiX = e.clientX;
        mulaiScroll = track.scrollLeft;
        track.classList.replace('cursor-grab', 'cursor-grabbing');
        track.style.scrollSnapType = 'none';
    });

    window.addEventListener('pointermove', (e) => {
        if (!menahan) return;

        track.scrollTo({ left: mulaiScroll - (e.clientX - mulaiX), behavior: 'instant' });
    });

    window.addEventListener('pointerup', () => {
        if (!menahan) return;

        menahan = false;
        track.classList.replace('cursor-grabbing', 'cursor-grab');
        track.style.scrollSnapType = '';
    });
});

/* ============ Lightbox foto galeri ============ */
const fotoGrid = $$('img.aspect-square');
const fotoSlider = $$('[data-slider-track] img');

if (fotoGrid.length || fotoSlider.length) {
    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 z-[60] hidden items-center justify-center bg-black/90 p-4';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.innerHTML = `
        <button type="button" data-lb-close aria-label="Tutup"
                class="absolute right-4 top-4 grid size-11 place-items-center rounded-full bg-white/10 text-3xl leading-none text-white transition hover:bg-white/25">&times;</button>
        <button type="button" data-lb-prev aria-label="Sebelumnya"
                class="absolute left-3 top-1/2 grid size-12 -translate-y-1/2 place-items-center rounded-full bg-white/10 text-4xl leading-none text-white transition hover:bg-white/25 md:left-6">&#8249;</button>
        <button type="button" data-lb-next aria-label="Berikutnya"
                class="absolute right-3 top-1/2 grid size-12 -translate-y-1/2 place-items-center rounded-full bg-white/10 text-4xl leading-none text-white transition hover:bg-white/25 md:right-6">&#8250;</button>
        <img data-lb-img alt="" class="max-h-[85vh] max-w-full rounded-xl object-contain shadow-2xl">
        <p data-lb-count class="absolute bottom-4 left-1/2 -translate-x-1/2 text-sm text-white/80"></p>
    `;
    document.body.append(overlay);

    const lbImg = $('[data-lb-img]', overlay);
    const lbCount = $('[data-lb-count]', overlay);
    const lbPrev = $('[data-lb-prev]', overlay);
    const lbNext = $('[data-lb-next]', overlay);

    let group = [];
    let current = 0;
    let terakhirFokus = null;

    const show = (i) => {
        current = (i + group.length) % group.length;
        const el = group[current];

        lbImg.src = el.currentSrc || el.src;
        lbImg.alt = el.alt || '';
        lbCount.textContent = group.length > 1 ? `${current + 1} / ${group.length}` : '';
    };

    const isOpen = () => !overlay.classList.contains('hidden');

    const open = (list, i) => {
        group = list;
        terakhirFokus = document.activeElement;
        overlay.classList.replace('hidden', 'flex');
        document.body.style.overflow = 'hidden';
        lbPrev.classList.toggle('hidden', list.length < 2);
        lbNext.classList.toggle('hidden', list.length < 2);
        show(i);
        $('[data-lb-close]', overlay).focus();
    };

    const close = () => {
        overlay.classList.replace('flex', 'hidden');
        document.body.style.overflow = '';
        lbImg.removeAttribute('src');
        terakhirFokus?.focus?.();
    };

    [fotoGrid, fotoSlider].forEach((list) =>
        list.forEach((el, i) => {
            el.classList.add('cursor-zoom-in');
            el.addEventListener('click', () => open(list, i));
        }),
    );

    lbPrev.addEventListener('click', () => show(current - 1));
    lbNext.addEventListener('click', () => show(current + 1));
    $('[data-lb-close]', overlay).addEventListener('click', close);
    overlay.addEventListener('click', (e) => e.target === overlay && close());

    document.addEventListener('keydown', (e) => {
        if (!isOpen()) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') show(current - 1);
        if (e.key === 'ArrowRight') show(current + 1);
    });

    let mulaiTouchX = 0;
    overlay.addEventListener('touchstart', (e) => (mulaiTouchX = e.changedTouches[0].clientX), { passive: true });
    overlay.addEventListener('touchend', (e) => {
        const selisih = e.changedTouches[0].clientX - mulaiTouchX;
        if (Math.abs(selisih) > 50) show(current + (selisih < 0 ? 1 : -1));
    });
}

/* ============ Menu bagikan di kartu berita ============ */
function tutupSemuaMenuBagikan() {
    $$('[data-share-menu]').forEach((m) => {
        m.classList.add('hidden');
        $('[data-share-toggle]', m.parentElement)?.setAttribute('aria-expanded', 'false');
    });
}

async function salinTeks(teks) {
    try {
        await navigator.clipboard.writeText(teks);
    } catch {
        const area = document.createElement('textarea');
        area.value = teks;
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.append(area);
        area.select();
        document.execCommand('copy');
        area.remove();
    }
}

document.addEventListener('click', async (e) => {
    const tombol = e.target.closest('[data-share-toggle]');

    if (tombol) {
        const popup = $('[data-share-menu]', tombol.parentElement);
        const akanBuka = popup.classList.contains('hidden');

        tutupSemuaMenuBagikan();

        if (akanBuka) {
            popup.classList.remove('hidden');
            tombol.setAttribute('aria-expanded', 'true');
        }

        return;
    }

    const salin = e.target.closest('[data-copy]');

    if (salin) {
        await salinTeks(salin.dataset.copy);
        tutupSemuaMenuBagikan();
        toast('Tautan berhasil disalin');

        return;
    }

    if (!e.target.closest('[data-share-menu]')) tutupSemuaMenuBagikan();
});

document.addEventListener('keydown', (e) => e.key === 'Escape' && tutupSemuaMenuBagikan());

/* ============ Form kontak ============ */
$$('form[action$="/kontak"]').forEach((form) => {
    form.addEventListener('submit', () => {
        const tombol = $('[type="submit"]', form);
        if (!tombol) return;

        tombol.disabled = true;
        tombol.textContent = 'Mengirim...';
        tombol.classList.add('opacity-70', 'cursor-wait');
    });
});

// Setelah kirim: gulir ke pesan sukses atau ke kolom pertama yang salah
($('.bg-green-100') ?? $('.text-red-600'))?.scrollIntoView({ behavior: 'smooth', block: 'center' });