<?php

namespace Tests\Feature;

use Tests\TestCase;

class KomponenTest extends TestCase
{
    public function test_status_badge_selalu_menampilkan_teks_status(): void
    {
        foreach (['Overdue', 'Segera', 'Aman'] as $status) {
            $this->blade('<x-status-badge :status="$status" />', ['status' => $status])
                ->assertSeeText($status);
        }
    }

    public function test_field_wajib_menandai_label_dan_aria_required(): void
    {
        $this->blade('<x-field name="kode" label="Kode" required help="Format: AU-001" />')
            ->assertSee('for="kode"', false)
            ->assertSeeText('(wajib)')
            ->assertSee('aria-required="true"', false)
            ->assertSee('aria-describedby="kode-bantu"', false)
            ->assertDontSee(' required', false);
    }

    public function test_field_menampilkan_error_yang_terhubung_ke_input(): void
    {
        $this->withViewErrors(['kode' => 'Kode sudah dipakai alat lain.'])
            ->blade('<x-field name="kode" label="Kode" help="Format: AU-001" />')
            ->assertSeeText('Kode sudah dipakai alat lain.')
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="kode-bantu kode-error"', false)
            ->assertSee('id="kode-error"', false);
    }

    public function test_field_select_memilih_nilai_lama(): void
    {
        $this->blade(
            '<x-field name="tipe" label="Tipe" type="select" value="Mikrometer" :options="$opsi" />',
            ['opsi' => ['Jangka Sorong', 'Mikrometer']],
        )->assertSee('<option value="Mikrometer" selected>', false);
    }

    public function test_field_select_bergaya_dan_tetap_menandai_error(): void
    {
        $this->withViewErrors(['tipe' => 'Pilih tipe alat.'])
            ->blade('<x-field name="tipe" label="Tipe" type="select" :options="[\'Mikrometer\']" />')
            ->assertSee('pilihan', false)
            ->assertSee('border-danger', false);
    }

    public function test_dialog_konfirmasi_fokus_awal_di_batal_dan_memakai_method_spoofing(): void
    {
        $this->blade(
            '<x-confirm-dialog id="hapus" title="Hapus alat" confirm="Hapus" variant="danger" action="/alat/1" method="DELETE">Yakin?</x-confirm-dialog>'
        )
            ->assertSee('<dialog', false)
            ->assertSee('method="dialog"', false)
            ->assertSeeInOrder(['autofocus', 'Batal'], false)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSeeText('Hapus');
    }

    public function test_flash_membaca_session_dan_bisa_ditutup(): void
    {
        session()->flash('success', 'Alat AU-013 berhasil ditambahkan.');

        $this->blade('<x-flash />')
            ->assertSee('role="status"', false)
            ->assertSeeText('Alat AU-013 berhasil ditambahkan.')
            ->assertSeeText('Tutup');
    }

    public function test_halaman_contoh_komponen_tidak_tersedia_di_luar_local(): void
    {
        $this->get('/contoh-komponen')->assertNotFound();
    }
}
