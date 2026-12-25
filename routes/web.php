<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\LaboratoryController;
use App\Http\Controllers\Admin\LabScheduleController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaboratoryController as PublicLaboratoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/laboratorium', [PublicLaboratoryController::class, 'index'])->name('laboratories.index');
Route::get('/laboratorium/{laboratory}', [PublicLaboratoryController::class, 'show'])->name('laboratories.show');
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post}', [PostController::class, 'show'])->name('posts.show');

/*
|--------------------------------------------------------------------------
| Autentikasi (tanpa registrasi publik)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area terbatas: admin & editor
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('berita', AdminPostController::class)
            ->parameters(['berita' => 'post'])
            ->names('posts')
            ->except('show');

        Route::resource('pengumuman', AnnouncementController::class)
            ->parameters(['pengumuman' => 'announcement'])
            ->names('announcements')
            ->except('show');
    });

/*
|--------------------------------------------------------------------------
| Area terbatas: khusus admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pengguna', UserController::class)
            ->parameters(['pengguna' => 'user'])
            ->names('users')
            ->except('show');

        Route::resource('program-studi', AdminStudyProgramController::class)
            ->parameters(['program-studi' => 'studyProgram'])
            ->names('study-programs')
            ->except('show');

        Route::resource('fasilitas', AdminFacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->names('facilities')
            ->except('show');

        Route::resource('laboratorium', LaboratoryController::class)
            ->parameters(['laboratorium' => 'laboratory'])
            ->names('laboratories')
            ->except('show');

        Route::resource('jadwal-pinjam', LabScheduleController::class)
            ->parameters(['jadwal-pinjam' => 'labSchedule'])
            ->names('lab-schedules')
            ->except('show');

        Route::get('profil-fakultas', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('profil-fakultas', [SettingController::class, 'update'])->name('settings.update');
    });
