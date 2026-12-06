<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| GUEST - halaman publik (tanpa login)
|--------------------------------------------------------------------------
| Data dokter yang dikelola admin (tambah / ubah / hapus) tampil di sini:
| beranda menampilkan 3 dokter aktif, "Jadwal Dokter" menampilkan semuanya.
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal-dokter', [HomeController::class, 'schedule'])->name('schedule');
Route::get('/home', fn () => redirect()->route('home'));

/*
|--------------------------------------------------------------------------
| Daftar & login pemilik hewan
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| PEMILIK HEWAN - wajib login sebagai pemilik
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', OwnerDashboardController::class)->name('dashboard');

    // Data hewan: tambah, ubah, hapus
    Route::get('/hewan', [PetController::class, 'index'])->name('pets.index');
    Route::post('/hewan', [PetController::class, 'store'])->name('pets.store');
    Route::get('/hewan/{pet}/ubah', [PetController::class, 'edit'])->name('pets.edit');
    Route::put('/hewan/{pet}', [PetController::class, 'update'])->name('pets.update');
    Route::delete('/hewan/{pet}', [PetController::class, 'destroy'])->name('pets.destroy');

    // Booking 3 langkah (rute statis harus di atas rute {booking})
    Route::get('/booking/baru', [BookingController::class, 'createPet'])->name('booking.create');
    Route::post('/booking/baru', [BookingController::class, 'storePet'])->name('booking.store-pet');
    Route::get('/booking/jadwal', [BookingController::class, 'schedule'])->name('booking.schedule');
    Route::post('/booking/jadwal', [BookingController::class, 'storeSchedule'])->name('booking.store-schedule');
    Route::get('/booking/slot', [BookingController::class, 'slots'])->name('booking.slots');
    Route::get('/booking/konfirmasi', [BookingController::class, 'confirm'])->name('booking.confirm');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/riwayat', [BookingController::class, 'history'])->name('booking.history');

    // Detail, ubah, batalkan, hapus booking
    Route::get('/booking/{booking}/berhasil', [BookingController::class, 'success'])->name('booking.success');
    Route::get('/booking/{booking}/ubah', [BookingController::class, 'edit'])->name('booking.edit');
    Route::post('/booking/{booking}/batal', [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::put('/booking/{booking}', [BookingController::class, 'update'])->name('booking.update');
    Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])->name('booking.destroy');

    // Penilaian dokter
    Route::get('/booking/{booking}/nilai', [RatingController::class, 'create'])->name('rating.create');
    Route::post('/booking/{booking}/nilai', [RatingController::class, 'store'])->name('rating.store');
    Route::get('/booking/{booking}/terima-kasih', [RatingController::class, 'thanks'])->name('rating.thanks');
});

/*
|--------------------------------------------------------------------------
| Sisa rute praktikum (tidak terkait klinik)
|--------------------------------------------------------------------------
*/
Route::get('/mahasiswa', function () {
    return 'Hallo Mahasiswa';
});

Route::get('/pcr', function () {
    return 'Aku mahasiswa politeknik caltex riau';
});

Route::get('/mahasiswa/detail', function () {
    return '<h1>selamat datang</h1><h2>INI ADALAH DETAIL MAHASISWA</h2>';
});

Route::get('/mahasiswa/profil', function () {
    return '<h1>selamat datang</h1><h2>INI ADALAH PROFIL MAHASISWA</h2>';
});

Route::get('/about', function () {
    return view('halaman-about');
});

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/question', [QuestionController::class, 'index'])
    ->name('question.index');
