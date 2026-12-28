<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CmsLocaleController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\FormSubmissionController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TeamMemberController as AdminTeamController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UploadController;
use Illuminate\Support\Facades\Route;

/*
| CMS routes — mounted at domain root on cms.meowmatrix.eu when CMS_HOST is set,
| or under /admin on the public host when CMS_HOST is empty (local/dev).
*/

Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth')->group(function () {
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('cms-locale/{locale}', CmsLocaleController::class)->name('cms-locale');
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('services', AdminServiceController::class)->except(['show']);
    Route::resource('portfolio', AdminPortfolioController::class)
        ->parameters(['portfolio' => 'portfolio'])
        ->except(['show']);
    Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
    Route::resource('team', AdminTeamController::class)
        ->parameters(['team' => 'team'])
        ->except(['show']);
    Route::resource('faq', AdminFaqController::class)->except(['show']);
    Route::resource('blog', AdminBlogPostController::class)->except(['show']);

    Route::get('submissions', [FormSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('submissions/{submission}', [FormSubmissionController::class, 'show'])->name('submissions.show');
    Route::post('submissions/{submission}/reviewed', [FormSubmissionController::class, 'markReviewed'])->name('submissions.reviewed');

    Route::post('uploads', [UploadController::class, 'store'])->name('uploads.store');
});
