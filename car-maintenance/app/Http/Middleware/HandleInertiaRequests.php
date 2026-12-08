<?php

namespace App\Http\Middleware;

use App\Http\Controllers\SitePageController;
use App\Services\MapDesigns;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        Inertia::disableSsr(fn (): bool => ! config('inertia.ssr.enabled', true)
            || ! $request->routeIs(
                'home',
                'blog.index',
                'blog.show',
                'blog.tag',
                'routes.index',
                'routes.show',
                'login',
                'register',
                'password.request',
                'password.reset',
                ...SitePageController::PAGES,
            ));

        return [
            ...parent::share($request),
            'mapDesigns' => Inertia::always(fn () => (new MapDesigns)->available()),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'country' => $request->user()->country,
                    'plan' => $request->user()->plan,
                    'is_premium' => $request->user()->isPremium(),
                    'premium_trial_ends_at' => $request->user()->premium_trial_ends_at?->toIso8601String(),
                    'phone' => $request->user()->phone,
                    'sms_reminders' => (bool) $request->user()->sms_reminders,
                    'is_analytics_admin' => $request->user()->is_analytics_admin,
                    'is_blog_admin' => $request->user()->is_blog_admin,
                    'is_trip_admin' => $request->user()->is_trip_admin,
                ] : null,
            ],
            'flash' => [
                'message' => $request->session()->get('message'),
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
        ];
    }
}
