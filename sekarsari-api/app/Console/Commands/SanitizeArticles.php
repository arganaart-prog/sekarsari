<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Services\HtmlSanitizer;
use Illuminate\Console\Command;

class SanitizeArticles extends Command
{
    protected $signature = 'articles:sanitize {--dry-run : Count changed articles without saving}';

    protected $description = 'Sanitize stored article HTML using the production allowlist.';

    public function handle(HtmlSanitizer $sanitizer): int
    {
        $changed = 0;

        Article::query()->select(['id', 'content'])->chunkById(100, function ($articles) use ($sanitizer, &$changed) {
            foreach ($articles as $article) {
                $clean = $sanitizer->clean($article->getRawOriginal('content'));

                if ($clean === $article->getRawOriginal('content')) {
                    continue;
                }

                $changed++;

                if (!$this->option('dry-run')) {
                    $article->forceFill(['content' => $clean])->save();
                }
            }
        });

        $this->info($this->option('dry-run')
            ? "{$changed} artikel akan berubah."
            : "{$changed} artikel berhasil disanitasi.");

        return self::SUCCESS;
    }
}
