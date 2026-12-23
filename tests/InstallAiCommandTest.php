<?php

namespace SoftmediaLabs\RouteAnnotation\Tests;

use Illuminate\Filesystem\Filesystem;

class InstallAiCommandTest extends TestCase
{
    protected Filesystem $files;

    protected string $agentsBackup;

    protected bool $hadOriginalAgents = false;

    protected function setUp(): void
    {
        parent::setUp();
        $this->files = new Filesystem;

        $agentsPath = base_path('AGENTS.md');
        if ($this->files->exists($agentsPath)) {
            $this->hadOriginalAgents = true;
            $this->agentsBackup = $this->files->get($agentsPath);
        }
    }

    protected function tearDown(): void
    {
        $agentsPath = base_path('AGENTS.md');
        if ($this->hadOriginalAgents) {
            $this->files->put($agentsPath, $this->agentsBackup);
        }

        parent::tearDown();
    }

    public function test_install_ai_publishes_to_agents_folder_and_not_root_ai(): void
    {
        $agentsFile = base_path('AGENTS.md');
        $agentsFolder = base_path('.agents');
        $aiFolder = base_path('.ai');

        // Pre-set AGENTS.md with existing content
        $existingContent = "# Custom Guidelines\n\nSome important existing rule.";
        $this->files->put($agentsFile, $existingContent);

        // Run the command
        $this->artisan('route-annotation:install-ai')
            ->expectsOutputToContain('Publishing comprehensive AI guidelines, skills, and references to .agents/...')
            ->assertSuccessful();

        // 1. Verify NO .ai directory in root project
        $this->assertDirectoryDoesNotExist($aiFolder, 'Folder .ai/ should NOT be created in the project root');

        // 2. Verify .agents directory and its comprehensive contents
        $this->assertDirectoryExists($agentsFolder);
        $this->assertFileExists($agentsFolder.'/rules/route-annotation.md');
        $this->assertFileExists($agentsFolder.'/rules/index.md');

        // Skill root
        $this->assertFileExists($agentsFolder.'/skills/route-annotation/SKILL.md');

        // References
        $this->assertFileExists($agentsFolder.'/skills/route-annotation/references/attributes-catalog.md');
        $this->assertFileExists($agentsFolder.'/skills/route-annotation/references/laravel-comparison.md');
        $this->assertFileExists($agentsFolder.'/skills/route-annotation/references/troubleshooting.md');

        // Examples
        $this->assertFileExists($agentsFolder.'/skills/route-annotation/examples/api-crud-controller.php');
        $this->assertFileExists($agentsFolder.'/skills/route-annotation/examples/web-resource-controller.php');
        $this->assertFileExists($agentsFolder.'/skills/route-annotation/examples/invokable-controller.php');

        // 3. Verify AGENTS.md was UPDATED and NOT REPLACED
        $updatedContent = $this->files->get($agentsFile);
        $this->assertStringContainsString('# Custom Guidelines', $updatedContent);
        $this->assertStringContainsString('Some important existing rule.', $updatedContent);
        $this->assertStringContainsString('<!-- route-annotation:start -->', $updatedContent);
        $this->assertStringContainsString('## Route Annotation Guidelines', $updatedContent);
        $this->assertStringContainsString('.agents/rules/route-annotation.md', $updatedContent);
        $this->assertStringContainsString('<!-- route-annotation:end -->', $updatedContent);

        // 4. Test idempotency
        $this->artisan('route-annotation:install-ai')
            ->assertSuccessful();

        $secondRunContent = $this->files->get($agentsFile);
        $count = substr_count($secondRunContent, '<!-- route-annotation:start -->');
        $this->assertSame(1, $count, 'Should only have 1 route-annotation block after re-running install-ai');
    }

    public function test_install_ai_fails_without_changing_agents_when_marker_is_incomplete(): void
    {
        $agentsFile = base_path('AGENTS.md');
        $existingContent = "# Custom Guidelines\n\n<!-- route-annotation:start -->\nIncomplete block.";
        $this->files->put($agentsFile, $existingContent);

        $this->artisan('route-annotation:install-ai')
            ->expectsOutputToContain('incomplete Route Annotation markers')
            ->assertExitCode(1);

        $this->assertSame($existingContent, $this->files->get($agentsFile));
    }
}
