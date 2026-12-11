<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MaintenancePlannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_the_public_maintenance_planner(): void
    {
        $this->get(route('tools.maintenance-planner'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('MaintenancePlanner')
                ->where('canonicalUrl', route('tools.maintenance-planner')));
    }

    public function test_blog_sitemap_includes_the_maintenance_planner(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('tools.maintenance-planner'))
            ->assertSee(route('editorial'));

        $this->get(route('blog.sitemap'))->assertOk();
    }
}
