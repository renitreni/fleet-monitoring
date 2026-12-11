<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdvertisingTest extends TestCase
{
    use RefreshDatabase;
    public function test_application_shell_loads_both_adsterra_formats_exactly_once(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSee('<script data-cfasync="false" src="https://abscloud.org/1/a46a44bcb54b48d1e4c8cd792a51c90a"></script>', false)
            ->assertSee('<script data-cfasync="false" src="https://bauval.org/14/f639aab369278bf851f7ad5ee2435ef8"></script>', false)
            ->assertDontSee('adsense-client', false)
            ->assertDontSee('adsbygoogle', false)
            ->assertDontSee('pagead2.googlesyndication.com', false);

        $this->assertSame(1, substr_count($response->getContent(), 'https://abscloud.org/1/a46a44bcb54b48d1e4c8cd792a51c90a'));
        $this->assertSame(1, substr_count($response->getContent(), 'https://bauval.org/14/f639aab369278bf851f7ad5ee2435ef8'));
    }

    public function test_adsense_ads_txt_route_is_removed(): void
    {
        $this->get('/ads.txt')->assertNotFound();
    }
}
