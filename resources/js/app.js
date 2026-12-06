import './bootstrap';

const qs = (selector, context = document) => context.querySelector(selector);
const qsa = (selector, context = document) => Array.from(context.querySelectorAll(selector));
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Sombra del encabezado al bajar */
function initHeader() {
    const header = qs('[data-header]');
    if (!header) return;

    const update = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    update();
    window.addEventListener('scroll', update, { passive: true });
}

/* Menú móvil */
function initMobileNav() {
    const toggle = qs('[data-nav-toggle]');
    const panel = qs('[data-nav-panel]');
    if (!toggle || !panel) return;

    const setOpen = (open) => {
        panel.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
        qs('[data-icon-open]', toggle)?.classList.toggle('hidden', open);
        qs('[data-icon-close]', toggle)?.classList.toggle('hidden', !open);
    };

    toggle.addEventListener('click', () => setOpen(panel.classList.contains('hidden')));
    qsa('a', panel).forEach((link) => link.addEventListener('click', () => setOpen(false)));
}

/* Aparición de elementos al hacer scroll */
function initReveal() {
    const items = qsa('[data-reveal]');
    if (!items.length) return;

    if (!('IntersectionObserver' in window) || reducedMotion) {
        items.forEach((item) => item.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    items.forEach((item) => observer.observe(item));
}

/* Carrusel del hero */
function initHero() {
    const hero = qs('[data-hero]');
    if (!hero) return;

    const slides = qsa('[data-hero-slide]', hero);
    const dots = qsa('[data-hero-dot]', hero);
    if (slides.length < 2) {
        slides[0]?.classList.add('is-active');
        return;
    }

    let current = 0;
    let timer = null;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-gold', i === current);
            dot.classList.toggle('w-8', i === current);
            dot.classList.toggle('bg-white/50', i !== current);
            dot.classList.toggle('w-3', i !== current);
        });
    };

    const start = () => {
        if (reducedMotion) return;
        stop();
        timer = setInterval(() => show(current + 1), 6500);
    };

    const stop = () => {
        if (timer) clearInterval(timer);
    };

    dots.forEach((dot, i) =>
        dot.addEventListener('click', () => {
            show(i);
            start();
        })
    );

    show(0);
    start();
}

/* Filtros de la galería */
function initGalleryFilter() {
    const buttons = qsa('[data-filter]');
    const items = qsa('[data-cat]');
    if (!buttons.length) return;

    const activeClasses = ['bg-brand-800', 'text-white', 'border-brand-800'];
    const idleClasses = ['bg-white', 'text-stone-700', 'border-stone-300'];

    buttons.forEach((button) =>
        button.addEventListener('click', () => {
            const filter = button.dataset.filter;

            buttons.forEach((other) => {
                const isActive = other === button;
                activeClasses.forEach((c) => other.classList.toggle(c, isActive));
                idleClasses.forEach((c) => other.classList.toggle(c, !isActive));
            });

            items.forEach((item) => {
                item.hidden = !(filter === 'all' || item.dataset.cat === filter);
            });
        })
    );
}

/* Visor de imágenes ampliadas */
function initLightbox() {
    const triggers = qsa('[data-lightbox]');
    if (!triggers.length) return;

    const box = document.createElement('div');
    box.className = 'fixed inset-0 z-[100] hidden items-center justify-center bg-black/90 p-4';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.innerHTML = `
        <button type="button" data-lb-close aria-label="Cerrar" class="absolute right-4 top-4 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/25">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <button type="button" data-lb-prev aria-label="Anterior" class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/25">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5l-7 7 7 7"/></svg>
        </button>
        <figure class="flex max-h-full max-w-5xl flex-col items-center">
            <img data-lb-image alt="" class="max-h-[80vh] w-auto max-w-full rounded-lg object-contain shadow-2xl">
            <figcaption data-lb-caption class="mt-3 text-center text-sm text-white/80"></figcaption>
        </figure>
        <button type="button" data-lb-next aria-label="Siguiente" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/25">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
    `;
    document.body.appendChild(box);

    const image = qs('[data-lb-image]', box);
    const caption = qs('[data-lb-caption]', box);
    let group = [];
    let index = 0;

    const render = () => {
        const item = group[index];
        image.src = item.href;
        image.alt = item.dataset.caption || '';
        caption.textContent = item.dataset.caption || '';
    };

    const open = (trigger) => {
        group = triggers.filter((t) => t.dataset.lightbox === trigger.dataset.lightbox && !t.closest('[hidden]'));
        index = Math.max(0, group.indexOf(trigger));
        render();
        box.classList.remove('hidden');
        box.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const close = () => {
        box.classList.add('hidden');
        box.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    const move = (step) => {
        index = (index + step + group.length) % group.length;
        render();
    };

    triggers.forEach((trigger) =>
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            open(trigger);
        })
    );

    qs('[data-lb-close]', box).addEventListener('click', close);
    qs('[data-lb-prev]', box).addEventListener('click', () => move(-1));
    qs('[data-lb-next]', box).addEventListener('click', () => move(1));
    box.addEventListener('click', (event) => {
        if (event.target === box) close();
    });

    document.addEventListener('keydown', (event) => {
        if (box.classList.contains('hidden')) return;
        if (event.key === 'Escape') close();
        if (event.key === 'ArrowLeft') move(-1);
        if (event.key === 'ArrowRight') move(1);
    });
}

/* Botones de categorías del menú */
function initMenuChips() {
    const chips = qsa('[data-menu-chip]');
    const sections = qsa('[data-menu-section]');
    if (!chips.length || !sections.length || !('IntersectionObserver' in window)) return;

    const activeClasses = ['bg-brand-800', 'text-white'];
    const idleClasses = ['bg-white', 'text-stone-700'];

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                chips.forEach((chip) => {
                    const isActive = chip.dataset.menuChip === entry.target.dataset.menuSection;
                    activeClasses.forEach((c) => chip.classList.toggle(c, isActive));
                    idleClasses.forEach((c) => chip.classList.toggle(c, !isActive));
                    if (isActive) chip.scrollIntoView({ block: 'nearest', inline: 'center' });
                });
            });
        },
        { rootMargin: '-30% 0px -60% 0px' }
    );

    chips.forEach((chip) =>
        chip.addEventListener('click', () => {
            const target = sections.find((section) => section.dataset.menuSection === chip.dataset.menuChip);
            if (target && target.tagName === 'DETAILS') target.open = true;
            target?.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
        })
    );

    sections.forEach((section) => observer.observe(section));
}

document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initMobileNav();
    initReveal();
    initHero();
    initGalleryFilter();
    initLightbox();
    initMenuChips();
});