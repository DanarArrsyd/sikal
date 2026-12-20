<?php

return [

    // Alamat dasar yang ditanam di QR label. HP tidak bisa membuka localhost, jadi isi dengan
    // alamat komputer ini di jaringan, misalnya http://192.168.1.10:8000 (ADR-008).
    'qr_url' => env('QR_URL') ?: env('APP_URL', 'http://localhost:8000'),

];
