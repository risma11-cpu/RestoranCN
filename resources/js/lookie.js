/* =====================================================
   Halaman 11 (Cookie Lookie): dua kue berguling dari kiri dan mendarat
   di tempatnya, lalu huruf "l" dan "kie" muncul sehingga terbaca "Lookie".
   Diputar saat bagian ini masuk layar; diputar ulang kalau keluar lalu masuk lagi.
   ===================================================== */
import { gsap } from 'gsap';

export function initLookie() {
    const stage = document.querySelector('[data-lookie]');
    if (!stage || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const cookies = [...stage.querySelectorAll('[data-lookie-cookie]')]; // urutan kiri -> kanan
    const letters = [...stage.querySelectorAll('[data-lookie-letter]')]; // "l" dan "kie"
    if (cookies.length < 2 || letters.length < 2) return; // foto gagal termuat: tampil biasa
    const [c1, c2] = cookies;
    const [l, kie] = letters;

    let tl = null;
    let played = false;

    // jarak tiap kue sampai tepi kiri layar, dan keliling untuk menghitung putaran
    function distances() {
        gsap.set(cookies, { x: 0, rotation: 0 });
        return cookies.map((el) => {
            const r = el.getBoundingClientRect();
            return { dist: r.right + 40, width: r.width };
        });
    }

    function startState() {
        const [d1, d2] = distances();
        return {
            c1: { x: -d1.dist, rotation: -(d1.dist / (Math.PI * d1.width)) * 360 },
            c2: { x: -d2.dist, rotation: -(d2.dist / (Math.PI * d2.width)) * 360 },
        };
    }

    function reset() {
        if (tl) tl.kill();
        const s = startState();
        gsap.set(c1, s.c1);
        gsap.set(c2, s.c2);
        gsap.set(letters, { opacity: 0, y: 40 });
    }

    function play() {
        const s = startState();
        const hop = { y: -14, duration: 0.16, yoyo: true, repeat: 1, ease: 'power2.out' };

        tl = gsap.timeline();
        // kue kanan berguling lebih dulu (supaya tidak saling tabrak), lalu kue kiri
        tl.fromTo(c2, s.c2, { x: 0, rotation: 0, duration: 1.5, ease: 'power2.out' }, 0)
            .to(c2, hop, 1.5)
            .to(kie, { opacity: 1, y: 0, duration: 0.5, ease: 'back.out(2)' }, 1.2)
            .fromTo(c1, s.c1, { x: 0, rotation: 0, duration: 1.5, ease: 'power2.out' }, 0.7)
            .to(c1, hop, 2.2)
            .to(l, { opacity: 1, y: 0, duration: 0.5, ease: 'back.out(2)' }, 1.9);
    }

    reset();

    new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.intersectionRatio >= 0.45 && !played) {
                played = true;
                play();
            } else if (entry.intersectionRatio === 0 && played) {
                played = false;
                reset();
            }
        });
    }, { threshold: [0, 0.45] }).observe(stage);
}