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
