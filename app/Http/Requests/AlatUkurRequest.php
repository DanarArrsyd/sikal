<?php

namespace App\Http\Requests;

use App\Models\AlatUkur;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Dipakai untuk simpan dan ubah. Aturan kolom mengikuti PRD 7.2. */
class AlatUkurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->kode)) {
            $this->merge(['kode' => Str::upper($this->kode)]);
        }
    }

    /**
     * @return array<string, array<int, ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'kode' => [
                'bail', 'required', 'string', 'regex:/^AU-\d{3}$/',
                Rule::unique('alat_ukur', 'kode')->ignore($this->route('alat')),
            ],
            'nama' => ['bail', 'required', 'string', 'max:100'],
            'tipe' => ['bail', 'required', 'string', Rule::in(AlatUkur::TIPE)],
            'merek' => ['bail', 'nullable', 'string', 'max:50'],
            'rentang_ukur' => ['bail', 'required', 'string', 'max:50'],
            'lokasi' => ['bail', 'required', 'string', 'max:50'],
            // Hanya saat tambah. Sesudahnya tanggal mengikuti riwayat kalibrasi (ADR-011).
            'tgl_kalibrasi_terakhir' => $this->isMethod('post')
                ? ['bail', 'required', 'date_format:Y-m-d', 'before_or_equal:'.today()->toDateString()]
                : ['exclude'],
            'interval_bulan' => ['bail', 'required', 'integer', 'between:1,60'],
            'keterangan' => ['bail', 'nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode.required' => 'Kode wajib diisi.',
            'kode.regex' => 'Format kode belum benar, contoh: AU-001.',
            'kode.unique' => 'Kode :input sudah dipakai alat lain.',
            'nama.required' => 'Nama alat wajib diisi.',
            'tipe.required' => 'Pilih tipe alat.',
            'tipe.in' => 'Pilih tipe dari daftar yang tersedia.',
            'rentang_ukur.required' => 'Rentang ukur wajib diisi.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'tgl_kalibrasi_terakhir.required' => 'Tanggal kalibrasi terakhir wajib diisi.',
            'tgl_kalibrasi_terakhir.date_format' => 'Format tanggal belum benar.',
            'tgl_kalibrasi_terakhir.before_or_equal' => 'Tanggal kalibrasi terakhir tidak boleh lebih dari hari ini.',
            'interval_bulan.required' => 'Interval kalibrasi wajib diisi.',
            'interval_bulan.integer' => 'Interval harus berupa angka bulat.',
            'interval_bulan.between' => 'Interval harus antara 1 sampai 60 bulan.',
            'string' => 'Isian ini harus berupa teks.',
            'max' => 'Maksimal :max karakter.',
        ];
    }
}
