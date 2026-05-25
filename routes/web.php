<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\FoundationProfileController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\InstitutionAchievementController;
use App\Http\Controllers\Admin\InstitutionController;
use App\Http\Controllers\Admin\InstitutionEventController;
use App\Http\Controllers\Admin\InstitutionProgramController;
use App\Http\Controllers\Admin\InstitutionStaffController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\InstitutionController as Publik;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PpdbController;
use App\Models\FoundationProfile;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Institution;
use App\Models\InstitutionStaff;
use App\Models\News;
use App\Models\PpdbRegistration;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $heroSlides = HeroSlide::where('is_active', true)
        ->latest()
        ->get();

    $institutions = Institution::where('is_active', true)
        ->latest()
        ->take(4)
        ->get();

    $latestNews = News::where('is_published', true)
        ->latest('published_at')
        ->take(3)
        ->get();

    $latestGalleries = Gallery::where('is_published', true)
        ->latest()
        ->take(5)
        ->get();

    $stats = [
        'institutions' => Institution::where('is_active', true)->count(),
        'students' => PpdbRegistration::count(),
        'staff' => InstitutionStaff::where('is_active', true)->count(),
    ];

    return view('home', compact(
        'heroSlides',
        'institutions',
        'latestNews',
        'latestGalleries',
        'stats'
    ));
});

Route::get('/tentang-yayasan', function () {
    $profile = FoundationProfile::first();

    return view('pages.about', compact('profile'));
})->name('about');

Route::get('/lembaga/{institution:slug}', [Publik::class, 'show'])
    ->name('institutions.show');


Route::resource('/admin/institutions', InstitutionController::class)
    ->names('admin.institutions');
Route::view('/majelis-taklim', 'pages.majelis-taklim');
Route::view('/madrasah-diniyah', 'pages.madrasah-diniyah');
Route::view('/ra', 'pages.ra');
Route::view('/kontak', 'pages.kontak');
Route::resource('/admin/hero', HeroSlideController::class)
    ->names('admin.hero');

Route::get('/admin/settings', [WebsiteSettingController::class, 'edit'])
    ->name('admin.settings.edit');

Route::put('/admin/settings', [WebsiteSettingController::class, 'update'])
    ->name('admin.settings.update');

Route::get('/admin/foundation-profile', [FoundationProfileController::class, 'edit'])
    ->name('admin.foundation-profile.edit');

Route::put('/admin/foundation-profile', [FoundationProfileController::class, 'update'])
    ->name('admin.foundation-profile.update');
/*
|--------------------------------------------------------------------------
| BERITA PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/berita', [NewsController::class, 'index'])
    ->name('news.index');

Route::get('/berita/{news:slug}', [NewsController::class, 'show'])
    ->name('news.show');


Route::resource('/admin/gallery', GalleryController::class)
    ->names('admin.gallery');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
/*
|--------------------------------------------------------------------------
| PPDB PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/ppdb', [PpdbController::class, 'index'])
    ->name('ppdb.index');

Route::post('/ppdb', [PpdbController::class, 'store'])
    ->name('ppdb.store');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'authenticate'])
    ->name('admin.authenticate');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/
Route::resource('/admin/institution-staff', InstitutionStaffController::class)
    ->names('admin.institution-staff');
Route::middleware(['admin'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
Route::resource('/admin/institution-programs', InstitutionProgramController::class)
    ->names('admin.institution-programs');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

        Route::resource('/admin/institution-achievements', InstitutionAchievementController::class)
    ->names('admin.institution-achievements');
    /*
    |--------------------------------------------------------------------------
    | PPDB ADMIN
    |--------------------------------------------------------------------------
    */
Route::resource('/admin/institution-events', InstitutionEventController::class)
    ->names('admin.institution-events');
    Route::get('/admin/ppdb', [PpdbController::class, 'admin'])
        ->name('admin.ppdb.index');

    Route::get('/admin/ppdb/{registration}', [PpdbController::class, 'show'])
        ->name('admin.ppdb.show');

    Route::patch('/admin/ppdb/{registration}/status', [PpdbController::class, 'updateStatus'])
        ->name('admin.ppdb.update-status');

    /*
    |--------------------------------------------------------------------------
    | NEWS ADMIN
    |--------------------------------------------------------------------------
    */
    Route::post('/admin/news/upload-image', [AdminNewsController::class, 'uploadImage'])
    ->name('admin.news.upload-image');
    Route::resource('/admin/news', AdminNewsController::class)
        ->names('admin.news');


        Route::resource('/admin/downloads', DownloadController::class)
    ->names('admin.downloads');
    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/admin/logout', [AuthController::class, 'logout'])
        ->name('admin.logout');
});