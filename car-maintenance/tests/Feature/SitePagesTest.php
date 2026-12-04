<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Ssr\HttpGateway;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('pages')]
    public function test_guests_can_view_site_pages(string $page): void
    {
        $this->get('/'.$page)
            ->assertOk()
            ->assertInertia(fn (Assert $inertia) => $inertia->component('Legal/Show')->where('page', $page));

        $gateway = app(HttpGateway::class);
        $disabled = new \ReflectionProperty($gateway, 'disabled');
        $this->assertFalse($disabled->getValue($gateway)());
    }

    public function test_sitemap_lists_site_pages(): void
    {
        $this->get('/blog/sitemap.xml')->assertOk()->assertSee(route('privacy'), false);
    }

    public static function pages(): array
    {
        return [['about'], ['contact'], ['privacy'], ['terms']];
    }
}
