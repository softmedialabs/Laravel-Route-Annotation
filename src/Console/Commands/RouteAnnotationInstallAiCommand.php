<?php

namespace SoftmediaLabs\RouteAnnotation\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class RouteAnnotationInstallAiCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'route-annotation:install-ai {--force : Overwrite existing AI guidelines}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publish comprehensive AI guidelines, skills, references, and examples into root .agents folder and update AGENTS.md';

    public function handle(Filesystem $files): int
    {
        $sourceAiDir = __DIR__.'/../../../.ai';
        $targetAgentsDir = base_path('.agents');
        $agentsFile = base_path('AGENTS.md');

        if (! $files->isDirectory($sourceAiDir)) {
            $this->error("Source .ai directory not found at: {$sourceAiDir}");

            return self::FAILURE;
        }

        $this->info('Publishing comprehensive AI guidelines, skills, and references to .agents/...');

        // 1. Detect or create .agents folder in project root
        if (! $files->isDirectory($targetAgentsDir)) {
            $files->makeDirectory($targetAgentsDir, 0755, true);
            $this->info('✓ Folder .agents tidak ditemukan di root proyek, berhasil dibuat: .agents/');
        } else {
            $this->line('Folder <comment>.agents/</comment> sudah ada di root proyek.');
        }

        // 2. Publish rules directory (rules/route-annotation.md, rules/index.md)
        $files->ensureDirectoryExists($targetAgentsDir.'/rules');
        $files->copy(
            $sourceAiDir.'/rules/route-annotation.md',
            $targetAgentsDir.'/rules/route-annotation.md'
        );

        $targetIndex = $targetAgentsDir.'/rules/index.md';
        $ruleEntry = '- `app/Http/Controllers/**/*.php`: [route-annotation.md](route-annotation.md)';

        if ($files->exists($targetIndex)) {
            $content = $files->get($targetIndex);
            if (! str_contains($content, 'route-annotation.md')) {
                $files->append($targetIndex, PHP_EOL.$ruleEntry.PHP_EOL);
                $this->line('Updated existing <comment>.agents/rules/index.md</comment> with route annotation rule.');
            }
        } else {
            $files->copy($sourceAiDir.'/rules/index.md', $targetIndex);
            $this->line('Created <comment>.agents/rules/index.md</comment>.');
        }

        // 3. Publish skills directory recursively (SKILL.md, references/, examples/)
        $targetSkillDir = $targetAgentsDir.'/skills/route-annotation';
        $files->ensureDirectoryExists($targetSkillDir);
        $files->copyDirectory(
            $sourceAiDir.'/skills/route-annotation',
            $targetSkillDir
        );

        $this->info('✓ Rules berhasil disalin ke: .agents/rules/route-annotation.md');
        $this->info('✓ Agent skill, references, & examples berhasil disalin ke: .agents/skills/route-annotation/');

        // 4. Update AGENTS.md (append/update, do NOT overwrite)
        if (! $this->updateAgentsMarkdown($files, $agentsFile)) {
            return self::FAILURE;
        }

        $this->info('AI assistant setup complete! AI agents are now fully configured in .agents/ folder.');

        return self::SUCCESS;
    }

    /**
     * Update AGENTS.md by preserving existing content and updating/appending the guidelines block.
     */
    protected function updateAgentsMarkdown(Filesystem $files, string $filePath): bool
    {
        $snippet = <<<'MARKDOWN'
<!-- route-annotation:start -->
## Route Annotation Guidelines

This project uses `softmedialabs/laravel-route-annotation` for controller routing via PHP 8 Attributes.
- **Do NOT** register routes in `routes/web.php` or `routes/api.php` for annotated controllers.
- Declare routes directly on Controller classes and methods using `SoftmediaLabs\RouteAnnotation\Attributes\*` (e.g., `#[Get]`, `#[Post]`, `#[Prefix]`, `#[Middleware]`, `#[WhereNumber]`, `#[Resource]`, etc.).
- Follow detailed guidelines in `.agents/rules/route-annotation.md` or invoke the `route-annotation` skill.
- Verify routes with `php artisan route-annotation:list` or `php artisan route:list`.
<!-- route-annotation:end -->
MARKDOWN;

        if ($files->exists($filePath)) {
            $content = $files->get($filePath);
            $startMarker = '<!-- route-annotation:start -->';
            $endMarker = '<!-- route-annotation:end -->';
            $startPosition = strpos($content, $startMarker);
            $endPosition = $startPosition === false
                ? false
                : strpos($content, $endMarker, $startPosition + strlen($startMarker));

            if (str_contains($content, $startMarker) || str_contains($content, $endMarker)) {
                if ($startPosition === false || $endPosition === false) {
                    $this->error('AGENTS.md contains incomplete Route Annotation markers. Repair them before rerunning this command.');

                    return false;
                }

                // Replace existing route-annotation block without affecting the rest of the file
                $updatedContent = preg_replace(
                    '/<!-- route-annotation:start -->.*?<!-- route-annotation:end -->/s',
                    $snippet,
                    $content
                );

                if ($updatedContent === null) {
                    $this->error('Could not update the Route Annotation block in AGENTS.md.');

                    return false;
                }

                $files->put($filePath, $updatedContent);
                $this->info('✓ Konten AGENTS.md berhasil diperbarui (blok Route Annotation di-update).');
            } else {
                // Append snippet to existing content
                $updatedContent = rtrim($content).PHP_EOL.PHP_EOL.$snippet.PHP_EOL;
                $files->put($filePath, $updatedContent);
                $this->info('✓ Konten AGENTS.md berhasil di-update (menambahkan aturan Route Annotation tanpa menghapus aturan sebelumnya).');
            }
        } else {
            // Create a new AGENTS.md file if none existed
            $newContent = '# Agent Guidelines'.PHP_EOL.PHP_EOL.$snippet.PHP_EOL;
            $files->put($filePath, $newContent);
            $this->info('✓ File AGENTS.md baru berhasil dibuat dengan aturan Route Annotation.');
        }

        return true;
    }
}
