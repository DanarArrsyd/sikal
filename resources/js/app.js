// Perilaku kecil tanpa library. Semua dipasang lewat atribut data-*, jadi Blade tetap tanpa JS inline.

// Tombol pembuka dialog konfirmasi: <button data-dialog="id-dialog">.
document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-dialog]');
    if (opener) {
        document.getElementById(opener.dataset.dialog)?.showModal();
        return;
    }

    if (event.target.closest('[data-print]')) {
        window.print();
        return;
    }

    const closer = event.target.closest('[data-dismiss]');
    if (closer) {
        closer.closest('[data-dismissible]')?.remove();
    }
});

// Cegah kirim ganda: tombol dengan data-loading dinonaktifkan dan labelnya diganti saat form dikirim.
document.addEventListener('submit', (event) => {
    const button = event.submitter;
    if (!button?.dataset.loading) {
        return;
    }

    // Ditunda satu tick supaya nilai tombol tetap ikut terkirim sebelum dinonaktifkan.
    setTimeout(() => {
        button.disabled = true;
        button.textContent = button.dataset.loading;
    });
});

// Filter yang langsung jalan saat dipilih. Tanpa JavaScript, tombol "Terapkan" di <noscript> yang dipakai.
document.addEventListener('change', (event) => {
    if (event.target.matches('[data-langsung]')) {
        event.target.form.requestSubmit();
    }
});

// Sidebar lebar atau kecil. Pilihan disimpan di browser; dibaca lagi oleh skrip kecil di <head> layout.
const akar = document.documentElement;
const tombolLipat = document.querySelector('[data-lipat]');

function selaraskanTombolLipat() {
    const kecil = akar.dataset.sidebar === 'kecil';
    tombolLipat.setAttribute('aria-expanded', String(!kecil));
    tombolLipat.querySelector('[data-lipat-teks]').textContent = kecil ? 'Lebarkan menu' : 'Kecilkan menu';
}

if (tombolLipat) {
    selaraskanTombolLipat();
    tombolLipat.addEventListener('click', () => {
        if (akar.dataset.sidebar === 'kecil') {
            delete akar.dataset.sidebar;
        } else {
            akar.dataset.sidebar = 'kecil';
        }
        selaraskanTombolLipat();
        sembunyikanKeterangan();
        try {
            localStorage.setItem('sikal-sidebar', akar.dataset.sidebar ?? 'lebar');
        } catch {
            // Penyimpanan diblokir browser: sidebar tetap berfungsi, hanya tidak diingat.
        }
    });
}

// Keterangan tombol ikon. Satu elemen berposisi fixed, karena keterangan di dalam tabel akan
// terpotong oleh area gesernya. Pembaca layar memakai aria-label, jadi elemen ini aria-hidden.
const keterangan = document.createElement('div');
keterangan.className = 'keterangan';
keterangan.setAttribute('aria-hidden', 'true');
keterangan.hidden = true;
document.body.append(keterangan);

function sembunyikanKeterangan() {
    keterangan.hidden = true;
}

function tampilkanKeterangan(target) {
    const diSidebarKecil = akar.dataset.sidebar === 'kecil' && target.closest('[data-sidebar-tetap]');
    const teks = target.dataset.tip ?? (diSidebarKecil ? target.dataset.tipKecil : null);
    if (!teks) {
        return;
    }

    keterangan.textContent = teks;
    keterangan.hidden = false;
    const t = target.getBoundingClientRect();
    const k = keterangan.getBoundingClientRect();
    const kiri = diSidebarKecil ? t.right + 8 : t.left + (t.width - k.width) / 2;
    const atas = diSidebarKecil ? t.top + (t.height - k.height) / 2 : t.top - k.height - 6;
    keterangan.style.left = `${Math.max(8, Math.min(kiri, innerWidth - k.width - 8))}px`;
    keterangan.style.top = `${Math.max(8, atas)}px`;
}

const berketerangan = '[data-tip], [data-tip-kecil]';
document.addEventListener('pointerover', (event) => {
    const target = event.target.closest(berketerangan);
    if (target && event.pointerType !== 'touch') {
        tampilkanKeterangan(target);
    } else {
        sembunyikanKeterangan();
    }
});
document.addEventListener('focusin', (event) => {
    const target = event.target.closest(berketerangan);
    if (target?.matches(':focus-visible')) {
        tampilkanKeterangan(target);
    } else {
        sembunyikanKeterangan();
    }
});
document.addEventListener('focusout', sembunyikanKeterangan);
document.addEventListener('scroll', sembunyikanKeterangan, true);
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        sembunyikanKeterangan();
    }
});

// Dialog dengan data-tutup-luar tertutup saat area gelap di luarnya disentuh.
document.addEventListener('click', (event) => {
    if (event.target.matches('dialog[data-tutup-luar]')) {
        event.target.close();
    }
});

// Scan label lewat foto kamera. Pembaca QR baru dimuat saat dipakai.
const inputScan = document.querySelector('[data-scan]');

if (inputScan) {
    const teksScan = document.querySelector('[data-scan-teks]');
    const dialogScan = document.getElementById('scan-gagal');
    const tandaiSibuk = (sibuk) => {
        inputScan.disabled = sibuk;
        teksScan.textContent = sibuk ? 'Membaca...' : 'Scan QR';
    };
    const gagal = (judul, pesan) => {
        dialogScan.querySelector('[data-scan-judul]').textContent = judul;
        dialogScan.querySelector('[data-scan-pesan]').textContent = pesan;
        dialogScan.showModal();
    };

    inputScan.addEventListener('change', async () => {
        const [foto] = inputScan.files;
        if (!foto) {
            return;
        }

        tandaiSibuk(true);
        try {
            const { bacaQr, pathLabel } = await import('./scan.js');
            const isi = await bacaQr(foto);
            const path = isi && pathLabel(isi);
            if (path) {
                location.assign(path);
                return;
            }
            if (isi) {
                gagal('Ini bukan label SIKAL', 'QR terbaca, tapi bukan milik alat ukur. Foto QR di label alat.');
            } else {
                gagal('QR tidak terbaca', 'Dekatkan kamera sampai QR memenuhi sebagian besar foto, dan pastikan tidak buram.');
            }
        } catch {
            gagal('Foto tidak bisa dibaca', 'Cek sambungan ke server, lalu foto ulang labelnya.');
        }
        tandaiSibuk(false);
        // Supaya foto yang sama tetap memicu change.
        inputScan.value = '';
    });

    dialogScan.querySelector('[data-scan-ulang]').addEventListener('click', () => {
        dialogScan.close();
        inputScan.click();
    });

    // Kembali dengan tombol back bisa memulihkan halaman dalam keadaan "Membaca...".
    addEventListener('pageshow', () => {
        tandaiSibuk(false);
        inputScan.value = '';
    });
}

// Pemilih alat di laporan riwayat: cari di daftar, tampilkan kode terpilih, tutup dengan Esc atau klik di luar.
const pilihAlat = document.querySelector('[data-pilih-alat]');

if (pilihAlat) {
    const cari = pilihAlat.querySelector('[data-pilih-cari]');
    const teks = pilihAlat.querySelector('[data-pilih-teks]');
    const kosong = pilihAlat.querySelector('[data-pilih-kosong]');
    const pilihan = [...pilihAlat.querySelectorAll('li')];
    const selaraskan = () => {
        const kode = [...pilihAlat.querySelectorAll(':checked')].map((kotak) => kotak.dataset.kode);
        teks.textContent = kode.length ? kode.join(', ') : 'Semua alat';
    };

    cari.hidden = false;
    // Browser bisa memulihkan centang setelah tombol back.
    addEventListener('pageshow', selaraskan);
    pilihAlat.addEventListener('change', selaraskan);
    pilihAlat.addEventListener('toggle', () => pilihAlat.open && cari.focus());
    cari.addEventListener('input', () => {
        const kata = cari.value.trim().toLowerCase();
        pilihan.forEach((baris) => (baris.hidden = !baris.textContent.toLowerCase().includes(kata)));
        kosong.hidden = pilihan.some((baris) => !baris.hidden);
    });
    pilihAlat.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && pilihAlat.open) {
            pilihAlat.open = false;
            pilihAlat.querySelector('summary').focus();
        } else if (event.key === 'Enter' && event.target === cari) {
            // Enter di kotak cari tidak boleh langsung mengirim form.
            event.preventDefault();
        }
    });
    document.addEventListener('click', (event) => {
        if (!pilihAlat.contains(event.target)) {
            pilihAlat.open = false;
        }
    });
}
