<?php

/*
| Regression guard for the non-destructive resync contract (Phase 5 adoption).
| The starter must drive resync through the manifest-safe `evolayer:resync`
| command (skip-modified by default) rather than the old force-publish path that
| clobbered host-customized stubs, and the landing pages must be branded from
| config rather than maintained as bespoke full-file overrides.
*/

function resyncScript(): string
{
    $composer = json_decode((string) file_get_contents(base_path('composer.json')), true);

    return implode("\n", $composer['scripts']['evolayer:resync'] ?? []);
}

test('the evolayer:resync composer script uses the safe artisan command', function () {
    expect(resyncScript())->toContain('@php artisan evolayer:resync');
});

test('the evolayer:resync script does not force-publish frontend stubs', function () {
    // vendor:publish of a frontend tag with --force clobbers host-customized
    // stubs (e.g. config/navigation.ts); the manifest-safe command must own
    // frontend resync instead.
    expect(resyncScript())
        ->not->toContain('evolayer-base-frontend')
        ->not->toContain('preserve-overrides');
});

test('managed landing pages render from brand config, not a full-file override', function () {
    foreach (['base.tsx'] as $page) {
        $path = base_path("resources/js/pages/evolayer/{$page}");

        if (! config('evolayer.base.examples.marketing_pages')) {
            expect($path)->not->toBeFile();

            continue;
        }

        $content = (string) file_get_contents($path);

        expect($content)
            ->toContain('useBrand')                   // branded from config / shared props
            ->not->toContain('_STARTER_OWNED_PAGE_');  // no bespoke override sentinel
    }
});

/*
| The host ontology slot (ontology.yaml) holds either a published copy of Base's
| `evolayer.base` ontology or the application's own namespace. Resync refreshes
| the former and must never replace the latter with the Base stub.
*/

/**
 * @return array{exit: int, output: string}
 */
function runOntologyGuard(string $path): array
{
    // Always --check: a real run against this app would write its ontology.yaml.
    $command = [
        PHP_BINARY,
        base_path('scripts/evolayer-publish-ontology.php'),
        '--check',
        '--path='.$path,
    ];

    $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $output = stream_get_contents($pipes[1]).stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);

    return ['exit' => proc_close($process), 'output' => $output];
}

/**
 * Run the guard for real (not --check) inside a throwaway app copy: the script
 * under a temp root with vendor/ linked in and the given ontology.yaml, so a
 * real run can never reach this repo's own ontology.yaml.
 *
 * @return array{exit: int, output: string, ontology: string}
 */
function runOntologyGuardInTempApp(string $contents, array $arguments = []): array
{
    $root = sys_get_temp_dir().'/evolayer-guard-app-'.bin2hex(random_bytes(4));
    mkdir($root.'/scripts', recursive: true);
    copy(base_path('scripts/evolayer-publish-ontology.php'), $root.'/scripts/evolayer-publish-ontology.php');
    symlink(base_path('vendor'), $root.'/vendor');
    file_put_contents($root.'/ontology.yaml', $contents);

    $arguments = array_map(fn (string $argument): string => str_replace('__ROOT__', $root, $argument), $arguments);

    $process = proc_open(
        [PHP_BINARY, $root.'/scripts/evolayer-publish-ontology.php', ...$arguments],
        [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
        $pipes,
        $root,
    );
    $output = stream_get_contents($pipes[1]).stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);

    return ['exit' => proc_close($process), 'output' => $output, 'ontology' => (string) file_get_contents($root.'/ontology.yaml')];
}

function ontologyFixture(string $contents): string
{
    $path = (string) tempnam(sys_get_temp_dir(), 'evolayer-ontology-');
    file_put_contents($path, $contents);

    return $path;
}

test('the evolayer:resync script publishes the Base ontology only through the guard', function () {
    expect(resyncScript())
        ->not->toContain('--tag=evolayer-base-ontology')
        ->toContain('@php scripts/evolayer-publish-ontology.php');
});

test('the evolayer:resync script checks the ontology before it changes anything', function () {
    $composer = json_decode((string) file_get_contents(base_path('composer.json')), true);

    expect($composer['scripts']['evolayer:resync'][0] ?? null)
        ->toBe('@php scripts/evolayer-publish-ontology.php --check');
});

test('the ontology guard refuses --path without --check and writes nothing', function () {
    $appContents = "version: 1\nnamespace: evolayer.workshop\nname: Workshop\n";
    $baseCopy = ontologyFixture("version: 1\nnamespace: evolayer.base\nname: EvoLayer Base\n");

    $run = runOntologyGuardInTempApp($appContents, ['--path='.$baseCopy]);

    expect($run['exit'])->toBe(1)
        ->and($run['output'])->toContain('--path works only with --check')
        ->and($run['ontology'])->toBe($appContents);
});

test('the ontology guard refuses an argument it does not know and writes nothing', function (array $arguments) {
    $appContents = "version: 1\nnamespace: evolayer.workshop\nname: Workshop\n";

    $run = runOntologyGuardInTempApp($appContents, $arguments);

    expect($run['exit'])->toBe(1)
        ->and($run['output'])->toContain('unknown argument')
        ->and($run['ontology'])->toBe($appContents);
})->with([
    'bare --path' => [['--path']],
    '--path with a space' => [['--path', '/tmp/other.yaml']],
    'empty --path=' => [['--path=']],
    'a typo' => [['--chek']],
]);

test('the ontology guard leaves an application namespace untouched', function () {
    $contents = "version: 1\nnamespace: evolayer.workshop\nname: Workshop\n";
    $path = ontologyFixture($contents);

    expect(runOntologyGuard($path))->toMatchArray(['exit' => 0])
        ->and(runOntologyGuard($path)['output'])->toStartWith('skip:');

    $run = runOntologyGuardInTempApp($contents);

    expect($run['exit'])->toBe(0)
        ->and($run['output'])->toContain('Skipped the Base ontology publish')
        ->and($run['ontology'])->toBe($contents);
});

test('the ontology guard publishes over an evolayer.base copy or an absent file', function () {
    $base = ontologyFixture("version: 1\nnamespace: evolayer.base\nname: EvoLayer Base\n");
    $absent = sys_get_temp_dir().'/evolayer-ontology-absent-'.bin2hex(random_bytes(4)).'.yaml';

    expect(runOntologyGuard($base))->toMatchArray(['exit' => 0])
        ->and(runOntologyGuard($base)['output'])->toStartWith('publish:')
        ->and(runOntologyGuard($absent)['output'])->toStartWith('publish:');
});

test('the ontology guard refuses to publish through a symbolic link, dangling or not', function () {
    $dir = sys_get_temp_dir().'/evolayer-guard-links-'.bin2hex(random_bytes(4));
    mkdir($dir);
    file_put_contents($dir.'/base.yaml', "version: 1\nnamespace: evolayer.base\n");
    file_put_contents($dir.'/app.yaml', "version: 1\nnamespace: evolayer.workshop\n");
    symlink($dir.'/missing.yaml', $dir.'/dangling.yaml');
    symlink($dir.'/base.yaml', $dir.'/to-base.yaml');
    symlink($dir.'/app.yaml', $dir.'/to-app.yaml');

    expect(runOntologyGuard($dir.'/dangling.yaml'))->toMatchArray(['exit' => 1])
        ->and(runOntologyGuard($dir.'/dangling.yaml')['output'])->toContain('symbolic link to a file that does not exist')
        ->and(runOntologyGuard($dir.'/to-base.yaml'))->toMatchArray(['exit' => 1])
        ->and(runOntologyGuard($dir.'/to-base.yaml')['output'])->toContain('will not publish through it')
        ->and(runOntologyGuard($dir.'/to-app.yaml')['output'])->toStartWith('skip:');
});

test('the ontology guard refuses to publish where it cannot write', function () {
    if (function_exists('posix_geteuid') && posix_geteuid() === 0) {
        $this->markTestSkipped('root can write read-only files');
    }

    $dir = sys_get_temp_dir().'/evolayer-guard-perms-'.bin2hex(random_bytes(4));
    mkdir($dir.'/locked', recursive: true);
    file_put_contents($dir.'/read-only.yaml', "version: 1\nnamespace: evolayer.base\n");
    chmod($dir.'/read-only.yaml', 0444);
    chmod($dir.'/locked', 0555);

    try {
        expect(runOntologyGuard($dir.'/read-only.yaml'))->toMatchArray(['exit' => 1])
            ->and(runOntologyGuard($dir.'/read-only.yaml')['output'])->toContain($dir.'/read-only.yaml is not writable')
            ->and(runOntologyGuard($dir.'/locked/ontology.yaml'))->toMatchArray(['exit' => 1])
            ->and(runOntologyGuard($dir.'/locked/ontology.yaml')['output'])->toContain('folder for '.$dir.'/locked/ontology.yaml is not writable');
    } finally {
        chmod($dir.'/locked', 0755);
    }
});

test('a --check of another file names that file and never tells you to remove the app ontology', function () {
    $appContents = "version: 1\nnamespace: evolayer.workshop\nname: Workshop\n";
    $root = sys_get_temp_dir().'/evolayer-guard-candidate-'.bin2hex(random_bytes(4));
    mkdir($root);
    file_put_contents($root.'/ontology.yaml', $appContents);
    file_put_contents($root.'/candidate.yaml', "namespace: [unclosed\n");

    $run = runOntologyGuard($root.'/candidate.yaml');

    expect($run['exit'])->toBe(1)
        ->and($run['output'])->toContain($root.'/candidate.yaml is not valid YAML')
        ->and($run['output'])->toContain('this app\'s own ontology.yaml was not looked at')
        ->and($run['output'])->not->toContain('remove it')
        ->and(file_get_contents($root.'/ontology.yaml'))->toBe($appContents);
});

test('a --check that names the app ontology by path gives the ordinary advice', function (string $pathArgument) {
    $broken = "namespace: [unclosed\n";

    $run = runOntologyGuardInTempApp($broken, ['--check', $pathArgument]);

    expect($run['exit'])->toBe(1)
        ->and($run['output'])->toContain('ontology.yaml is not valid YAML')
        ->and($run['output'])->toContain('fix ontology.yaml or remove it')
        ->and($run['output'])->not->toContain('was not looked at')
        ->and($run['ontology'])->toBe($broken);
})->with([
    'plain name' => ['--path=ontology.yaml'],
    'dot slash' => ['--path=./ontology.yaml'],
    'full path' => ['--path=__ROOT__/ontology.yaml'],
]);

test('the ontology guard refuses a file it cannot read a namespace from', function (string $contents) {
    $path = ontologyFixture($contents);

    expect(runOntologyGuard($path)['exit'])->toBe(1);

    $run = runOntologyGuardInTempApp($contents);

    expect($run['exit'])->toBe(1)
        ->and($run['output'])->toContain('Refused the Base ontology publish')
        ->and($run['ontology'])->toBe($contents);
})->with([
    'invalid YAML' => ["namespace: [unclosed\n"],
    'no namespace' => ["version: 1\nname: Something\n"],
]);
