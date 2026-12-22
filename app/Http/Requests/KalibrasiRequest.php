<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/** Dipakai untuk catat dan ubah catatan kalibrasi. */
class KalibrasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, ValidationRule|Closure|string>>
     */
    public function rules(): array
    {
        return [
            'tanggal' => [
                'bail', 'required', 'date_format:Y-m-d', 'before_or_equal:'.today()->toDateString(), $this->belumTercatat(...),
            ],
            'pelaksana' => ['bail', 'required', 'string', 'max:100'],
            'nomor_sertifikat' => ['bail', 'nullable', 'string', 'max:50'],
            'catatan' => ['bail', 'nullable', 'string', 'max:500'],
        ];
    }

    /** Bukan Rule::unique, karena SQLite (test) menyimpan date beserta jamnya dan perlu whereDate. */
    private function belumTercatat(string $atribut, string $tanggal, Closure $gagal): void
    {
        $alat = $this->route('alat');

        if ($alat->riwayat()->whereDate('tanggal', $tanggal)->whereKeyNot($this->route('riwayat')?->getKey())->exists()) {
            $gagal("{$alat->kode} sudah punya catatan di tanggal itu.");
        }
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tanggal.required' => 'Tanggal kalibrasi wajib diisi.',
            'tanggal.date_format' => 'Format tanggal belum benar.',
            'tanggal.before_or_equal' => 'Tanggal kalibrasi tidak boleh lebih dari hari ini.',
            'pelaksana.required' => 'Isi siapa yang mengerjakan kalibrasi.',
            'string' => 'Isian ini harus berupa teks.',
            'max' => 'Maksimal :max karakter.',
        ];
    }
}
