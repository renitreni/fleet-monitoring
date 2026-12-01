<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class SitePageController extends Controller
{
    public const PAGES = ['about', 'contact', 'privacy', 'terms'];

    public function __invoke(string $page): Response
    {
        abort_unless(in_array($page, self::PAGES, true), 404);

        return Inertia::render('Legal/Show', [
            'page' => $page,
            'url' => route($page),
            'contactEmail' => config('app.contact_email'),
            'updatedAt' => '2026-12-01',
        ]);
    }
}
