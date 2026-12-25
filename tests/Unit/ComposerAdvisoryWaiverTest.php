<?php

/*
 * Composer advisory waivers live in composer.json under
 * config.policy.advisories.ignore-id, keyed by advisory ID, with a reason.
 * Each reason must name an expiry ("expires YYYY-MM-DD"). This test fails once
 * a waiver's date has passed, so a waiver can't outlive its review.
 */

function composerAdvisoryWaivers(): array
{
    $composer = json_decode(
        file_get_contents(dirname(__DIR__, 2).'/composer.json'),
        true,
        flags: JSON_THROW_ON_ERROR,
    );

    return $composer['config']['policy']['advisories']['ignore-id'] ?? [];
}

test('every composer advisory waiver names an expiry date', function () {
    foreach (composerAdvisoryWaivers() as $id => $reason) {
        expect(is_string($reason) && preg_match('/expires (\d{4}-\d{2}-\d{2})/', $reason) === 1)
            ->toBeTrue("Waiver {$id} must give a reason containing \"expires YYYY-MM-DD\".");
    }
});

test('no composer advisory waiver has expired', function () {
    $today = gmdate('Y-m-d');

    foreach (composerAdvisoryWaivers() as $id => $reason) {
        preg_match('/expires (\d{4}-\d{2}-\d{2})/', (string) $reason, $match);

        expect(($match[1] ?? '0000-00-00') >= $today)
            ->toBeTrue("Waiver {$id} expired on ".($match[1] ?? 'an unknown date').'; review it or remove it.');
    }
});
