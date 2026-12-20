// Membaca QR label dari foto kamera. Foto diproses di perangkat ini dan tidak dikirim ke server.
import jsQR from 'jsqr';

// Foto HP bisa 12 MP. Mulai dari ukuran kecil (cepat), lalu lebih besar untuk QR yang jauh dari kamera.
const SISI_TERPANJANG = [800, 1400, 2200];

async function muatGambar(berkas) {
    const url = URL.createObjectURL(berkas);
    try {
        const gambar = new Image();
        gambar.src = url;
        await gambar.decode();
        return gambar;
    } finally {
        URL.revokeObjectURL(url);
    }
}

/** Isi QR di foto, atau null bila tidak ada yang terbaca. */
export async function bacaQr(berkas) {
    const gambar = await muatGambar(berkas);
    const kanvas = document.createElement('canvas');
    const konteks = kanvas.getContext('2d', { willReadFrequently: true });
    const asli = Math.max(gambar.naturalWidth, gambar.naturalHeight);

    for (const sisi of SISI_TERPANJANG) {
        const skala = Math.min(1, sisi / asli);
        kanvas.width = Math.round(gambar.naturalWidth * skala);
        kanvas.height = Math.round(gambar.naturalHeight * skala);
        konteks.drawImage(gambar, 0, 0, kanvas.width, kanvas.height);

        const data = konteks.getImageData(0, 0, kanvas.width, kanvas.height);
        const hasil = jsQR(data.data, data.width, data.height, { inversionAttempts: 'dontInvert' });
        if (hasil?.data) {
            return hasil.data;
        }
        if (skala === 1) {
            break;
        }
    }

    return null;
}

/**
 * Path halaman status bila QR ini label SIKAL, selain itu null. Host di QR sengaja diabaikan:
 * yang dibuka selalu server ini, jadi QR buatan orang lain tidak bisa mengarahkan ke situs lain.
 */
export function pathLabel(isi) {
    try {
        const { pathname } = new URL(isi);
        return /^\/cek\/AU-\d{3}$/.test(pathname) ? pathname : null;
    } catch {
        return null;
    }
}
