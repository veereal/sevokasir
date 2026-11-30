<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:ruang-ipb', function () {
    $this->info('SEVokasi — portal mandiri untuk pengajuan peminjaman ruangan.');
})->purpose('Menampilkan identitas aplikasi SEVokasi');
