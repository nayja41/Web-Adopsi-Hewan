<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserAdoptController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Admin\HewanController;
use App\Http\Controllers\Admin\AdopsiController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\RiwayatAdopsiController;
use App\Http\Controllers\AdopsiPenggunaController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;

use App\Http\Controllers\Admin\TestimonialController;



/*
|--------------------------------------------------------------------------
| Halaman Publik (User)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'showPage'])->name('about');
Route::get('/gallery', [HomeController::class, 'showPage'])->name('gallery');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/hewan/{id}', [HomeController::class, 'show'])->name('hewan.show');
Route::post('/hewan/{id}/ajukan', [HomeController::class, 'ajukanAdopsi'])->name('hewan.ajukan');

Route::get('/hewan', [HewanController::class, 'semua'])->name('hewan.semua');


/*
|--------------------------------------------------------------------------
| Route Admin: Login / Auth (tanpa proteksi)
| - Ini route untuk menampilkan form login dan proses login/logout.
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
  
});


/*
|--------------------------------------------------------------------------
| Route Admin (dilindungi middleware 'admin.auth')
| - Pastikan middleware 'admin.auth' sudah dibuat dan ter-registrasi.
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/',function(){
        redirect()->route('admin.index');
    });
    Route::get('/dashboard', [AdminController::class, 'index'])->name('index');
    Route::resource('hewan', HewanController::class);
    Route::resource('adopsi', AdopsiController::class);
    Route::resource('blog', AdminBlogController::class);

    Route::post('/adopsi/{id}/verifikasi', [AdopsiController::class, 'verifikasi'])->name('adopsi.verifikasi');
    Route::delete('/adopsi/{id}', [AdopsiController::class, 'hapus'])->name('adopsi.hapus');

    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::post('/setting', [SettingController::class, 'update'])->name('setting.update');

    Route::post('/admin/hewan/{hewan}/update-status', [HewanController::class, 'updateStatus'])
   ->name('hewan.update-status');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
   


    Route::resource('testimonials', TestimonialController::class);
    Route::resource('faqs', \App\Http\Controllers\Admin\FaqController::class);

   Route::post('/logout', function () {
        \Illuminate\Support\Facades\Auth::logout();
        return redirect()->route('admin.login'); // arahkan ke halaman login admin
    })->name('logout');
    



});


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', function () {
    \Illuminate\Support\Facades\Auth::logout();
    return redirect('/'); // arahkan ke halaman utama
})->name('logout');

// Untuk user biasa
Route::middleware('auth')->prefix('user')->group(function () {
    Route::get('/dashboard', [UserAdoptController::class, 'dashboard'])->name('user.dashboard');
});


Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
});



// Untuk user biasa (bukan admin)
Route::middleware('auth')->group(function () {
    Route::post('/hewan/{hewanId}/ajukan', [App\Http\Controllers\Admin\AdopsiController::class, 'ajukan'])
          ->name('hewan.ajukan');
});



 //Route untuk menampilkan form (GET)
Route::get('/hewan/{id}/ajukan', [HewanController::class, 'showAjukanForm'])
    ->name('hewan.ajukan.form')
   ->middleware('auth');
 //Route untuk proses pengajuan (POST) — hanya satu!
Route::post('/hewan/{id}/ajukan', [HewanController::class, 'ajukanAdopsi'])
    ->name('hewan.ajukan')
    ->middleware('auth');

Route::middleware('auth')->post('/hewan/{id}/ajukan', [HewanController::class, 'ajukanAdopsi'])->name('hewan.ajukan');

Route::middleware('auth')->post('/hewan/{id}/ajukan', [HomeController::class, 'ajukanAdopsi'])->name('hewan.ajukan');



// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Detail hewan
Route::get('/hewan/{id}', [HomeController::class, 'show'])->name('hewan.detail');

// ✅ Route untuk proses pengajuan adopsi (INI YANG WAJIB ADA)
Route::middleware('auth')->post('/hewan/{id}/ajukan', [HomeController::class, 'ajukanAdopsi'])
    ->name('hewan.ajukan');


    // routes/web.php
Route::middleware('auth')->group(function () {
    Route::get('/user/profile', [UserAdoptController::class, 'show'])->name('user.dashboard');
    Route::put('/user/profile', [UserAdoptController::class, 'update'])->name('user.dashboard.update');
});

 

