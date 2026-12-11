<?php

namespace App\Console\Commands;

use App\Services\BlogContentAuditor;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('blog:audit-content {--all : Include posts without audit flags}')]
#[Description('Report overlapping, thin, and unviewed automated blog posts without changing content')]
class AuditBlogContent extends Command
{
    public function handle(BlogContentAuditor $auditor): int
    {
        $rows = $auditor->audit();
        $flagged = array_values(array_filter(
            $rows,
            fn (array $row): bool => $row['recommendation'] !== 'Keep under review',
        ));
        $displayRows = $this->option('all') ? $rows : $flagged;

        if ($displayRows === []) {
            $this->info('No blog posts currently match the audit flags.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Title', 'Status', 'Source', 'Views', 'Read min', 'Similar IDs', 'Recommendation'],
            array_map(fn (array $row): array => [
                $row['id'],
                $row['title'],
                $row['status'],
                $row['source'],
                $row['views_count'],
                $row['reading_time_minutes'],
                implode(', ', array_column($row['similar'], 'id')),
                $row['recommendation'],
            ], $displayRows),
        );

        $this->info(sprintf(
            'Audited %d post(s): %d flagged. Review recommendations are non-destructive.',
            count($rows),
            count($flagged),
        ));

        return self::SUCCESS;
    }
}
