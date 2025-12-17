<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\ClassificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FileController;
use App\Http\Controllers\Admin\IncomingLetterController;
use App\Http\Controllers\AjaxLoadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LetterController;
use App\Http\Controllers\Admin\LetterTypeController;
use App\Http\Controllers\Admin\OutgoingLetterController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Siswa\LaporanController as SiswaLaporanController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

Route::get('/', [AuthController::class, 'showLoginForm'])->name('home');
Route::post('/', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/pengaturan-akun', [AuthController::class, 'edit'])->name('pengaturan-akun.edit');
Route::put('/pengaturan-akun', [AuthController::class, 'update'])->name('pengaturan-akun.update');
Route::get('/search-guru', [AjaxLoadController::class, 'getGuru'])->name('search.guru');
Route::get('/search-siswa', [AjaxLoadController::class, 'getSiswa'])->name('search.siswa');
Route::get('/search-jadwal-pembelajaran', [AjaxLoadController::class, 'getJadwalPembelajaran'])->name('search.jadwal.pembelajaran');
// Route::get('/tests-import', [GuruDashboardController::class, 'import']);
Route::get('admin/siswa/cetak', [LaporanController::class, 'cetakSiswa'])->name('admin.siswa.cetak');
Route::get('admin/nilai/cetak/{semester}', [LaporanController::class, 'cetakNilai'])->name('admin.nilai.cetak');
// Route::get('siswa/nilai/cetak/{semester}', [SiswaLaporanController::class, 'cetakNilai'])->name('siswa.nilai.cetak');
Route::get('/file/{file}/meta', [FileController::class, 'meta']);
Route::get('/file/{file}/review', [FileController::class, 'review']);
Route::get('/file/{file}/download', [FileController::class, 'download']);

Route::middleware(['auth', 'role:1'])->name('admin.')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/letters', [LetterController::class, 'index'])->name('letters.index');
    Route::get('/letters/export-pdf', [LetterController::class, 'exportPdf'])->name('letters.export-pdf');
    Route::resource('/user', UserController::class);
    Route::resource('/letter-type', LetterTypeController::class);
    Route::resource('/classification', ClassificationController::class);
    Route::resource('/incoming-letter', IncomingLetterController::class);
    Route::get('/incoming-letter/upload-file/{incoming_letter}', [IncomingLetterController::class, 'uploadFile'])->name('incoming-letter.upload-file');
    Route::post('/incoming-letter/{incoming_letter}/store', [IncomingLetterController::class, 'storeFile'])->name('incoming-letter.store-file');
    Route::resource('/outgoing-letter', OutgoingLetterController::class);
    Route::get('/outgoing-letter/upload-file/{outgoing_letter}', [OutgoingLetterController::class, 'uploadFile'])->name('outgoing-letter.upload-file');
    Route::post('/outgoing-letter/{outgoing_letter}/store', [OutgoingLetterController::class, 'storeFile'])->name('outgoing-letter.store-file');
    // untuk akun guru dan siswa
    Route::get('/edit-akun/{id}', [AkunController::class, 'edit'])->name('akun.edit');
    Route::put('/ubah-akun/{id}', [AkunController::class, 'updateAkun'])->name('akun.update');
    Route::put('/ubah-password/{id}', [AkunController::class, 'updatePassword'])->name('password.update');
});
