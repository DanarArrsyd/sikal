@props(['hari', 'kalimat' => false])

{{-- kalimat: bentuk dalam kurung untuk di akhir kalimat, "(lewat 15 hari)" atau "(6 hari lagi)". --}}
<span {{ $attributes->class(['tabular-nums', 'text-overdue' => $hari < 0]) }}>{{ match (true) {
    $hari < 0 => $kalimat ? '(lewat '.abs($hari).' hari)' : 'Lewat '.abs($hari).' hari',
    $hari === 0 => $kalimat ? '(hari ini)' : 'Hari ini',
    default => $kalimat ? "({$hari} hari lagi)" : "{$hari} hari lagi",
} }}</span>
