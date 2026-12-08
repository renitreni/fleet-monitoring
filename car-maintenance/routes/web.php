<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountNotificationsController;
use App\Http\Controllers\AccountPasswordController;
use App\Http\Controllers\AdminAnalyticsController;
use App\Http\Controllers\AdminBlogPostController;
use App\Http\Controllers\AdminMapDesignController;
use App\Http\Controllers\AdminTripController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CarMileageController;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentsController;
use App\Http\Controllers\FuelLogsController;
use App\Http\Controllers\MaintenanceRecordsController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\OilChangesController;
use App\Http\Controllers\OilSuggestionsController;
use App\Http\Controllers\PremiumController;
use App\Http\Controllers\RouteCatalogController;
use App\Http\Controllers\SitePageController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\TripTrackingController;
use App\Http\Controllers\YearInReviewController;
use App\Http\Middleware\PrivateTripResponse;
use App\Models\BlogPost;
use App\Services\TripStandings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (TripStandings $standings) {
    $recentPosts = BlogPost::query()
        ->published()
        ->select([
            'id',
            'byline',
            'title',
            'slug',
            'excerpt',
            'published_at',
            'cover_image',
            'reading_time_minutes',
        ])
        ->orderByDesc('published_at')
        ->orderByDesc('id')
        ->limit(3)
        ->get()
        ->map(fn (BlogPost $post): array => [
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'author_name' => $post->bylineName(),
            'published_at' => $post->published_at->toIso8601String(),
            'reading_time' => $post->readingTimeMinutes(),
            'url' => route('blog.show', $post->slug),
            'cover_image_url' => $post->coverImageUrl(),
        ]);

    return inertia('Welcome', [
        'publicTrips' => $standings->publicTrips(),
        'recentPosts' => $recentPosts,
        'schema' => [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    'name' => 'Motologic',
                    'url' => route('home'),
                ],
                [
                    '@type' => 'SoftwareApplication',
                    'name' => 'Motologic',
                    'url' => route('home'),
                    'applicationCategory' => 'UtilitiesApplication',
                    'operatingSystem' => 'Web',
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => '0',
                        'priceCurrency' => 'USD',
                    ],
                    'description' => 'Free car maintenance tracker: mileage logs, oil-change reminders, and AI engine-oil recommendations tailored to your vehicle.',
                ],
            ],
        ],
    ]);
})->name('home');

Route::get('/ads.txt', function () {
    $client = config('services.adsense.client_id');
    abort_unless($client, 404);

    return response('google.com, '.str_replace('ca-', '', $client).', DIRECT, f08c47fec0942fa0'."\n", 200, ['Content-Type' => 'text/plain']);
})->name('ads.txt');

foreach (SitePageController::PAGES as $sitePage) {
    Route::get('/'.$sitePage, SitePageController::class)
        ->defaults('page', $sitePage)
        ->middleware('cache.public')
        ->name($sitePage);
}

Route::get('/routes', [RouteCatalogController::class, 'index'])->middleware(PrivateTripResponse::class)->name('routes.index');
Route::get('/routes/{trip}', [RouteCatalogController::class, 'show'])->middleware(PrivateTripResponse::class)->name('routes.show');
Route::get('/blog', [BlogController::class, 'index'])->middleware('cache.public')->name('blog.index');
Route::get('/blog/feed.xml', [BlogController::class, 'feed'])->middleware('noindex')->name('blog.feed');
Route::get('/blog/sitemap.xml', [BlogController::class, 'sitemap'])->name('blog.sitemap');
Route::get('/blog/tag/{blogTag:slug}', [BlogController::class, 'tag'])->middleware('cache.public')->name('blog.tag');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->middleware('cache.public')->name('blog.show');

Route::get('/review/{token}', [YearInReviewController::class, 'publicShow'])
    ->middleware('noindex')
    ->name('year-review.public');

Route::middleware(['guest'])->group(function () {
    Route::middleware(['noindex'])->group(function () {
        Route::get('/login', fn () => inertia('Auth/Login'))->name('login');
        Route::get('/register', function (Request $request) {
            if ($code = $request->query('ref')) {
                $request->session()->put('referral_code', substr((string) $code, 0, 32));
            }

            return inertia('Auth/Register');
        })->name('register');
        Route::get('/forgot-password', fn (Request $request) => inertia('Auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
        ]))->name('password.request');
        Route::get('/reset-password/{token}', fn (Request $request, string $token) => inertia('Auth/ResetPassword', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]))->name('password.reset');
    });

    Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect'])
        ->name('social.redirect');
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
        ->name('social.callback');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/premium', [PremiumController::class, 'show'])->name('premium.show');
    Route::get('/year-in-review', [YearInReviewController::class, 'show'])->name('year-review.show');
    Route::post('/year-in-review/share', [YearInReviewController::class, 'share'])
        ->middleware('throttle:10,1')->name('year-review.share');
    Route::delete('/year-in-review/share', [YearInReviewController::class, 'unshare'])->name('year-review.unshare');
    Route::get('/admin/analytics', [AdminAnalyticsController::class, 'index'])->name('admin.analytics.index');
    Route::get('/admin/analytics/export', [AdminAnalyticsController::class, 'export'])->name('admin.analytics.export');
    Route::get('/account', [AccountController::class, 'show'])->middleware(PrivateTripResponse::class)->name('account.show');
    Route::post('/account/password/email', [AccountPasswordController::class, 'store'])->middleware('throttle:5,1')->name('account.password.email');
    Route::put('/account/password', [AccountPasswordController::class, 'update'])->middleware('throttle:5,1')->name('account.password.update');
    Route::put('/account/notifications', [AccountNotificationsController::class, 'update'])->name('account.notifications.update');

    Route::resource('cars', CarsController::class);

    Route::post('cars/{car}/oil-changes', [OilChangesController::class, 'store'])
        ->name('cars.oil-changes.store');
    Route::put('cars/{car}/oil-changes/{oilChange}', [OilChangesController::class, 'update'])
        ->name('cars.oil-changes.update');

    Route::post('cars/{car}/maintenance-records', [MaintenanceRecordsController::class, 'store'])
        ->name('cars.maintenance-records.store');
    Route::delete('cars/{car}/maintenance-records/{maintenanceRecord}', [MaintenanceRecordsController::class, 'destroy'])
        ->name('cars.maintenance-records.destroy');

    Route::post('cars/{car}/fuel-logs', [FuelLogsController::class, 'store'])
        ->name('cars.fuel-logs.store');
    Route::delete('cars/{car}/fuel-logs/{fuelLog}', [FuelLogsController::class, 'destroy'])
        ->name('cars.fuel-logs.destroy');

    Route::post('cars/{car}/documents', [DocumentsController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('cars.documents.store');
    Route::get('cars/{car}/documents/{document}/download', [DocumentsController::class, 'download'])
        ->name('cars.documents.download');
    Route::delete('cars/{car}/documents/{document}', [DocumentsController::class, 'destroy'])
        ->name('cars.documents.destroy');

    Route::put('cars/{car}/mileage', [CarMileageController::class, 'update'])
        ->name('cars.mileage.update');

    Route::get('cars/{car}/oil-suggestions', [OilSuggestionsController::class, 'index'])
        ->name('cars.oil-suggestions.index');
    Route::post('cars/{car}/oil-suggestions/generate', [OilSuggestionsController::class, 'generate'])
        ->middleware('throttle:5,1')
        ->name('cars.oil-suggestions.generate');

    Route::get('/notifications', [NotificationsController::class, 'index'])
        ->name('notifications.index');
    Route::get('/api/notifications/recent', [NotificationsController::class, 'recent'])
        ->name('notifications.recent');
    Route::post('/notifications/{id}/read', [NotificationsController::class, 'markAsRead'])
        ->name('notifications.read');
});

Route::middleware(['auth', PrivateTripResponse::class])->group(function () {
    Route::post('/routes/{trip}/join', [RouteCatalogController::class, 'join'])->middleware('throttle:10,1')->name('routes.join');
    Route::post('/trips/{trip}/cancel', [TripTrackingController::class, 'cancel'])->name('trips.cancel');
    Route::get('/admin/map-settings', [AdminMapDesignController::class, 'show'])->name('admin.map-settings.show');
    Route::put('/admin/map-settings', [AdminMapDesignController::class, 'update'])->name('admin.map-settings.update');
    Route::get('/admin/trips', [AdminTripController::class, 'index'])->name('admin.trips.index');
    Route::post('/admin/trips', [AdminTripController::class, 'store'])->middleware('throttle:10,1')->name('admin.trips.store');
    Route::patch('/admin/trips/{trip}', [AdminTripController::class, 'update'])->name('admin.trips.update');
    Route::get('/admin/blog/{blogPost}/preview', [AdminBlogPostController::class, 'show'])->name('admin.blog.preview');
    Route::resource('/admin/blog', AdminBlogPostController::class)
        ->parameters(['blog' => 'blogPost'])
        ->except(['show'])
        ->names('admin.blog');
    Route::get('/trips', [TripController::class, 'index'])->name('trips.index');
    Route::get('/trips/invitations/{token}', [TripController::class, 'invite'])->name('trips.invite');
    Route::post('/trips/invitations/{token}', [TripController::class, 'join'])->middleware('throttle:10,1')->name('trips.join');
    Route::get('/trips/{trip}', [TripController::class, 'show'])->name('trips.show');
    Route::post('/trips/{trip}/start', [TripTrackingController::class, 'start'])->middleware('throttle:10,1')->name('trips.start');
    Route::post('/trips/{trip}/stop', [TripTrackingController::class, 'stop'])->name('trips.stop');
    Route::post('/trips/{trip}/locations', [TripTrackingController::class, 'store'])->middleware('throttle:30,1')->name('trips.location');
    Route::post('/trips/{trip}/leave', [TripController::class, 'leave'])->name('trips.leave');
    Route::patch('/trips/{trip}/consent', [TripController::class, 'consent'])->name('trips.consent');
});
