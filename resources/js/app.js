import './bootstrap';
import { gsap } from 'gsap';
import { ScrollToPlugin } from 'gsap/ScrollToPlugin';
import { initFly } from './fly';
import { initLookie } from './lookie';
import { initReveal } from './reveal';
import { initLoginPrompt } from './login-prompt';

gsap.registerPlugin(ScrollToPlugin);

/* ---------- Pilihan kotak (04 / 06 / 12) ----------
   Satu nilai dipakai bersama: tombol "Pilihan kotak", radio "Pilih ukuran kotak",
   kotak angka, dan teks "Isi ... cookie" di langkah 2. */
function setBox(value) {
    document.querySelectorAll('[data-box-button]').forEach((el) => {
        el.setAttribute('aria-pressed', String(el.dataset.boxButton === value));
    });
    document.querySelectorAll('input[name="kotak"]').forEach((el) => {
        el.checked = el.value === value;
    });
    document.querySelectorAll('[data-box-tile]').forEach((el) => {
        el.dataset.active = String(el.dataset.boxTile === value);
    });
    document.querySelectorAll('[data-box-count]').forEach((el) => {
        el.textContent = parseInt(value, 10) + ' cookie';
    });
}

document.querySelectorAll('[data-box-button]').forEach((el) => {
    el.addEventListener('click', () => setBox(el.dataset.boxButton));
});
document.querySelectorAll('input[name="kotak"]').forEach((el) => {
    el.addEventListener('change', () => setBox(el.value));
});

/* ---------- Cadangan jika foto tidak ditemukan ---------- */
const fallbackClass = 'grid place-items-center bg-[#eadfc9] p-4 text-center text-sm text-[#35201d]';

function photoFailed(img) {
    if (!img.isConnected || img.dataset.failed) return;
    const box = document.createElement('div');
    box.className = `${img.className} ${fallbackClass}`;
    box.textContent = `Foto ${img.alt} tidak tersedia`;
    img.dataset.failed = '1';
    img.replaceWith(box);
}

document.addEventListener('error', (e) => {
    if (e.target instanceof HTMLImageElement && e.target.hasAttribute('data-photo')) {
        photoFailed(e.target);
    }
}, true);

document.querySelectorAll('img[data-photo]').forEach((img) => {
    if (img.complete && img.naturalWidth === 0) photoFailed(img);
});

/* ---------- GSAP: turun halus ke halaman tujuan ----------
   Semua link #anchor (menu atas, sorotan menu, kartu menu, dll.) meluncur
   dengan easing lembut. Isi halaman tujuan muncul lewat reveal.js saat sampai di layar. */
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function landOn(target, hash) {
    const distance = target.getBoundingClientRect().top;

    // Hormati pengguna yang mematikan animasi
    if (reduceMotion.matches) {
        window.scrollTo(0, window.scrollY + distance);
    } else {
        const duration = Math.min(2.4, Math.max(0.9, Math.abs(distance) / 1600));
        gsap.to(window, {
            scrollTo: { y: target, offsetY: 0, autoKill: true },
            duration,
            ease: 'power3.inOut',
        });
    }

    if (hash && history.pushState) history.pushState(null, '', hash);
    target.setAttribute('tabindex', '-1');
    target.focus({ preventScroll: true });
}

document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href^="#"]');
    if (!link) return;
    const hash = link.getAttribute('href');
    if (hash.length < 2) return;
    const target = document.getElementById(hash.slice(1));
    if (!target) return;

    e.preventDefault();
    gsap.killTweensOf(window);
    landOn(target, hash);
});

/* ---------- Animasi masuk semua halaman (langsung, supaya tidak berkedip) ---------- */
try {
    initReveal();
} catch (err) {
    console.error('Animasi gagal: initReveal', err);
}

/* ---------- Popup ajakan login ---------- */
try {
    initLoginPrompt();
} catch (err) {
    console.error('Popup login gagal:', err);
}

/* ---------- GSAP: piring terbang mengikuti scroll + kue berguling (11) ---------- */
function initAnimations() {
    // Tiap animasi dibungkus sendiri, supaya satu error tidak mematikan yang lain
    [initFly, initLookie].forEach((init) => {
        try {
            init();
        } catch (err) {
            console.error('Animasi gagal:', init.name, err);
        }
    });
}

if (document.readyState === 'complete') {
    initAnimations();
} else {
    window.addEventListener('load', initAnimations);
}