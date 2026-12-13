/* =====================================================
   Halaman 09 ("Mau yang manis?"): kue jatuh satu per satu dari atas
   dengan lembut, berputar sedikit, mendarat di sekitar posisi tumpukan,
   lalu gambar asli c768a.png muncul halus menimpa sebagai hasil akhir.
   Diputar saat bagian ini masuk layar; diputar ulang kalau keluar lalu masuk lagi.
   ===================================================== */
import { gsap } from 'gsap';

const GAP = 0.12;       // jeda antar kue (detik), makin kecil makin cepat berurutan
const DURATION = 0.9;   // lama satu kue jatuh (detik), makin kecil makin cepat
const SPIN = 18;        // kue sedikit berputar saat jatuh (derajat), 0 = tidak berputar
const SWAP = 0.35;      // lama pergantian ke gambar akhir (detik)

export function initSweet() {
    const pile = document.querySelector('[data-pile]');
    if (!pile || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const stage = pile.closest('[data-pile-stage]') || pile;
    const cookies = [...pile.querySelectorAll('[data-pile-cookie]')];
    const layer = pile.querySelector('[data-pile-cookies]');
    const final = pile.querySelector('[data-pile-final]');
    if (!cookies.length) return;

    const rest = (el) => parseFloat(el.dataset.rot) || 0;
    let tl = null;
    let played = false;

    // Kue mulai dari atas bingkai (di luar area yang terlihat), tepat di atas tempat mendaratnya
    function startOffsets() {
        gsap.set(cookies, { y: 0, transformOrigin: '50% 0%', rotation: (i, el) => rest(el) });
        const top = stage.getBoundingClientRect().top;
        return cookies.map((el) => -(el.firstElementChild.getBoundingClientRect().bottom - top + 30));
    }

    function reset() {
        if (tl) tl.kill();
        const ys = startOffsets();
        gsap.set(layer, { opacity: 1 });
        if (final) gsap.set(final, { opacity: 0 });
        cookies.forEach((el, i) => {
            gsap.set(el, { y: ys[i], rotation: rest(el) + (i % 2 ? SPIN : -SPIN), opacity: 0 });
        });
    }

    function play() {
        const ys = startOffsets();
        tl = gsap.timeline();
        cookies.forEach((el, i) => {
            tl.fromTo(
                el,
                { y: ys[i], rotation: rest(el) + (i % 2 ? SPIN : -SPIN), opacity: 0 },
                { y: 0, rotation: rest(el), opacity: 1, duration: DURATION, ease: 'power3.out' },
                i * GAP
            );
        });
        // Ujung animasi: gambar asli c768a.png muncul halus menimpa, lalu kue satuan disembunyikan
        if (final) {
            tl.to(final, { opacity: 1, duration: SWAP, ease: 'power1.inOut' }, '>-0.2');
            tl.set(layer, { opacity: 0 });
        }
    }

    reset();

    new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.intersectionRatio >= 0.35 && !played) {
                played = true;
                play();
            } else if (entry.intersectionRatio === 0 && played) {
                played = false;
                reset();
            }
        });
    }, { threshold: [0, 0.35] }).observe(stage);
}