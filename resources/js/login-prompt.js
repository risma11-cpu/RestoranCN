/* =====================================================
   Popup ajakan login. Dipicu oleh elemen mana pun yang punya atribut
   data-login-prompt (hanya dipasang untuk pengunjung yang belum login).
   Opsional di elemen pemicu:
     data-login-name="Crimson Nigiri"   -> nama menu yang mau dipesan
     data-login-url / data-register-url -> alamat halaman masuk / daftar
   ===================================================== */
import { gsap } from 'gsap';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
let root = null;
let lastFocus = null;

function build() {
    root = document.createElement('div');
    root.setAttribute('role', 'dialog');
    root.setAttribute('aria-modal', 'true');
    root.setAttribute('aria-labelledby', 'login-prompt-title');
    root.className = 'fixed inset-0 z-[100] hidden items-center justify-center p-5';
    root.innerHTML = `
        <div data-lp-close class="absolute inset-0 bg-[#12060a]/75 backdrop-blur-sm"></div>
        <div data-lp-card class="relative w-full max-w-[28rem] overflow-hidden rounded-[2rem] border border-[#c9a15b]/50 bg-gradient-to-b from-[#3d1824] to-[#2a0f18] p-8 text-center text-[#fff4e2] shadow-[0_30px_80px_-20px_rgba(0,0,0,0.9)]">
            <button type="button" data-lp-close aria-label="Tutup" class="absolute top-4 right-4 grid size-10 place-items-center rounded-full text-2xl leading-none hover:bg-[#62323c]">×</button>
            <span class="mx-auto grid size-14 place-items-center rounded-full bg-[#b73649] text-lg font-bold tracking-tighter">CN</span>
            <h2 id="login-prompt-title" class="display mt-5 text-[2rem] leading-tight">Halo! Ayo masuk dulu</h2>
            <p data-lp-item class="mt-3 hidden text-sm tracking-wide text-[#f3adab]"></p>
            <p class="mt-3 leading-relaxed text-[#e9cbc1]">Masuk dulu supaya kamu bisa jadi bagian dari kami dan mendapatkan <strong class="text-[#e3c17e]">voucher diskon khusus pengguna</strong> lho!</p>
            <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a data-lp-login href="/masuk" class="inline-flex min-h-11 items-center justify-center rounded-full bg-[#f7e7d2] px-7 py-3 font-bold text-[#2d111a] hover:bg-white">Masuk</a>
                <a data-lp-register href="/daftar" class="inline-flex min-h-11 items-center justify-center rounded-full border border-[#d9a2a0] px-7 py-3 font-medium hover:bg-[#62323c]">Daftar akun baru</a>
            </div>
        </div>`;
    document.body.appendChild(root);

    root.addEventListener('click', (e) => {
        if (e.target.closest('[data-lp-close]')) close();
    });
}

function open(trigger) {
    if (!root) build();
    lastFocus = document.activeElement;

    const back = encodeURIComponent(location.pathname + location.search);
    const loginUrl = trigger.dataset.loginUrl || '/masuk';
    const registerUrl = trigger.dataset.registerUrl || '/daftar';
    root.querySelector('[data-lp-login]').href = `${loginUrl}?kembali=${back}`;
    root.querySelector('[data-lp-register]').href = `${registerUrl}?kembali=${back}`;

    const item = root.querySelector('[data-lp-item]');
    const name = trigger.dataset.loginName;
    item.textContent = name ? `Untuk memesan ${name}` : '';
    item.classList.toggle('hidden', !name);

    root.classList.remove('hidden');
    root.classList.add('flex');
    document.body.style.overflow = 'hidden';

    const card = root.querySelector('[data-lp-card]');
    if (!reduceMotion.matches) {
        gsap.fromTo(root.firstElementChild, { opacity: 0 }, { opacity: 1, duration: 0.25 });
        gsap.fromTo(card, { y: 40, scale: 0.94, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.5, ease: 'power3.out' });
    }
    root.querySelector('[data-lp-login]').focus();
}

function close() {
    if (!root || root.classList.contains('hidden')) return;
    root.classList.add('hidden');
    root.classList.remove('flex');
    document.body.style.overflow = '';
    if (lastFocus && lastFocus.focus) lastFocus.focus();
}

export function initLoginPrompt() {
    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-login-prompt]');
        if (!trigger) return;
        e.preventDefault();
        open(trigger);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });
}