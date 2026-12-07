<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\YearInReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Response;

class YearInReviewController extends Controller
{
    /**
     * Show the authenticated user's year in review.
     */
    public function show(Request $request, YearInReview $review): Response
    {
        $year = (int) $request->integer('year', now()->year);
        abort_unless($year >= 2000 && $year <= now()->year, 404);

        /** @var User $user */
        $user = $request->user();

        return inertia('YearInReview/Show', [
            'review' => $review->for($user, $year),
            'shareUrl' => $user->year_review_share_token
                ? route('year-review.public', $user->year_review_share_token)
                : null,
            'isOwner' => true,
        ]);
    }

    /**
     * Create (or return) the public share link for the year in review.
     */
    public function share(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->year_review_share_token === null) {
            $user->forceFill(['year_review_share_token' => (string) Str::uuid()])->save();
        }

        return back()->with('success', 'Your year in review share link is ready.');
    }

    /**
     * Disable the public share link.
     */
    public function unshare(Request $request): RedirectResponse
    {
        $request->user()->forceFill(['year_review_share_token' => null])->save();

        return back()->with('success', 'Your year in review share link was disabled.');
    }

    /**
     * Show a shared year in review without authentication.
     */
    public function publicShow(string $token, YearInReview $review): Response
    {
        $user = User::where('year_review_share_token', $token)->firstOrFail();

        return inertia('YearInReview/Show', [
            'review' => $review->for($user, now()->year),
            'shareUrl' => null,
            'isOwner' => false,
        ]);
    }
}
