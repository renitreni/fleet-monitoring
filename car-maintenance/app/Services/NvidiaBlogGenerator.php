<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;
use JsonException;
use RuntimeException;

class NvidiaBlogGenerator
{
    /**
     * Generate a validated, original automotive article.
     *
     * @param  array<int, string>  $excludedTitles
     * @param  array<int, array{title: string, excerpt: string}>  $existingArticles
     * @return array{title: string, excerpt: string, body_markdown: string, seo_title: string, meta_description: string, tags: array<int, string>}
     */
    public function generate(array $excludedTitles = [], array $existingArticles = []): array
    {
        $apiKey = config('blog.ai.api_key');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            throw new RuntimeException('NVIDIA API key is not configured. Set NVIDIA_API_KEY.');
        }

        $attempts = max(1, (int) config('blog.ai.attempts'));
        $failures = [];

        for ($attempt = 1; $attempt <= $attempts; $attempt++) {
            try {
                return $this->attemptGeneration($apiKey, $excludedTitles, $existingArticles);
            } catch (RuntimeException $exception) {
                $failures[] = "attempt {$attempt}: {$exception->getMessage()}";

                if ($attempt < $attempts) {
                    Sleep::for((int) config('blog.ai.retry_delay'))->seconds();
                }
            }
        }

        throw new RuntimeException(
            "NVIDIA article generation failed after {$attempts} attempt(s). ".implode(' | ', $failures),
            previous: $exception,
        );
    }

    /**
     * @param  array<int, string>  $excludedTitles
     * @param  array<int, array{title: string, excerpt: string}>  $existingArticles
     * @return array{title: string, excerpt: string, body_markdown: string, seo_title: string, meta_description: string, tags: array<int, string>}
     */
    private function attemptGeneration(string $apiKey, array $excludedTitles, array $existingArticles): array
    {
        try {
            $article = $this->decodeArticleResponse($this->requestArticle($apiKey, $excludedTitles));

            return $this->verifyAndRevise($apiKey, $article, $existingArticles);
        } catch (ConnectionException $exception) {
            throw new RuntimeException("NVIDIA API connection failed: {$exception->getMessage()}", previous: $exception);
        }
    }

    /** @param array<int, string> $excludedTitles */
    private function requestArticle(string $apiKey, array $excludedTitles): Response
    {
        $excludedTitlesJson = json_encode(array_values($excludedTitles), JSON_THROW_ON_ERROR);
        $prompt = <<<PROMPT
Write one original, practical automotive maintenance article for Motologic readers. Choose a specific useful topic and do not reuse or closely paraphrase any title in this exclusion list: {$excludedTitlesJson}.
Use accurate, generally applicable guidance. Clearly tell readers to consult their owner's manual for vehicle-specific specifications. Do not invent statistics, citations, personal experiences, or product endorsements.
Return only one JSON object with exactly these keys: title, excerpt, body_markdown, seo_title, meta_description, tags.
title: a specific headline of at most 120 characters.
excerpt: a plain-text summary of 1-2 sentences and at most 500 characters.
body_markdown: 700-1000 words in Markdown with an engaging introduction, useful ## and ### sections, actionable steps or checklists, safety guidance where relevant, and a concise conclusion. Do not include a duplicate top-level title, HTML, links, or image placeholders.
seo_title: a search-friendly title of at most 60 characters.
meta_description: a compelling description of 120-155 characters.
tags: an array of 2-4 short, relevant topic names.
PROMPT;

        return $this->requestCompletion($apiKey, $prompt);
    }

    private function requestCompletion(string $apiKey, string $prompt, float $temperature = 1): Response
    {
        return Http::withToken($apiKey)
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout((int) config('blog.ai.timeout'))
            ->post(rtrim((string) config('blog.ai.base_url'), '/').'/chat/completions', [
                'model' => config('blog.ai.model'),
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => $temperature,
                'top_p' => 0.95,
                'max_tokens' => 16384,
                'seed' => 42,
                'stream' => false,
                'response_format' => ['type' => 'json_object'],
                'chat_template_kwargs' => ['enable_thinking' => true],
            ]);
    }

    /** @return array{title: string, excerpt: string, body_markdown: string, seo_title: string, meta_description: string, tags: array<int, string>} */
    private function decodeArticleResponse(Response $response): array
    {
        $content = $this->responseContent($response, 'article');
        $article = $this->decodeJsonObject($content, 'article');

        return $this->validateArticle($article);
    }

    /** @return array{decision: string, issues: array<int, string>, article: array<mixed>|null} */
    private function decodeReviewResponse(Response $response): array
    {
        $content = $this->responseContent($response, 'verification');
        $review = $this->decodeJsonObject($content, 'verification');
        $decision = $review['decision'] ?? null;

        if (! is_string($decision) || ! in_array($decision, ['publish', 'revise', 'reject'], true)) {
            throw new RuntimeException('NVIDIA verification returned an invalid decision.');
        }

        if (! isset($review['issues']) || ! is_array($review['issues'])) {
            throw new RuntimeException('NVIDIA verification is missing its issues list.');
        }

        $issues = [];

        foreach ($review['issues'] as $issue) {
            if (! is_string($issue) || trim($issue) === '') {
                throw new RuntimeException('NVIDIA verification contains an invalid issue.');
            }

            $issues[] = trim($issue);
        }

        $article = $review['article'] ?? null;

        if ($decision === 'revise' && ! is_array($article)) {
            throw new RuntimeException('NVIDIA verification did not return its revised article.');
        }

        return [
            'decision' => $decision,
            'issues' => $issues,
            'article' => is_array($article) ? $article : null,
        ];
    }

    private function ensureSuccessful(Response $response): void
    {
        if ($response->successful()) {
            return;
        }

        $body = Str::limit(trim($response->body()), 300);

        throw new RuntimeException("NVIDIA API request failed with status {$response->status()}: {$body}");
    }

    private function responseContent(Response $response, string $subject): string
    {
        $this->ensureSuccessful($response);
        $content = Arr::get($response->json(), 'choices.0.message.content');

        if (is_string($content) && trim($content) !== '') {
            return $content;
        }

        $finishReason = Arr::get($response->json(), 'choices.0.finish_reason', 'unknown');
        $completionTokens = Arr::get($response->json(), 'usage.completion_tokens', 'unknown');
        $hadReasoning = filled(Arr::get($response->json(), 'choices.0.message.reasoning_content')) || filled(Arr::get($response->json(), 'choices.0.message.reasoning'));

        throw new RuntimeException(sprintf(
            'NVIDIA API returned an empty %s (finish_reason: %s, completion_tokens: %s, reasoning returned: %s).',
            $subject,
            is_scalar($finishReason) ? $finishReason : 'unknown',
            is_scalar($completionTokens) ? $completionTokens : 'unknown',
            $hadReasoning ? 'yes' : 'no',
        ));
    }

    /** @return array<mixed> */
    private function decodeJsonObject(string $content, string $subject): array
    {
        try {
            $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException('NVIDIA API returned invalid JSON: '.Str::limit($exception->getMessage(), 100), previous: $exception);
        }

        if (! is_array($decoded)) {
            throw new RuntimeException("NVIDIA API returned an invalid {$subject}.");
        }

        return $decoded;
    }

    /**
     * @param  array{title: string, excerpt: string, body_markdown: string, seo_title: string, meta_description: string, tags: array<int, string>}  $article
     * @param  array<int, array{title: string, excerpt: string}>  $existingArticles
     * @return array{title: string, excerpt: string, body_markdown: string, seo_title: string, meta_description: string, tags: array<int, string>}
     */
    private function verifyAndRevise(string $apiKey, array $article, array $existingArticles): array
    {
        $review = $this->decodeReviewResponse($this->requestVerification($apiKey, $article, $existingArticles));

        if ($review['decision'] === 'reject') {
            throw new RuntimeException('NVIDIA verification rejected the article: '.implode(' | ', $review['issues']));
        }

        if ($review['decision'] === 'publish') {
            return $article;
        }

        $revisedArticle = $this->validateArticle($review['article'] ?? []);
        $finalReview = $this->decodeReviewResponse(
            $this->requestVerification($apiKey, $revisedArticle, $existingArticles, true),
        );

        if ($finalReview['decision'] !== 'publish') {
            $issues = implode(' | ', $finalReview['issues']);

            throw new RuntimeException("NVIDIA final verification did not approve the revised article: {$issues}");
        }

        return $revisedArticle;
    }

    /**
     * @param  array{title: string, excerpt: string, body_markdown: string, seo_title: string, meta_description: string, tags: array<int, string>}  $article
     * @param  array<int, array{title: string, excerpt: string}>  $existingArticles
     */
    private function requestVerification(string $apiKey, array $article, array $existingArticles, bool $final = false): Response
    {
        $articleJson = json_encode($article, JSON_THROW_ON_ERROR);
        $existingArticlesJson = json_encode(array_values($existingArticles), JSON_THROW_ON_ERROR);
        $stage = $final
            ? 'This is the final validation of a revised article. Return publish only if every material issue is resolved; otherwise return reject.'
            : 'Return revise with the complete corrected article when changes can resolve the issues. Return reject for a substantially duplicated topic or problems that revision cannot resolve.';
        $prompt = <<<PROMPT
Verify and, when useful, revise this Motologic automotive article before automatic publication. Check factual consistency, practical usefulness, originality, generic filler, unsupported claims, safety guidance, and overlap with the existing articles below. Do not invent statistics, citations, personal experiences, product testing, credentials, or endorsements. Keep all vehicle-specific instructions appropriately qualified by the owner's manual or a qualified technician.
{$stage}
Existing articles: {$existingArticlesJson}.
Article under review: {$articleJson}.
Return only one JSON object with exactly these keys: decision, issues, article.
decision: publish, revise, or reject.
issues: an array of concise strings describing material findings; use an empty array when none exist.
article: the complete revised article with title, excerpt, body_markdown, seo_title, meta_description, and tags when decision is revise; otherwise null. The revised article must preserve the original field limits and contain no HTML or fabricated evidence.
PROMPT;

        return $this->requestCompletion($apiKey, $prompt, 0.2);
    }

    /**
     * @param  array<mixed>  $article
     * @return array{title: string, excerpt: string, body_markdown: string, seo_title: string, meta_description: string, tags: array<int, string>}
     */
    private function validateArticle(array $article): array
    {
        $limits = [
            'title' => 120,
            'excerpt' => 500,
            'body_markdown' => 30000,
            'seo_title' => 60,
            'meta_description' => 320,
        ];

        foreach ($limits as $field => $limit) {
            if (! isset($article[$field]) || ! is_string($article[$field]) || trim($article[$field]) === '') {
                throw new RuntimeException("NVIDIA article is missing a valid {$field}.");
            }

            $article[$field] = trim($article[$field]);

            if (mb_strlen($article[$field]) > $limit) {
                throw new RuntimeException("NVIDIA article {$field} exceeds {$limit} characters.");
            }
        }

        if (mb_strlen($article['body_markdown']) < 200) {
            throw new RuntimeException('NVIDIA article body is too short.');
        }

        if (! isset($article['tags']) || ! is_array($article['tags']) || count($article['tags']) < 2 || count($article['tags']) > 4) {
            throw new RuntimeException('NVIDIA article must contain between 2 and 4 tags.');
        }

        $tags = [];

        foreach ($article['tags'] as $tag) {
            if (! is_string($tag) || trim($tag) === '' || mb_strlen(trim($tag)) > 80) {
                throw new RuntimeException('NVIDIA article contains an invalid tag.');
            }

            $tags[] = trim($tag);
        }

        return [
            'title' => $article['title'],
            'excerpt' => $article['excerpt'],
            'body_markdown' => $article['body_markdown'],
            'seo_title' => $article['seo_title'],
            'meta_description' => $article['meta_description'],
            'tags' => array_values(array_unique($tags)),
        ];
    }
}
