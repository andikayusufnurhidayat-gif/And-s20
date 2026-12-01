// Animasi website AndGames
// GSAP + ScrollTrigger : teks per kata, elemen muncul, parallax, angka berhitung, progres scroll
// Motion               : kartu masuk (inView), hover pegas, notifikasi sambutan
// Lenis                : scroll halus
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate, hover, inView } from 'motion';
import '../css/animasi.css';

gsap.registerPlugin(ScrollTrigger);

const html = document.documentElement;
const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const adaMouse = window.matchMedia('(pointer: fine)').matches;
const lembut = [0.22, 1, 0.36, 1]; // kurva easing yang terasa mengalir

/** Pecah teks elemen menjadi <span> per kata. */
function pecahKata(el) {
    const teks = el.textContent.trim();
    el.setAttribute('aria-label', teks);
    el.textContent = '';
    const kata = teks.split(/\s+/);
    return kata.map((k, i) => {
        const s = document.createElement('span');
        s.textContent = k;
        s.setAttribute('aria-hidden', 'true');
        s.style.display = 'inline-block';
        el.appendChild(s);
        if (i < kata.length - 1) el.appendChild(document.createTextNode(' '));
        return s;
    });
}

/* ---------- Lenis ---------- */
let lenisUtama = null;

function mulaiScrollHalus() {
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
    });
    lenisUtama = lenis;
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((waktu) => lenis.raf(waktu * 1000));
    gsap.ticker.lagSmoothing(0);
}

/* ---------- Latar hidup ---------- */
function latarHidup() {
    // Dua cahaya besar melayang pelan
    document.querySelectorAll('[data-orb]').forEach((el, i) => {
        gsap.to(el, {
            x: i % 2 ? -90 : 90,
            y: i % 2 ? 70 : -60,
            duration: 14 + i * 4,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
        });
    });

    // Cahaya mengikuti kursor
    const kursor = document.querySelector('[data-kursor]');
    if (kursor && adaMouse) {
        gsap.set(kursor, { xPercent: -50, yPercent: -50 });
        const x = gsap.quickTo(kursor, 'x', { duration: 0.7, ease: 'power3' });
        const y = gsap.quickTo(kursor, 'y', { duration: 0.7, ease: 'power3' });
        window.addEventListener('pointermove', (e) => { x(e.clientX); y(e.clientY); }, { passive: true });
        gsap.to(kursor, { opacity: 1, duration: 1.5 });
    }

    // Garis progres scroll
    const bar = document.querySelector('[data-progres]');
    if (bar) {
        gsap.to(bar, {
            scaleX: 1,
            ease: 'none',
            scrollTrigger: { start: 0, end: 'max', scrub: 0.3 },
        });
    }

    // Navbar menghilang saat scroll turun, muncul lagi saat naik
    const nav = document.querySelector('[data-navbar]');
    if (nav) {
        let tersembunyi = false;
        ScrollTrigger.create({
            start: 0,
            end: 'max',
            onUpdate: (self) => {
                const sembunyi = self.direction === 1 && self.scroll() > 160;
                if (sembunyi !== tersembunyi) {
                    tersembunyi = sembunyi;
                    gsap.to(nav, { yPercent: sembunyi ? -100 : 0, duration: 0.45, ease: 'power3.out' });
                }
            },
        });
    }
}

/* ---------- Transisi "air mengalir" ----------
   Gambar baru menyapu masuk lewat tepi bergelombang (clip-path) dengan pinggiran busa terang. */
function bentukGelombang(p, arah, tambah = 0) {
    const amp = 9 * Math.sin(Math.PI * Math.min(1, p)); // gelombang paling tinggi di tengah
    const depan = -amp + p * (100 + 2 * amp) + tambah;
    const fase = p * Math.PI * 5; // gelombang ikut "mengalir"
    const titik = [];
    for (let i = 0; i <= 28; i++) {
        const y = (i / 28) * 100;
        let x = depan + amp * Math.sin((y / 100) * Math.PI * 3 + fase);
        x = Math.max(0, Math.min(100, x));
        titik.push(`${(arah > 0 ? x : 100 - x).toFixed(2)}% ${y.toFixed(2)}%`);
    }
    const awal = arah > 0 ? '0% 0%' : '100% 0%';
    const akhir = arah > 0 ? '0% 100%' : '100% 100%';
    return `polygon(${awal}, ${titik.join(', ')}, ${akhir})`;
}

/** Tampilkan "baru" di atas "lama" dengan sapuan air. busa = salinan baru yang lebih terang (opsional). */
function alirkan(baru, lama, { arah = 1, durasi = 1.6, busa = null, onSelesai = null } = {}) {
    const keadaan = { p: 0 };
    if (lama) lama.style.zIndex = 1;
    if (busa) busa.style.zIndex = 2;
    baru.style.zIndex = 3;
    baru.classList.remove('invisible');
    baru.style.clipPath = bentukGelombang(0, arah);
    if (busa) busa.style.clipPath = bentukGelombang(0, arah);

    return gsap.to(keadaan, {
        p: 1,
        duration: durasi,
        ease: 'power2.inOut',
        onUpdate: () => {
            baru.style.clipPath = bentukGelombang(keadaan.p, arah);
            if (busa) busa.style.clipPath = bentukGelombang(keadaan.p, arah, 3 * Math.sin(Math.PI * keadaan.p));
        },
        onComplete: () => {
            baru.style.clipPath = '';
            baru.style.zIndex = '';
            if (lama) {
                lama.classList.add('invisible');
                lama.style.zIndex = '';
            }
            if (busa) busa.remove();
            if (onSelesai) onSelesai();
        },
    });
}

/* ---------- Latar hero: poster bergantian + animasi poster ---------- */
function latarBergantian() {
    const wadah = document.querySelector('[data-latar]');
    if (!wadah) return;
    const slide = [...wadah.querySelectorAll('[data-latar-slide]')];

    // Poster bergerak sangat pelan (zoom tipis + geser) supaya terasa hidup tapi tetap terlihat utuh
    slide.forEach((el, i) => {
        const img = el.querySelector('[data-latar-utama]');
        if (!img) return;
        gsap.set(img, { transformOrigin: '70% 50%' });
        gsap.fromTo(
            img,
            { scale: 1, xPercent: i % 2 ? 1 : -1 },
            { scale: 1.05, xPercent: i % 2 ? -1 : 1, duration: 14, ease: 'sine.inOut', yoyo: true, repeat: -1 }
        );
    });
    if (slide.length < 2) return;

    const info = document.querySelector('[data-latar-info]');
    const judul = document.querySelector('[data-latar-judul]');
    const kategori = document.querySelector('[data-latar-kategori]');
    let idx = 0;
    let sibuk = false;

    const ganti = () => {
        if (sibuk || document.hidden) return;
        sibuk = true;
        const lama = slide[idx];
        idx = (idx + 1) % slide.length;
        const baru = slide[idx];

        // Salinan terang untuk pinggiran busa
        const busa = baru.cloneNode(true);
        busa.removeAttribute('data-latar-slide');
        busa.setAttribute('aria-hidden', 'true');
        busa.classList.remove('invisible');
        busa.style.cssText += 'filter:brightness(1.8) saturate(1.3);opacity:.5;pointer-events:none;';
        baru.parentNode.insertBefore(busa, baru);

        gsap.fromTo(baru, { scale: 1.05 }, { scale: 1, duration: 2.4, ease: 'power3.out', clearProps: 'transform' });
        alirkan(baru, lama, { arah: 1, durasi: 1.8, busa, onSelesai: () => { sibuk = false; } });

        if (info) {
            gsap.to(info, {
                opacity: 0, y: 8, duration: 0.3,
                onComplete: () => {
                    judul.textContent = baru.dataset.judul || '';
                    kategori.textContent = baru.dataset.kategori || '';
                    info.href = baru.dataset.url || info.href;
                    gsap.to(info, { opacity: 1, y: 0, duration: 0.5 });
                },
            });
        }
    };

    setInterval(ganti, 7000);
}

/* ---------- Sorotan: bergantian ke semua game ---------- */
function sorotanBergantian() {
    const wadah = document.querySelector('[data-sorotan]');
    if (!wadah) return;
    const slide = [...wadah.querySelectorAll('[data-sorotan-slide]')];
    const titik = [...wadah.querySelectorAll('[data-sorotan-titik]')];
    const sebelum = document.querySelector('[data-sorotan-sebelum]');
    const berikut = document.querySelector('[data-sorotan-berikut]');
    const n = slide.length;
    let idx = 0;
    let sibuk = false;
    let jeda = false;
    let waktu = null;

    const tandai = () => titik.forEach((t, i) => {
        const aktif = i === idx;
        t.style.width = aktif ? '1.75rem' : '0.5rem';
        t.classList.toggle('bg-aksen', aktif);
        t.classList.toggle('bg-gray-600', !aktif);
        t.setAttribute('aria-current', aktif ? 'true' : 'false');
    });
    tandai();
    if (n < 2) return;

    const pergi = (ke, arah) => {
        if (sibuk || ke === idx) return;
        sibuk = true;
        const lama = slide[idx];
        const baru = slide[ke];
        idx = ke;
        tandai();

        const teksBaru = [...baru.querySelectorAll('[data-sorotan-teks] > *')];
        const teksLama = [...lama.querySelectorAll('[data-sorotan-teks] > *')];
        gsap.set(teksBaru, { opacity: 0, y: 24 });
        gsap.to(teksLama, { opacity: 0, y: -14, duration: 0.5, stagger: 0.03 });
        gsap.to(teksBaru, { opacity: 1, y: 0, duration: 0.8, stagger: 0.09, delay: 0.6, ease: 'power3.out', clearProps: 'transform' });

        const img = baru.querySelector('[data-sorotan-gambar]');
        if (img) gsap.fromTo(img, { scale: 1.22 }, { scale: 1, duration: 2.4, ease: 'power3.out' });

        alirkan(baru, lama, {
            arah,
            durasi: 1.5,
            onSelesai: () => {
                gsap.set(teksLama, { clearProps: 'opacity,transform' });
                sibuk = false;
            },
        });
    };

    const jadwal = () => {
        clearTimeout(waktu);
        waktu = setTimeout(() => {
            if (!jeda && !document.hidden) pergi((idx + 1) % n, 1);
            jadwal();
        }, 7000);
    };

    if (berikut) berikut.addEventListener('click', () => { pergi((idx + 1) % n, 1); jadwal(); });
    if (sebelum) sebelum.addEventListener('click', () => { pergi((idx - 1 + n) % n, -1); jadwal(); });
    titik.forEach((t) => t.addEventListener('click', () => {
        const ke = parseInt(t.dataset.sorotanTitik, 10);
        pergi(ke, ke > idx ? 1 : -1);
        jadwal();
    }));
    wadah.addEventListener('mouseenter', () => { jeda = true; });
    wadah.addEventListener('mouseleave', () => { jeda = false; });
    wadah.addEventListener('focusin', () => { jeda = true; });
    wadah.addEventListener('focusout', () => { jeda = false; });
    jadwal();
}

/* ---------- Tautan gulir halus ke bagian lain di halaman (data-gulir-ke) ---------- */
function gulirKe() {
    document.querySelectorAll('[data-gulir-ke]').forEach((a) => {
        a.addEventListener('click', (e) => {
            const tujuan = document.querySelector(a.dataset.gulirKe);
            if (!tujuan) return;
            e.preventDefault();
            if (lenisUtama) lenisUtama.scrollTo(tujuan, { offset: -80, duration: 1.6 });
            else tujuan.scrollIntoView({ behavior: 'smooth' });
        });
    });
}

/* ---------- Kunang-kunang kuning (canvas ringan) ---------- */
function kunangKunang() {
    const c = document.querySelector('[data-kunang]');
    if (!c) return;
    const ctx = c.getContext('2d');
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const jumlah = window.innerWidth < 768 ? 22 : 46;
    const titik = Array.from({ length: jumlah }, () => ({
        x: Math.random(),
        y: Math.random(),
        r: Math.random() * 1.8 + 0.6,
        vx: (Math.random() - 0.5) * 0.00006,
        vy: -(Math.random() * 0.00012 + 0.00003),
        f: Math.random() * Math.PI * 2,
        k: Math.random() * 0.02 + 0.006,
    }));
    let w = 0, h = 0, jalan = true;
    const ukur = () => {
        w = c.width = Math.floor(window.innerWidth * dpr);
        h = c.height = Math.floor(window.innerHeight * dpr);
    };
    ukur();
    window.addEventListener('resize', ukur);
    document.addEventListener('visibilitychange', () => {
        jalan = !document.hidden;
        if (jalan) gambar();
    });
    function gambar() {
        if (!jalan) return;
        ctx.clearRect(0, 0, w, h);
        for (const q of titik) {
            q.x += q.vx * 16;
            q.y += q.vy * 16;
            q.f += q.k;
            if (q.y < -0.02) { q.y = 1.02; q.x = Math.random(); }
            if (q.x < -0.02) q.x = 1.02;
            if (q.x > 1.02) q.x = -0.02;
            const a = 0.25 + 0.35 * Math.sin(q.f);
            const px = q.x * w, py = q.y * h, rr = q.r * dpr * 4;
            const g = ctx.createRadialGradient(px, py, 0, px, py, rr);
            g.addColorStop(0, `rgba(255, 200, 40, ${a})`);
            g.addColorStop(1, 'rgba(255, 200, 40, 0)');
            ctx.fillStyle = g;
            ctx.beginPath();
            ctx.arc(px, py, rr, 0, Math.PI * 2);
            ctx.fill();
        }
        requestAnimationFrame(gambar);
    }
    gambar();
}

/* ---------- Hiasan bertema horor sekolah: lonceng & lampu berkedip ---------- */
function hiasanTema() {
    const lonceng = document.querySelector('[data-lonceng]');
    if (lonceng) {
        gsap.set(lonceng, { transformOrigin: '50% 0%' });
        gsap.to(lonceng, {
            keyframes: [{ rotation: 22 }, { rotation: -18 }, { rotation: 14 }, { rotation: -9 }, { rotation: 4 }, { rotation: 0 }],
            duration: 1.3,
            ease: 'power1.inOut',
            repeat: -1,
            repeatDelay: 4,
        });
    }

    const kedip = document.querySelector('[data-kedip]');
    if (kedip) {
        const ulang = () => {
            gsap.to(kedip, {
                opacity: gsap.utils.random(0.15, 0.45),
                duration: 0.06,
                yoyo: true,
                repeat: gsap.utils.random([1, 3, 5]),
                onComplete: () => gsap.delayedCall(gsap.utils.random(3, 9), ulang),
            });
        };
        gsap.delayedCall(2, ulang);
    }
}

/* ---------- Teks besar bergeser mengikuti scroll ---------- */
function teksBergeser() {
    document.querySelectorAll('[data-geser]').forEach((el) => {
        const arah = parseFloat(el.dataset.geser) || -1;
        gsap.fromTo(
            el,
            { xPercent: arah < 0 ? 0 : -35 },
            {
                xPercent: arah < 0 ? -35 : 0,
                ease: 'none',
                scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: 0.6 },
            }
        );
    });
}

/* ---------- GSAP: teks per kata, muncul, parallax, angka ---------- */
function animasiKata() {
    document.querySelectorAll('[data-pecah-kata]').forEach((el) => {
        const kata = pecahKata(el);
        gsap.set(kata, { opacity: 0, y: 55, filter: 'blur(10px)' });
        el.style.opacity = 1;
        gsap.to(kata, {
            opacity: 1,
            y: 0,
            filter: 'blur(0px)',
            duration: 1,
            ease: 'power4.out',
            stagger: 0.07,
            scrollTrigger: { trigger: el, start: 'top 92%', once: true },
        });
    });
}

function animasiMuncul() {
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        gsap.fromTo(
            el,
            { opacity: 0, y: 50, filter: 'blur(6px)' },
            {
                opacity: 1,
                y: 0,
                filter: 'blur(0px)',
                duration: 1,
                ease: 'power3.out',
                delay: parseFloat(el.dataset.delay || 0),
                clearProps: 'transform,filter',
                scrollTrigger: { trigger: el, start: 'top 90%', once: true },
            }
        );
    });
}

function animasiBaris() {
    document.querySelectorAll('[data-baris]').forEach((tbody) => {
        const baris = tbody.querySelectorAll('tr');
        if (!baris.length) return;
        gsap.from(baris, {
            opacity: 0,
            x: -24,
            duration: 0.6,
            ease: 'power3.out',
            stagger: 0.06,
            scrollTrigger: { trigger: tbody, start: 'top 92%', once: true },
        });
    });
}

function animasiParallax() {
    document.querySelectorAll('[data-parallax]').forEach((el) => {
        gsap.fromTo(
            el,
            { scale: 1.06, yPercent: -2 },
            {
                yPercent: 3,
                ease: 'none',
                scrollTrigger: {
                    trigger: el.closest('section') || el,
                    start: 'top top',
                    end: 'bottom top',
                    scrub: true,
                },
            }
        );
    });
}

function animasiAngka() {
    document.querySelectorAll('[data-hitung]').forEach((el) => {
        const target = parseInt(el.dataset.hitung, 10) || 0;
        const obj = { n: 0 };
        el.textContent = '0';
        gsap.to(obj, {
            n: target,
            duration: 1.8,
            ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 92%', once: true },
            onUpdate: () => { el.textContent = Math.round(obj.n); },
        });
    });
}

/* ---------- Motion: kartu masuk & hover pegas ---------- */
function animasiKartu() {
    document.querySelectorAll('[data-kartu]').forEach((el, i) => {
        let sudah = false;
        inView(
            el,
            () => {
                if (sudah) return;
                sudah = true;
                animate(el, { opacity: [0, 1] }, { duration: 0.6, delay: (i % 4) * 0.1 });
                animate(el, { y: [60, 0], scale: [0.94, 1] }, {
                    delay: (i % 4) * 0.1,
                    type: 'spring',
                    stiffness: 120,
                    damping: 16,
                });
            },
            { amount: 0.2 }
        );

        hover(el, () => {
            animate(el, { y: -10, scale: 1.025 }, { type: 'spring', stiffness: 320, damping: 18 });
            return () => animate(el, { y: 0, scale: 1 }, { type: 'spring', stiffness: 260, damping: 20 });
        });
    });
}

function animasiHover() {
    document.querySelectorAll('[data-hover]').forEach((el) => {
        hover(el, () => {
            animate(el, { scale: 1.06 }, { type: 'spring', stiffness: 400, damping: 15 });
            return () => animate(el, { scale: 1 }, { type: 'spring', stiffness: 300, damping: 20 });
        });
    });
}

/* ---------- Interaksi mouse: kilau kartu & tombol magnet ---------- */
function interaksiMouse() {
    if (!adaMouse) return;

    document.querySelectorAll('.kilau-kartu').forEach((el) => {
        el.addEventListener('pointermove', (e) => {
            const r = el.getBoundingClientRect();
            el.style.setProperty('--mx', e.clientX - r.left + 'px');
            el.style.setProperty('--my', e.clientY - r.top + 'px');
        });
    });

    document.querySelectorAll('[data-magnet]').forEach((el) => {
        const x = gsap.quickTo(el, 'x', { duration: 0.5, ease: 'power3' });
        const y = gsap.quickTo(el, 'y', { duration: 0.5, ease: 'power3' });
        el.addEventListener('pointermove', (e) => {
            const r = el.getBoundingClientRect();
            x((e.clientX - (r.left + r.width / 2)) * 0.28);
            y((e.clientY - (r.top + r.height / 2)) * 0.38);
        });
        el.addEventListener('pointerleave', () => { x(0); y(0); });
    });
}

/* ---------- Notifikasi sambutan (Motion) ---------- */
function notifikasiSambutan() {
    const el = document.querySelector('[data-toast]');
    if (!el) return;
    const bar = el.querySelector('[data-toast-bar]');
    let tertutup = false;

    const tutup = () => {
        if (tertutup) return;
        tertutup = true;
        animate(el, { opacity: 0, x: 70 }, { duration: 0.4, ease: 'easeIn' }).finished.then(() => el.remove());
    };

    animate(el, { opacity: [0, 1] }, { duration: 0.4 });
    animate(el, { x: [100, 0], scale: [0.92, 1] }, { type: 'spring', stiffness: 220, damping: 18 });
    if (bar) gsap.fromTo(bar, { scaleX: 1 }, { scaleX: 0, duration: 6, ease: 'none', onComplete: tutup });
    el.addEventListener('click', tutup);
}

/* ---------- Transisi keluar halaman ---------- */
function transisiHalaman() {
    const utama = document.querySelector('[data-halaman]');
    if (!utama) return;

    // Kalau kembali lewat tombol Back, pastikan halaman terlihat normal
    window.addEventListener('pageshow', () => gsap.set(utama, { opacity: 1, y: 0 }));

    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (!a || e.defaultPrevented || e.button !== 0) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.target === '_blank' || a.hasAttribute('download')) return;
        const url = new URL(a.href, location.href);
        if (url.origin !== location.origin) return;
        if (url.pathname === location.pathname && url.search === location.search) return;

        e.preventDefault();
        gsap.to(utama, {
            opacity: 0,
            y: -14,
            duration: 0.28,
            ease: 'power2.in',
            onComplete: () => { location.href = a.href; },
        });
    });
}

function mulai() {
    // Pengguna yang mematikan animasi di sistemnya: tampilkan semuanya biasa saja
    if (kurangiGerak) {
        html.classList.remove('js');
        return;
    }
    try {
        mulaiScrollHalus();
        latarHidup();
        kunangKunang();
        hiasanTema();
        teksBergeser();
        animasiKata();
        animasiMuncul();
        animasiBaris();
        animasiParallax();
        latarBergantian();
        sorotanBergantian();
        gulirKe();
        animasiAngka();
        animasiKartu();
        animasiHover();
        interaksiMouse();
        notifikasiSambutan();
        transisiHalaman();
        window.addEventListener('load', () => ScrollTrigger.refresh());
    } catch (galat) {
        console.error('Animasi gagal dimuat:', galat);
        html.classList.remove('js');
    }
}

mulai();
