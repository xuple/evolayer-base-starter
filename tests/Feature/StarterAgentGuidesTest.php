<?php

/**
 * The public starter ships AGENTS.md and CLAUDE.md as maintainer guidance.
 * scripts/evolayer-finalize-install.php and the application-profile commands
 * prepend generated-application blocks to those files in applications created
 * from the starter, and record that fact in .evolayer/project.json. The
 * starter repository itself has no project.json, so its guides must carry
 * neither block.
 */
it('ships the agent guides without generated-application blocks', function (): void {
    if (is_file(base_path('.evolayer/project.json'))) {
        $this->markTestSkipped('Generated application: the install finalizer and profile commands own these blocks.');
    }

    $blocks = [
        '<!-- evolayer-application-profile:start -->' => 'generated-application profile',
        '<!-- evolayer-generated-app-identity:start -->' => 'generated-application identity',
    ];

    foreach (['AGENTS.md', 'CLAUDE.md'] as $document) {
        $content = (string) file_get_contents(base_path($document));

        foreach ($blocks as $marker => $block) {
            expect(str_contains($content, $marker))
                ->toBeFalse("{$document} carries the {$block} block.");
        }
    }
});
