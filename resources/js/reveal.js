/* =====================================================
   Animasi masuk di semua halaman: judul, teks, tombol, kartu, dan foto
   masuk satu per satu, dari kiri atau kanan sesuai posisinya di layar,
   saat discroll sampai ke layar.

   Otomatis, tidak perlu mengubah tiap halaman. Pengecualian:
   - Elemen animasi lain (piring terbang, kue berguling) dilewati.
   - Tambahkan  data-no-reveal  di elemen yang TIDAK mau dianimasikan.
   - Tambahkan  data-reveal="left | right | up"  di elemen yang mau dianimasikan
     utuh dengan arah tertentu.
   ===================================================== */
import { gsap } from 'gsap';

const DIST = 100;        // jarak geser awal (piksel)
const DURATION = 0.9;    // lama satu elemen masuk (detik)
const STAGGER = 0.09;    // jeda antar elemen yang muncul bersamaan (detik)
const MAX_DELAY = 0.6;   // jeda terlama (detik)

const SKIP = '[data-fly-from],[data-fly-to],[data-lookie],[data-no-reveal]';
const IGNORE_TAGS = new Set(['SCRIPT', 'STYLE', 'NOSCRIPT', 'TEMPLATE', 'BR', 'HR', 'SOURCE', 'LINK', 'META']);
const UNIT_TAGS = new Set(['H1', 'H2', 'H3', 'H4', 'H5', 'H6', 'P', 'A', 'BUTTON', 'IMG', 'FIGURE', 'FIGCAPTION', 'LI', 'LABEL', 'BLOCKQUOTE', 'ARTICLE', 'PICTURE', 'VIDEO', 'INPUT', 'SELECT', 'TEXTAREA']);

function isVisible(el) {
    return el.checkVisibility ? el.checkVisibility() : el.getClientRects().length > 0;
}

// Elemen yang aman digeser: bukan absolute/fixed dan tidak punya transform dari CSS
function isMovable(el) {
    const cs = getComputedStyle(el);
    return cs.position !== 'absolute' && cs.position !== 'fixed' && cs.transform === 'none';
}

// Kartu berlatar warna dan bersudut bulat dianimasikan utuh
function isCard(el) {
    const cs = getComputedStyle(el);
    const hasBg = cs.backgroundColor !== 'rgba(0, 0, 0, 0)' || cs.backgroundImage !== 'none';
    return hasBg && parseFloat(cs.borderTopLeftRadius) > 0;
}

function collect(parent, out) {
    for (const el of parent.children) {
        const tag = el.tagName.toUpperCase();
        if (IGNORE_TAGS.has(tag) || el.matches(SKIP)) continue;
        if (!isVisible(el)) continue;

        if (el.hasAttribute('data-reveal')) {
            out.push(el);
            continue;
        }
        if (el instanceof SVGElement) {
            if (isMovable(el)) out.push(el);
            continue;
        }

        const holdsSkipped = !!el.querySelector(SKIP);
        const isUnit = UNIT_TAGS.has(tag) || !el.children.length || isCard(el);

        if (isUnit && !holdsSkipped) {
            if (isMovable(el)) out.push(el);
        } else {
            collect(el, out);
        }
    }
}

export function initReveal() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    // Cegah muncul garis scroll ke samping saat elemen masih di luar layar
    document.documentElement.style.overflowX = 'clip';

    const blocks = new Set([...document.querySelectorAll('header, main section, footer')]);
    const items = [];

    blocks.forEach((block) => {
        const found = [];
        collect(block, found);
        let flip = 0;

        found.forEach((el) => {
            let from = el.dataset.reveal;
            if (!from) {
                const r = el.getBoundingClientRect();
                const ratio = (r.left + r.width / 2) / window.innerWidth;
                if (r.width < window.innerWidth * 0.7 && ratio < 0.42) from = 'left';
                else if (r.width < window.innerWidth * 0.7 && ratio > 0.58) from = 'right';
                else from = flip++ % 2 === 0 ? 'left' : 'right';
            }

            const vars = { opacity: 0 };
            if (from === 'left') vars.x = -DIST;
            else if (from === 'right') vars.x = DIST;
            else vars.y = DIST * 1.2;

            el.style.transition = 'none';   // cegah transisi CSS bentrok dengan GSAP
            gsap.set(el, vars);
            items.push(el);
        });
    });

    if (!items.length) return;

    const io = new IntersectionObserver((entries) => {
        const visible = entries
            .filter((e) => e.isIntersecting)
            .map((e) => e.target)
            .sort((a, b) => (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1));

        visible.forEach((el, i) => {
            io.unobserve(el);
            gsap.to(el, {
                x: 0,
                y: 0,
                opacity: 1,
                duration: DURATION,
                delay: Math.min(MAX_DELAY, i * STAGGER),
                ease: 'power3.out',
                onComplete: () => {
                    gsap.set(el, { clearProps: 'transform,opacity' });
                    el.style.transition = '';
                },
            });
        });
    }, { threshold: 0.12, rootMargin: '0px 150px -6% 150px' });

    items.forEach((el) => io.observe(el));
}