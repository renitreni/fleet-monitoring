<?php

namespace App\Services;

use App\Models\BlogPost;
use Illuminate\Support\Str;

class BlogContentAuditor
{
    private const SIMILARITY_THRESHOLD = 70.0;

    /**
     * @return array<int, array{id: int, title: string, status: string, source: string, views_count: int, reading_time_minutes: int, similar: array<int, array{id: int, title: string, score: float}>, recommendation: string}>
     */
    public function audit(): array
    {
        $posts = BlogPost::query()
            ->orderBy('id')
            ->get([
                'id',
                'title',
                'status',
                'source',
                'views_count',
                'reading_time_minutes',
                'created_by_automation',
            ]);
        $rows = $posts->map(fn (BlogPost $post): array => [
            'id' => $post->id,
            'title' => $post->title,
            'status' => $post->status,
            'source' => $post->source,
            'views_count' => $post->views_count,
            'reading_time_minutes' => $post->readingTimeMinutes(),
            'similar' => [],
            'recommendation' => 'Keep under review',
        ])->all();

        foreach ($rows as $index => &$row) {
            for ($compareIndex = $index + 1; $compareIndex < count($rows); $compareIndex++) {
                $score = $this->similarityScore($row['title'], $rows[$compareIndex]['title']);

                if ($score < self::SIMILARITY_THRESHOLD) {
                    continue;
                }

                $row['similar'][] = [
                    'id' => $rows[$compareIndex]['id'],
                    'title' => $rows[$compareIndex]['title'],
                    'score' => $score,
                ];
                $rows[$compareIndex]['similar'][] = [
                    'id' => $row['id'],
                    'title' => $row['title'],
                    'score' => $score,
                ];
            }
        }
        unset($row);

        foreach ($rows as &$row) {
            $row['recommendation'] = $this->recommendation($row, $posts->firstWhere('id', $row['id']));
        }
        unset($row);

        return $rows;
    }

    /**
     * @param  array<int, string>  $existingTitles
     * @return array{title: string, score: float}|null
     */
    public function closestMatch(string $title, array $existingTitles): ?array
    {
        $closest = null;

        foreach ($existingTitles as $existingTitle) {
            $score = $this->similarityScore($title, $existingTitle);

            if ($score >= self::SIMILARITY_THRESHOLD && ($closest === null || $score > $closest['score'])) {
                $closest = ['title' => $existingTitle, 'score' => $score];
            }
        }

        return $closest;
    }

    public function similarityScore(string $firstTitle, string $secondTitle): float
    {
        $first = $this->normalizeTitle($firstTitle);
        $second = $this->normalizeTitle($secondTitle);

        if ($first === '' || $second === '') {
            return 0.0;
        }

        similar_text($first, $second, $textScore);
        $firstTokens = array_unique(explode(' ', $first));
        $secondTokens = array_unique(explode(' ', $second));
        $sharedTokens = count(array_intersect($firstTokens, $secondTokens));
        $containmentScore = ($sharedTokens / min(count($firstTokens), count($secondTokens))) * 100;

        return round(max($textScore, $containmentScore), 2);
    }

    /**
     * @param  array{id: int, title: string, status: string, source: string, views_count: int, reading_time_minutes: int, similar: array<int, array{id: int, title: string, score: float}>, recommendation: string}  $row
     */
    private function recommendation(array $row, ?BlogPost $post): string
    {
        if ($row['similar'] !== []) {
            return 'Review merge or consolidate';
        }

        if ($row['reading_time_minutes'] <= 2) {
            return 'Expand, consolidate, or remove if thin';
        }

        if ($post?->created_by_automation && $row['views_count'] === 0) {
            return 'Review originality and user value';
        }

        return 'Keep under review';
    }

    private function normalizeTitle(string $title): string
    {
        $normalized = preg_replace('/[^\pL\pN]+/u', ' ', Str::lower($title));

        return trim(preg_replace('/\s+/u', ' ', $normalized ?? '') ?? '');
    }
}
