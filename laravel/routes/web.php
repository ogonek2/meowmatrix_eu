<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\FormSubmissionController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TeamMemberController as AdminTeamController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\BriefController;
use App\Http\Controllers\Site\ConsultationController;
use App\Http\Controllers\Site\CookieConsentController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PortfolioController;
use App\Http\Controllers\Site\RobotsController;
use App\Http\Controllers\Site\ServiceController;
use App\Http\Controllers\Site\SitemapController;
use App\Http\Controllers\Site\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}/{child?}', [ServiceController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->where('child', '[A-Za-z0-9\-]+')
    ->name('services.show');

Route::get('/cases', [PortfolioController::class, 'index'])->name('cases.index');
Route::get('/cases/{slug}', [PortfolioController::class, 'show'])->name('cases.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('blog.show');

Route::get('/team', [TeamController::class, 'index'])->name('team.index');
Route::get('/team/{slug}', [TeamController::class, 'show'])->name('team.show');

Route::get('/how-we-work', [PageController::class, 'howWeWork'])->name('how-we-work');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/brief', [BriefController::class, 'show'])->name('brief');
Route::post('/brief', [BriefController::class, 'store'])->middleware('throttle:8,1')->name('brief.store');
Route::post('/consultation', [ConsultationController::class, 'store'])->middleware('throttle:8,1')->name('consultation.store');
Route::post('/cookie-consent', [CookieConsentController::class, 'store'])->name('cookie.consent');

Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('terms');
Route::get('/cookie-policy', [PageController::class, 'cookies'])->name('cookies');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');

Route::redirect('/portfolio', '/cases', 301);
Route::redirect('/portfolio/{slug}', '/cases/{slug}', 301);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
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
});
