# SEVokasi

Aplikasi Laravel untuk katalog ruangan, jadwal ketersediaan, dan pengajuan peminjaman fasilitas.

## Database

Aplikasi memakai MySQL melalui Laragon dan PHPMyAdmin.

- Database: `sevokasi`
- Host: `127.0.0.1`
- Port: `3306`
- PHPMyAdmin: buka Laragon, pilih menu Database, atau `http://localhost/phpmyadmin`

Konfigurasi database terdapat pada `.env`.

## Menjalankan aplikasi

```powershell
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Buka:

- Aplikasi: `http://127.0.0.1:8000`
- PHPMyAdmin: `http://localhost/phpmyadmin`

## Mengelola data

Ruangan dapat dikelola melalui dashboard administrator atau langsung pada tabel `rooms` di PHPMyAdmin.

Tabel utama:

- `rooms`: katalog ruangan
- `room_availability_snapshots`: jadwal ketersediaan
- `bookings`: pengajuan peminjaman
- `users`: akun pengguna dan administrator

Tidak ada data ruangan contoh yang disisipkan oleh seeder.
