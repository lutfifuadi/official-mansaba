<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\AchievementController as AdminAchievementController;
use App\Http\Controllers\Admin\ExtracurricularController as AdminExtracurricularController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\VisitStatController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\language\LanguageController;
use App\Http\Controllers\Admin\DaftarUlangController;
use App\Http\Controllers\Admin\DaftarUlangPeriodeController;
use App\Http\Controllers\Admin\DaftarUlangSiswaController;

// ===================== PUBLIC ROUTES =====================

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/berita', [PublicController::class, 'news'])->name('public.news');
Route::get('/berita/{slug}', [PublicController::class, 'newsDetail'])->name('public.news-detail');
Route::get('/galeri', [PublicController::class, 'galleries'])->name('public.galleries');
Route::get('/prestasi', [PublicController::class, 'achievements'])->name('public.achievements');
Route::get('/ekstrakurikuler', [PublicController::class, 'extracurriculars'])->name('public.extracurriculars');
Route::get('/ekstrakurikuler/{slug}', [PublicController::class, 'extracurricularDetail'])->name('public.extracurricular-detail');
Route::get('/profil', [PublicController::class, 'profile'])->name('public.profile');
Route::get('/layanan', [PublicController::class, 'services'])->name('public.services');
Route::get('/layanan/{slug}', [PublicController::class, 'serviceDetail'])->name('public.services.detail');

// ===================== ADMIN ROUTES (Jetstream / Fortify handles auth) =====================

Route::middleware(['auth:web'])->get('/user/profile', function () {
    return redirect()->route('admin.profile');
});

Route::middleware(['auth:web', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'))->name('index');
    Route::get('/dasbor', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/kata-sandi', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::resource('berita', AdminNewsController::class)->names('news')->parameters(['berita' => 'id'])->middleware('role:super_admin,admin,operator,editor');
    Route::resource('galeri', AdminGalleryController::class)->names('galleries')->parameters(['galeri' => 'id'])->middleware('role:super_admin,admin');
    Route::resource('prestasi', AdminAchievementController::class)->names('achievements')->parameters(['prestasi' => 'id'])->middleware('role:super_admin,admin,editor');
    Route::resource('ekstrakurikuler', AdminExtracurricularController::class)->names('extracurriculars')->parameters(['ekstrakurikuler' => 'id'])->middleware('role:super_admin,admin,operator');

    Route::get('/pengaturan', [SettingController::class, 'index'])->middleware('role:super_admin,admin')->name('settings.index');
    Route::put('/pengaturan', [SettingController::class, 'update'])->middleware('role:super_admin,admin')->name('settings.update');

    Route::get('/tema', [ThemeController::class, 'index'])->middleware('role:super_admin,admin')->name('theme.index');
    Route::put('/tema', [ThemeController::class, 'update'])->middleware('role:super_admin,admin')->name('theme.update');

    Route::resource('layanan', ServiceController::class)->names('services')->parameters(['layanan' => 'id'])->middleware('role:super_admin,admin,operator');

    Route::resource('pengguna', UserController::class)->names('users')->parameters(['pengguna' => 'id'])->middleware('role:super_admin');

    Route::get('/statistik', [VisitStatController::class, 'index'])->middleware('role:super_admin,admin,operator')->name('visits.index');
    Route::delete('/statistik/atur-ulang', [VisitStatController::class, 'reset'])->middleware('role:super_admin')->name('visits.reset');

    Route::resource('pengumuman', AnnouncementController::class)->names('announcements')->parameters(['pengumuman' => 'id'])->middleware('role:super_admin,admin,operator');

    Route::delete('/galeri/gambar/{id}', [App\Http\Controllers\Admin\GalleryController::class, 'deleteImage'])->middleware('role:super_admin,admin')->name('galleries.image.delete');

    Route::post('/unggah/gambar', [App\Http\Controllers\Admin\UploadController::class, 'image'])->middleware('role:super_admin,admin,operator,editor')->name('upload.image');

    Route::get('/menu', [App\Http\Controllers\Admin\MenuController::class, 'index'])->middleware('role:super_admin,admin')->name('menus.index');
    Route::post('/menu', [App\Http\Controllers\Admin\MenuController::class, 'store'])->middleware('role:super_admin,admin')->name('menus.store');

    // ===================== DAFTAR ULANG SISWA LAMA =====================
    // Halaman daftar periksa, dasbor pemantauan, impor, atur ulang, hapus, dan periode: role admin, operator, super_admin
    Route::middleware('role:super_admin,admin,operator')->group(function () {
        // Letakkan route statis & resource siswa sebelum route wildcard {siswa_id}
        Route::get('/daftar-ulang/dasbor', [DaftarUlangController::class, 'dashboard'])->name('daftar-ulang.dashboard');
        Route::get('/daftar-ulang/statistik', [DaftarUlangController::class, 'stats'])->name('daftar-ulang.stats');
        Route::get('/daftar-ulang/periode', [DaftarUlangPeriodeController::class, 'index'])->name('daftar-ulang-periode.index');
        Route::post('/daftar-ulang/periode', [DaftarUlangPeriodeController::class, 'store'])->name('daftar-ulang-periode.store');
        Route::post('/daftar-ulang/impor', [DaftarUlangSiswaController::class, 'import'])->name('daftar-ulang.import');
        Route::post('/daftar-ulang/atur-ulang', [DaftarUlangController::class, 'reset'])->name('daftar-ulang.reset');

        // Siswa CRUD -> /admin/daftar-ulang/siswa
        Route::resource('daftar-ulang/siswa', DaftarUlangSiswaController::class)
            ->names('daftar-ulang-siswa')
            ->parameters(['siswa' => 'id']);

        Route::get('/daftar-ulang', [DaftarUlangController::class, 'index'])->name('daftar-ulang.index');
        Route::post('/daftar-ulang/{siswa_id}/daftar-periksa', [DaftarUlangController::class, 'updateChecklist'])->name('daftar-ulang.update-checklist');
    });
});

// ===================== SITEMAP =====================
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index']);

// ===================== LOCALE ROUTE =====================

Route::get('/lang/{locale}', [LanguageController::class, 'swap'])->name('lang.swap');
