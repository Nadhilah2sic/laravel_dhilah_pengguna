# KHP Vet — Sistem Booking Klinik Hewan

Aplikasi web booking klinik hewan (Laravel 13 + Blade + Tailwind CSS 4 + MySQL), dibuat mengikuti desain
"Pemilik desktop": beranda, registrasi, login, dashboard, form booking 3 langkah, detail booking,
dan penilaian dokter.

> **Catatan:** project ini **hanya berisi tampilan pelanggan (pemilik hewan)**. Panel admin sudah dipisah
> dan tidak ada lagi di sini. Akun dengan peran `admin` tidak dapat login di aplikasi ini. Data dokter, jadwal,
> status booking, dan nomor antrian dikelola oleh aplikasi admin dan dibaca dari database yang sama.

## Fitur

**Pemilik hewan**
- Beranda (landing), registrasi, login/logout
- Dashboard: statistik, kunjungan terdekat + nomor antrian, daftar hewan kesayangan
- Form booking 3 langkah: Data hewan → Dokter & jadwal → Konfirmasi
  - pilih hewan tersimpan atau tambah hewan baru (otomatis tersimpan)
  - jam kosong dihitung dari jadwal dokter; jam yang sudah diambil tidak muncul
- Halaman "Booking berhasil", detail booking (menunggu / disetujui + nomor antrian / ditolak / dibatalkan / selesai)
- Batalkan booking, riwayat booking dengan filter status
- Penilaian dokter (bintang 1–5 + ulasan) → halaman terima kasih
- Jadwal dokter (publik)
- **Kelola data hewan: tambah, ubah, hapus**
- **Ubah booking** (dokter / tanggal / jam / keluhan) selama masih *menunggu konfirmasi*
- **Hapus booking** dari riwayat (hanya yang *dibatalkan* atau *ditolak*)

## Cara menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL kosong bernama `khp_vet` (sesuaikan `DB_*` di `.env` bila perlu), lalu:

```bash
php artisan migrate --seed
npm install
npm run dev          # terminal 1
php artisan serve    # terminal 2  → http://localhost:8000
```

Untuk produksi / bila tidak ingin menjalankan `npm run dev`: `npm run build` (cukup sekali, lalu hanya `php artisan serve`).


## Urutan setup agar booking & jadwal dokter berjalan

1. Nyalakan MySQL (Laragon → Start All), pastikan database `khp_vet` ada.
2. `php artisan migrate` lalu `php artisan db:seed` (mengisi 3 dokter + jadwal + 1 pemilik contoh; aman diulang).
3. `npm run build` (wajib setelah ada perubahan tampilan).
4. Pastikan (lewat aplikasi admin atau seeder) ada dokter berstatus *aktif* dengan minimal satu hari praktik.
5. Login sebagai pemilik → buat booking. Jam hanya muncul pada hari praktik dokter.

## Pemecahan masalah

**Error `Unable to locate file in Vite manifest: resources/css/app.css`**
Artinya aset CSS/JS belum di-build. Jalankan salah satu:
```bash
npm install
npm run build     # sekali saja, setelah itu cukup php artisan serve
# atau, saat mengembangkan:
npm run dev       # biarkan terminal ini tetap terbuka
```
Jika Anda mengubah tampilan (file di `resources/`), jalankan `npm run build` lagi.

**Error koneksi database (`SQLSTATE[HY000] [1049] Unknown database`)**
Buat database `khp_vet` terlebih dahulu (Laragon → Database → buat baru), pastikan MySQL menyala, lalu `php artisan migrate --seed`.

## Akun contoh (dari seeder)

| Peran | Email | Kata sandi |
|-------|-------|-----------|
| Pemilik | nadhila@khpvet.test | password |

Ganti kata sandi ini sebelum dipakai di server sungguhan.

## Alur uji cepat
1. Login sebagai pemilik → **Buat Booking Baru** → ikuti 3 langkah → kirim.
2. Booking berstatus *menunggu*; setelah disetujui di aplikasi admin, detail booking menampilkan nomor antrian.
3. Setelah kunjungan selesai, pemilik → detail booking → **Beri Penilaian**.

Jalankan tes: `php artisan test`

## Struktur singkat
- `app/Models` — User, Pet, Doctor, DoctorSchedule, Booking, Rating
- `app/Http/Controllers` — Auth, Home, OwnerDashboard, Pet, Booking, Rating
- `app/Http/Middleware/EnsureRole.php` — pembatas akses peran `owner`
- `config/clinic.php` — nama, alamat, nomor WhatsApp klinik (ubah sesuai kebutuhan)
- `resources/views` — Blade; `booking/` untuk wizard
