<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Services\BlogContentAuditor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogContentAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_finds_overlapping_posts_in_both_directions(): void
    {
        $first = BlogPost::factory()->published()->create([
            'title' => 'Inspecting Serpentine Belt Tension and Pulley Wear',
        ]);
        $second = BlogPost::factory()->published()->create([
            'title' => 'Inspecting Serpentine Belt Tension and Pulley Wear',
            'slug' => 'serpentine-belt-second-guide',
        ]);
        BlogPost::factory()->published()->create([
            'title' => 'Planning a Safe Family Road Trip',
        ]);

        $rows = app(BlogContentAuditor::class)->audit();

        $this->assertSame($second->id, $rows[0]['similar'][0]['id']);
        $this->assertSame($first->id, $rows[1]['similar'][0]['id']);
        $this->assertSame('Review merge or consolidate', $rows[0]['recommendation']);
        $this->assertSame([], $rows[2]['similar']);
    }

    public function test_closest_match_does_not_flag_unrelated_titles(): void
    {
        $auditor = app(BlogContentAuditor::class);

        $match = $auditor->closestMatch('How to Check Engine Oil', [
            'How to Check Engine Oil Safely',
            'Planning a Safe Family Road Trip',
        ]);
        $unrelated = $auditor->closestMatch('Replacing Windshield Wipers', [
            'Planning a Safe Family Road Trip',
        ]);

        $this->assertSame('How to Check Engine Oil Safely', $match['title']);
        $this->assertNull($unrelated);
    }

    public function test_audit_command_reports_flags_without_modifying_posts(): void
    {
        $post = BlogPost::factory()->published()->create([
            'title' => 'Inspecting Serpentine Belt Tension and Pulley Wear',
        ]);
        BlogPost::factory()->published()->create([
            'title' => 'Inspecting Serpentine Belt Tension and Pulley Wear',
            'slug' => 'serpentine-belt-second-guide',
        ]);

        $this->artisan('blog:audit-content')
            ->expectsOutputToContain('Audited 2 post(s): 2 flagged. Review recommendations are non-destructive.')
            ->assertSuccessful();

        $this->assertSame(2, BlogPost::count());
        $this->assertSame('published', $post->fresh()->status);
    }
}
