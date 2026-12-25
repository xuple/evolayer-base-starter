<?php

declare(strict_types=1);

/*
 * Guarded Base ontology publish, run by `composer evolayer:resync`.
 *
 * The application's `ontology.yaml` is the host ontology slot. When it declares
 * `namespace: evolayer.base` it is a published (and possibly customised) copy of
 * Base's ontology, and resync refreshes it from the package, as it always has.
 * When it declares any other namespace it is the application's own ontology,
 * and resync must not replace it with the Base stub.
 *
 *   php scripts/evolayer-publish-ontology.php            decide, then publish or skip
 *   php scripts/evolayer-publish-ontology.php --check    print the decision only
 *   ... --check --path=<file>                            inspect another file
 *                                                        (default: ./ontology.yaml)
 *
 * `--path` works only with `--check`: a publish always writes this app's own
 * `ontology.yaml`, so it is decided from that file and no other.
 *
 * `composer evolayer:resync` runs `--check` as its first step, so a refusal stops
 * resync before it changes anything.
 *
 * Exit codes: 0 published or skipped; 1 refused (unreadable file, invalid YAML,
 * no string `namespace` key, a symbolic link or an unwritable file or folder
 * where a publish would write, `--path` without `--check`, or any other
 * argument).
 */

use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;

$root = dirname(__DIR__);

require $root.'/vendor/autoload.php';

const BASE_NAMESPACE = 'evolayer.base';

$checkOnly = false;
$path = $root.'/ontology.yaml';
$pathGiven = false;

foreach (array_slice($argv, 1) as $argument) {
    if ($argument === '--check') {
        $checkOnly = true;
    } elseif (str_starts_with($argument, '--path=') && strlen($argument) > strlen('--path=')) {
        $path = substr($argument, strlen('--path='));
        $pathGiven = true;
    } else {
        fwrite(STDERR, 'Refused the Base ontology publish: unknown argument ['.$argument.']. Use --check, optionally with --path=<file>. This step wrote nothing.'.PHP_EOL);

        exit(1);
    }
}

/**
 * The same location, compared by resolved folder plus file name, so it also
 * works for a file that doesn't exist yet.
 */
function evolayerOntologySameLocation(string $a, string $b): bool
{
    $folderA = realpath(dirname($a));
    $folderB = realpath(dirname($b));

    return $folderA !== false && $folderA === $folderB && basename($a) === basename($b);
}

// Whether the file inspected is this app's own ontology.yaml (also when it was
// named through --path, e.g. --path=./ontology.yaml), and the name the
// messages give it.
$isAppOntology = ! $pathGiven || evolayerOntologySameLocation($path, $root.'/ontology.yaml');
$label = $isAppOntology ? 'ontology.yaml' : $path;

if ($pathGiven && ! $checkOnly) {
    fwrite(STDERR, 'Refused the Base ontology publish: --path works only with --check. A publish always writes this app\'s ontology.yaml, so it is decided from that file. This step wrote nothing.'.PHP_EOL);

    exit(1);
}

/**
 * The decision, with a publish turned into a refusal when it couldn't be
 * carried out safely: a publish must write $path itself, so a symbolic link
 * (dangling or not) or a file or folder that can't be written is refused here,
 * before resync changes anything.
 *
 * @return array{decision: 'publish'|'skip'|'refuse', namespace: ?string, reason: string}
 */
function evolayerOntologyPublishDecision(string $path, string $label = 'ontology.yaml'): array
{
    $result = evolayerOntologyNamespaceDecision($path, $label);

    if ($result['decision'] !== 'publish') {
        return $result;
    }

    if (is_link($path)) {
        return ['decision' => 'refuse', 'namespace' => $result['namespace'], 'reason' => $label.' is a symbolic link, and resync will not publish through it'];
    }

    if (file_exists($path) ? ! is_writable($path) : ! is_writable(dirname($path))) {
        return ['decision' => 'refuse', 'namespace' => $result['namespace'], 'reason' => file_exists($path)
            ? $label.' is not writable'
            : 'the folder for '.$label.' is not writable'];
    }

    return $result;
}

/**
 * @return array{decision: 'publish'|'skip'|'refuse', namespace: ?string, reason: string}
 */
function evolayerOntologyNamespaceDecision(string $path, string $label = 'ontology.yaml'): array
{
    if (! file_exists($path) && ! is_link($path)) {
        return ['decision' => 'publish', 'namespace' => null, 'reason' => 'no '.$label.' yet'];
    }

    if (is_link($path) && ! file_exists($path)) {
        return ['decision' => 'refuse', 'namespace' => null, 'reason' => $label.' is a symbolic link to a file that does not exist'];
    }

    if (! is_file($path) || ! is_readable($path)) {
        return ['decision' => 'refuse', 'namespace' => null, 'reason' => $label.' is not a readable file'];
    }

    try {
        $parsed = Yaml::parseFile($path);
    } catch (ParseException $exception) {
        return ['decision' => 'refuse', 'namespace' => null, 'reason' => $label.' is not valid YAML: '.$exception->getMessage()];
    }

    $namespace = is_array($parsed) && isset($parsed['namespace']) && is_string($parsed['namespace'])
        ? trim($parsed['namespace'])
        : null;

    if ($namespace === null || $namespace === '') {
        return ['decision' => 'refuse', 'namespace' => null, 'reason' => $label.' declares no namespace'];
    }

    if ($namespace === BASE_NAMESPACE) {
        return ['decision' => 'publish', 'namespace' => $namespace, 'reason' => $label.' declares '.BASE_NAMESPACE];
    }

    return ['decision' => 'skip', 'namespace' => $namespace, 'reason' => $label.' declares the application namespace ['.$namespace.']'];
}

$result = evolayerOntologyPublishDecision($path, $label);

if ($checkOnly) {
    fwrite(STDOUT, $result['decision'].': '.$result['reason'].PHP_EOL);

    if ($result['decision'] === 'refuse') {
        fwrite(STDERR, 'Refused the Base ontology publish: '.rtrim($result['reason'], '.').'. This step wrote nothing'.($isAppOntology
            ? '; fix ontology.yaml or remove it, then run resync again.'
            : '. Only '.$label.' was checked; this app\'s own ontology.yaml was not looked at.').PHP_EOL);

        exit(1);
    }

    exit(0);
}

switch ($result['decision']) {
    case 'skip':
        fwrite(STDOUT, 'Skipped the Base ontology publish: ontology.yaml declares namespace ['.$result['namespace'].'], not '.BASE_NAMESPACE.'. Your app ontology was left unchanged.'.PHP_EOL);

        exit(0);

    case 'refuse':
        fwrite(STDERR, 'Refused the Base ontology publish: '.rtrim($result['reason'], '.').'. This step wrote nothing; fix ontology.yaml or remove it, then run resync again.'.PHP_EOL);

        exit(1);

    default:
        $command = escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/artisan').' vendor:publish --tag=evolayer-base-ontology --force';
        passthru($command, $status);

        exit($status);
}
