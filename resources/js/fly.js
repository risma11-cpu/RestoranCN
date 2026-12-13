/* =====================================================
   Efek "piring terbang" (seperti gelas terbang di Coffee & Co.)
   Hanya objeknya (piring, PNG tanpa latar) yang terbang, bukan foto persegi.
   Berangkat BERGANTIAN mengikuti scroll:

     1. crimson  : dari foto hero -> mendarat di kartu Crimson (grid halaman 03)
     2. emerald  : dari kartu Emerald (halaman 03) -> mendarat di halaman Emerald Roll
     3. golden   : mulai turun setelah Emerald mendarat -> mendarat di halaman Golden Crunch
     4. midnight : mulai turun setelah Golden mendarat -> mendarat di halaman Midnight Roll

   Scroll ke atas: piring naik lagi dengan urutan terbalik.
   Penanda di HTML:
     data-fly-from="nama"        foto asal (hero / kartu halaman 03)
     data-fly-to="nama"          foto tujuan (kartu Crimson / halaman chef), disembunyikan dan digantikan piring
     data-fly-plate="url.png"    gambar piring tanpa latar (diletakkan di foto tujuan)
   ===================================================== */
import { gsap } from 'gsap';

const KEYS = ['crimson', 'emerald', 'golden', 'midnight']; // urutan terbang

const DEPART = 0.6;   // piring pertama mulai terbang saat pusat foto asalnya mencapai 60% tinggi layar
const LAND = 0.5;     // piring dianggap mendarat saat pusat tujuannya mencapai 50% tinggi layar
const FILL = 0.96;    // seberapa penuh piring mengisi kotak (1 = sampai pinggir)
const TILT = -6;      // goyangan miring di tengah perjalanan (derajat), 0 = tanpa goyang
const SMOOTH = 0.6;   // kehalusan gerak mengikuti scroll (detik), makin besar makin "mengambang"

const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
const lerp = (a, b, t) => a + (b - a) * t;
const ease = (t) => (t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2);

// Posisi terhadap dokumen (bukan layar), supaya tidak berubah saat scroll
function rectDoc(el) {
    const r = el.getBoundingClientRect();
    return { x: r.left + window.scrollX, y: r.top + window.scrollY, w: r.width, h: r.height };
}

// Ukuran terbesar dengan rasio tertentu yang muat di dalam kotak
function fit(box, aspect) {
    let w = box.w * FILL;
    let h = w / aspect;
    if (h > box.h * FILL) {
        h = box.h * FILL;
        w = h * aspect;
    }
    return { w, h };
}

export function initFly() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const pairs = KEYS.map((key) => ({
        key,
        from: document.querySelector(`[data-fly-from="${key}"]`),
        to: document.querySelector(`[data-fly-to="${key}"]`),
        shown: { p: 0 },
    })).filter((pair) => pair.from && pair.to && pair.to.dataset.flyPlate);
    if (!pairs.length) return;

    const flight = document.createElement('div');
    flight.className = 'fly-flight';
    flight.setAttribute('aria-hidden', 'true');
    document.body.appendChild(flight);

    // Rentang scroll tiap piring: piring berikutnya mulai tepat saat piring sebelumnya mendarat
    function computeRanges() {
        const vh = window.innerHeight;
        let previousEnd = null;
        pairs.forEach((pair) => {
            if (!pair.ready) return;
            const a = rectDoc(pair.from);
            const b = rectDoc(pair.to);
            const end = b.y + b.h / 2 - vh * LAND;
            // piring pertama berangkat dari hero (paling cepat di posisi scroll paling atas)
            const start = previousEnd === null ? Math.max(0, a.y + a.h / 2 - vh * DEPART) : previousEnd;
            pair.s0 = start;
            pair.s1 = Math.max(end, start + 1);
            previousEnd = pair.s1;
        });
    }

    function progressNow(pair) {
        return clamp((window.scrollY - pair.s0) / (pair.s1 - pair.s0), 0, 1);
    }

    function render(pair) {
        const a = rectDoc(pair.from);
        const b = rectDoc(pair.to);
        if (!a.w || !b.w) return;

        const p = pair.shown.p;
        const e = ease(p);
        const start = fit(a, pair.aspect);
        const end = fit(b, pair.aspect);
        const w = lerp(start.w, end.w, e);
        const h = w / pair.aspect;
        const cx = lerp(a.x + a.w / 2, b.x + b.w / 2, e);
        const cy = lerp(a.y + a.h / 2, b.y + b.h / 2, p); // vertikal mengikuti scroll, sisanya lebih halus

        gsap.set(pair.flyer, {
            x: cx - w / 2,
            y: cy - h / 2,
            width: w,
            height: h,
            rotation: TILT * Math.sin(Math.PI * p),
            opacity: clamp(p / 0.08, 0, 1), // muncul pelan saat mulai terlepas dari kartu
            filter: `drop-shadow(0px ${18 * e}px ${26 * e}px rgba(0,0,0,${0.45 * e}))`,
        });

        // Foto di kartu menu memudar saat piringnya sudah terlepas, dan muncul lagi kalau di-scroll naik
        gsap.set(pair.from, { opacity: 1 - clamp(p / 0.12, 0, 1) });
    }

    let ticking = false;

    function update() {
        ticking = false;
        computeRanges();
        pairs.forEach((pair) => {
            if (!pair.ready) return;
            gsap.to(pair.shown, {
                p: progressNow(pair),
                duration: SMOOTH,
                ease: 'power3.out',
                overwrite: true,
                onUpdate: () => render(pair),
            });
        });
    }

    function onScroll() {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(update);
    }

    let listening = false;

    function activate(pair, img) {
        pair.ready = true;
        pair.aspect = img.naturalWidth / img.naturalHeight || 1;
        pair.to.setAttribute('data-fly-active', ''); // foto tujuan disembunyikan, digantikan piring
        computeRanges();
        pair.shown.p = progressNow(pair);
        gsap.set(pair.flyer, { transformOrigin: '50% 50%' });
        render(pair);

        if (!listening) {
            listening = true;
            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onScroll);
            if ('ResizeObserver' in window) {
                new ResizeObserver(onScroll).observe(document.body); // layout bergeser (mis. gambar selesai dimuat)
            }
        }
        onScroll();
    }

    pairs.forEach((pair) => {
        const flyer = document.createElement('div');
        flyer.className = 'fly-flyer';
        flyer.style.opacity = '0';
        const img = new Image();
        img.alt = '';
        img.decoding = 'async';
        img.src = pair.to.dataset.flyPlate;
        flyer.appendChild(img);
        flight.appendChild(flyer);
        pair.flyer = flyer;

        // Efek hanya aktif kalau gambar piringnya benar-benar termuat.
        // Kalau gagal (file tidak ada / nama salah), foto biasa tetap tampil utuh.
        const cancel = () => flyer.remove();
        if (img.decode) {
            img.decode().then(() => activate(pair, img), cancel);
        } else {
            img.onload = () => activate(pair, img);
            img.onerror = cancel;
        }
    });
}