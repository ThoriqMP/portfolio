<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\BadgeController;
use App\Http\Controllers\Admin\SocialLinkController;

// Public Home & SEO
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/cv/download', [PublicController::class, 'downloadCv'])->name('public.cv.download');
Route::get('/projects/{project}', [PublicController::class, 'showProject'])->name('projects.show');
Route::post('/testimonials', [PublicController::class, 'storeTestimonial'])->name('testimonials.store');

// CMS Authentication
Route::get('/cms', [AuthController::class, 'showLogin'])->name('login');
Route::post('/cms/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/cms/logout', [AuthController::class, 'logout'])->name('logout');

// CMS Protected Admin Panel
Route::middleware('auth')->prefix('cms')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/theme', [DashboardController::class, 'switchTheme'])->name('theme.switch');
    Route::post('projects/upload-content-image', [ProjectController::class, 'uploadContentImage'])->name('projects.uploadContentImage');
    Route::resource('projects', ProjectController::class);
    
    // Project Carousel Media & Thumbnail Routes
    Route::post('projects/{project}/upload-media', [ProjectController::class, 'uploadMedia'])->name('projects.uploadMedia');
    Route::delete('projects/{project}/media/{image}', [ProjectController::class, 'deleteMedia'])->name('projects.deleteMedia');
    Route::post('projects/{project}/set-thumbnail/{image}', [ProjectController::class, 'setThumbnail'])->name('projects.setThumbnail');

    // Legacy Media Uploader Routes (compatibility)
    Route::match(['post', 'put'], 'projects/{project}/save-draft', [ProjectController::class, 'saveDraftAndRedirect'])->name('projects.saveDraft');
    Route::post('projects/store-draft-new', [ProjectController::class, 'storeDraftNew'])->name('projects.storeDraftNew');
    Route::get('projects/{project}/media-uploader', [ProjectController::class, 'mediaUploader'])->name('projects.mediaUploader');
    Route::post('projects/{project}/media-uploader/upload', [ProjectController::class, 'uploadMedia']);
    Route::post('projects/{project}/media-uploader/save-layout', [ProjectController::class, 'saveLayout'])->name('projects.saveLayout');
    Route::delete('projects/{project}/media-uploader/{image}', [ProjectController::class, 'deleteMedia']);
    Route::resource('educations', EducationController::class);
    Route::resource('experiences', ExperienceController::class);
    Route::resource('badges', BadgeController::class)->except(['create', 'show', 'edit']);
    Route::resource('socials', SocialLinkController::class)->except(['create', 'show', 'edit']);
    
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/remove-background', [ProfileController::class, 'removeBackground'])->name('profile.removeBackground');
    Route::get('/profile/cv/download', [ProfileController::class, 'downloadCv'])->name('cv.download');
});
