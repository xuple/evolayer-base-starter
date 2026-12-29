# Releasing EvoLayer Base Starter

The starter (`xuple/evolayer-base-starter`) ships alongside the package
(`xuple/evolayer-base`). The authoritative release flow lives in the **package's
`RELEASE.md`**; this is the starter-specific summary. Base and the starter are
free/public MIT projects on GitHub and Packagist. The current public release is
`xuple/evolayer-base-starter v0.2.3`, consuming the exact-pinned
`xuple/evolayer-base v0.2.0`. GitHub is the public publication source.

Web IA is part of the release posture: `evodevops.com` teaches and markets the
family, `evodevops.com/evolayer-base/docs` is the canonical Base documentation root, `/`
mounts the EvoLayer Base demo/install explainer, and the package's opt-in
marketing routes expose that same page at `/about`.

## Current public release

Current starter release: **v0.2.3**. It exact-pins
**xuple/evolayer-base v0.2.0**, as `v0.2.0` to `v0.2.2` did. `v0.2.1` corrected
the tracked resync manifest; `v0.2.2` carries the security lock refreshes, the
PHP 8.5 / Node 24 CI matrix, the SSR listener binding, configurable trusted
proxies, the Boost 2.10 guidance, the `cross-spawn` advisory fix and the
corrected starter agent guides; `v0.2.3` refreshes the locks to clear 68 of
69 Composer advisories, six more reported on 26–28 December, and all three
npm ones (the `laravel/ai` one is waived with
an expiry until Base lifts its `^0.8.1` cap) and stops `composer
evolayer:resync` replacing an application's own ontology. See `CHANGELOG.md`. Future fixes use
new releases; do not move published tags.

## Prerelease history (0.2.0 train)

No public Starter `v0.2.0-rc.1` tag, GitHub release, or Packagist package version
was published. Starter `v0.2.0-rc.2` was published as the validated counterpart
to Base `v0.2.0-rc.2`.

Matching the RC.2 ordinal was a release-specific decision for this tested pair,
not a permanent lockstep-versioning policy.

## 0.2.0-rc.2 public release

The published Starter `v0.2.0-rc.2` exact-pins the public
`xuple/evolayer-base:v0.2.0-rc.2` ZIP distribution:

| Evidence | Bound value |
| --- | --- |
| Starter release | `v0.2.0-rc.2` |
| Starter annotated tag object | `c1a272fd50ddb58b92576d5f2d3249ee48727ee5` |
| Starter tagged commit | `1fc8dad135a91c4a084ea24c05965806bd05699a` |
| Starter release tree | `2d4490afbd6cac0b1a928ddb32f78bd71fac7b5b` |
| Base dependency | `xuple/evolayer-base:v0.2.0-rc.2` |
| Base annotated tag object | `2d59b03b053dbe80e2347c198fcc41bacb319e87` |
| Base commit/source and dist reference | `73f30df35a1a416d07e65044257c7c1a11ce9455` |
| Base release tree | `760f228b6f4d8f45ab4ce9cba52216fc84557d1a` |

Do not confuse the two: the Starter release version and the Base dependency
version share the `v0.2.0-rc.2` ordinal under the policy above, but they are
separate artefacts with separate references.

Release-step status:

```text
candidate prepared                      — done
human browser runtime smoke             — passed 2026-07-28 (see checklist item 5)
Starter tag v0.2.0-rc.2 published       — complete
Packagist source/dist verification      — complete
fresh public create-project proof       — complete
public social-preview verification      — outstanding (no suitable public URL)
```

The distribution manifest must be refreshed from those installed package bytes
and pass its check-only mode before the Starter candidate is reviewed or tagged:

```bash
composer evolayer:manifest:refresh
composer evolayer:manifest:check
```

No path repository, local package definition, version alias, sibling checkout,
or `file://` archive belongs in the release candidate or its lock.

### Generated-application profile lifecycle

Fresh application installations select posture before migrations and seeding:

```bash
EVOLAYER_BASE_INSTALL_PROFILE=application \
  composer create-project xuple/evolayer-base-starter app
cd app
npm run profile:prepare
php artisan evolayer:profile:verify --json
```

The supported sequence is:

```text
select application posture
→ migrate and seed
→ prepare generated contracts and reviewed frontend gates
→ verify without mutating managed source or profile intent
```

A normal fresh application install does not require `migrate:fresh`. Application
posture disables public registration and prevents the known demonstration
account from being seeded. When an existing demo installation is transitioned,
an existing `test@example.com` account is preserved and reported for manual
resolution; the Starter does not infer ownership or delete application data from
weak identity heuristics.

`npm run profile:prepare` clears configuration and route caches in fresh
processes, regenerates Wayfinder and ontology output, runs the reviewed frontend
gates, and writes ignored local preparation evidence bound to current inputs and
outputs. That preparation receipt is non-authoritative workflow evidence.
`evolayer:profile:verify` is non-mutating and delegates stable capability results
to Base, which records bounded verification state.

The supported legacy proof begins with exact Starter `v0.1.19` and Base `v0.1.9`.
It updates through public Composer metadata, adopts only recognised pristine
legacy provenance, explicitly selects application posture, preserves and reports
any legacy demo-user conflict, reconciles Starter-owned source, prepares, and
verifies. Modified, ejected, malformed, unknown, stale, missing, or unreadable
inputs fail closed.

### Private contact attachment storage

Contact attachments are evidence and must use private storage. New Starter
installations set `MEDIA_DISK=local`, independently of the disk used for ordinary
public assets. The `local` disk stores attachment bytes under
`storage/app/private`; production deployments must place that path on persistent,
appropriately backed-up storage when attachment retention is required.

Attachment links are served through the Starter's authenticated, verified-admin
route rather than through `/storage` or another public static-file path. Existing
deployments must set `MEDIA_DISK` to a private disk explicitly. Changing the
default does not move existing Media Library files or rewrite their recorded disk;
review and migrate any legacy records stored on a public disk as a separate,
operator-controlled data operation.

## 0.2 RC dependency-audit boundary

**Status for `v0.2.2`: not in use.** The November lock refresh
(`typescript-eslint` `8.73.0` and its `minimatch`) removed the deferred chain,
and the December `cross-spawn` `7.1.2` update cleared the one critical advisory
raised since (GHSA-ghv9-86vm-4v8m, outside the allowlist). `npm audit` reports
no vulnerabilities, so `scripts/check-npm-audit.mjs` exits before its date
check and the expired 2026-11-30 date gates nothing. If the reviewed chain
reappears, the check fails on that date until the exception is reviewed again.
The allowlist and its tests stay so such a reappearance is classified rather
than silently accepted. The rest of this section is the
historical record for the 0.2 RC line.

Production dependencies audit cleanly:

```bash
npm audit --omit=dev --audit-level=high
```

The full audit still reports exactly seven high-severity findings in the
development-only chain comprising `@eslint/config-array`, `@eslint/eslintrc`,
`brace-expansion`, `eslint`, `eslint-plugin-import`, `eslint-plugin-react`, and
`minimatch`. The reviewed lint command supplies repository-owned paths and does
not expose this toolchain to application requests or production input.

ESLint `10.8.0` is available, and current `@eslint/js` and
`typescript-eslint` releases admit ESLint 10. As verified on 2026-07-29, the
stable `eslint-plugin-import@2.32.0` peer range admits ESLint only through 9,
while the stable `eslint-plugin-react@7.37.5` range admits it only through
`^9.7`. The compatibility preflight therefore stopped without installing an
invalid peer graph. No forced install, `--legacy-peer-deps`, override, plugin
downgrade, or plugin removal was accepted.

This is a temporary compatibility deferral, not remediation. The reviewed
exception expires on 2026-11-30, and CI fails from 2026-12-01 if no supported
remediation has landed. `npm run audit:full` continues to fail when a compatible
fix appears, the advisory or package scope changes, severity escalates to
critical, or any unrecognised high finding appears. Low- and moderate-severity
findings remain visible in npm's full report but do not block this bounded
exception check.

## Stable v0.2.2 dependency state

`v0.2.2` keeps the exact Base `v0.2.0` pin. Its committed locks pass
`composer audit --locked` and `npm audit` with no advisories, resolved on
PHP 8.4 (the declared floor, now `^8.4.1`) and tested on PHP 8.4 and 8.5 with
Node 24, for both the demo and application install profiles.

## Stable v0.2.0 dependency state

The stable release exact-pins Base `v0.2.0` and includes the reviewed PHP and
frontend dependency updates. The committed PHP and JavaScript lockfiles pass
their Composer and npm security audit checks. The release also includes the
Inertia SSR environment settings and Vite development proxy defaults documented
in `CHANGELOG.md`.

## create-project flow (end users)

```bash
composer create-project xuple/evolayer-base-starter my-app
cd my-app && npm install && npm run build && php artisan serve
```

`npm run build` is the default frontend quality gate and runs both the client
bundle and the SSR bundle.

`post-create-project-cmd` runs `key:generate`, creates the SQLite database,
`migrate --seed`, clears stale route caches, `wayfinder:generate`, and
`evolayer:ontology:compile`. Demo admin: `test@example.com` / `password`.

## Route identity migration notes

The starter treats `/home` (host-owned route named `home`) as the canonical
authenticated entry point. Public `/` is named `welcome` and is the
logout/public landing route rendering the `evolayer/base` explainer. When
changing this contract in a downstream app, review:

- `config/fortify.php` `home`.
- Shell logo links, passkey success fallbacks, and any hard-coded `/dashboard`
  assumptions.
- Generated Wayfinder imports after route changes. Run `php artisan route:clear`
  before `php artisan wayfinder:generate --with-form --no-interaction`.

## How the package is resolved

The starter consumes the package from **Packagist** as a tagged release:

```jsonc
"require": { "xuple/evolayer-base": "0.2.0" }
```

No custom `repositories` entry ships in the public starter — Composer resolves
`xuple/evolayer-base` straight from Packagist, exact-pinned while `0.x`.
`composer.lock` **is committed**: the starter is a tested, reproducible
distribution and `composer create-project` installs the locked graph (Composer
honors a committed lock). Bump the framework deliberately via a release PR
rather than letting installs drift.

Created applications likewise commit their generated `composer.lock` so
deployments resolve the same dependency graph that was tested.

> **Pre-public staging (historical).** Before `xuple/evolayer-base` was
> published to Packagist, the starter resolved it from a private Forge `vcs`
> repository at `dev-main` (`ssh://git@<private-forge-host>/<owner>/evolayer-base.git`).
> That `repositories` block was removed when the starter moved to Packagist distribution; it is
> retained here only as internal context.

**Local side-by-side package dev (optional):** to edit the package locally and
have this starter pick it up without pushing to the forge, add an _uncommitted_
path override:

```bash
composer config repositories.evolayer-base path ../evolayer-base   # do not commit
```

## Patch-release checklist

1. Full verification suite green: `composer test`, `composer validate --strict`, `php artisan evolayer:doctor --strict --no-ansi`, `npm run types:check`, `npm run build` (client + SSR), `composer lint:check`, `npm run lint:check`, `npm run format:check`.
2. The exact-pinned dependency resolves the published package from Packagist — `composer validate --strict` must stay clean.
3. A clean Packagist `composer create-project xuple/evolayer-base-starter <dir>` (no `--repository` / `--stability` flags) succeeds end to end.
4. **Live AI** — add provider keys to `.env`, then run the relevant smoke
   commands. ThreadStudio's runtime-approved providers are **Gemini** (default) and
   **OpenAI** — both are selectable as `AI_THREAD_STUDIO_PROVIDER` and pass
   structured streaming. **Anthropic** is diagnostic-eligible but blocked for
   ThreadStudio runtime / pending re-verification: its non-streaming
   `php artisan evolayer:ai:smoke-test anthropic` passes, but
   `php artisan evolayer:ai:stream-check anthropic` currently returns zero
   `TextDelta` events and an empty final payload, so it is not runtime-approved
   for ThreadStudio runtime selection. **NVIDIA / OpenCode / OpenRouter** remain
   router-backed diagnostic-eligible probe candidates, not runtime-approved
   ThreadStudio providers.
   **`v0.2.3` release candidate status — Live AI: PASSED (OpenAI and Gemini).**

   | Check | Gemini (`gemini-flash-latest`) | OpenAI (`gpt-4o-mini`) |
   | --- | --- | --- |
   | `evolayer:ai:smoke-test` | passed | passed |
   | `evolayer:ai:stream-check` | passed (8 `TextDelta` events, all six fields) | passed (230 `TextDelta` events, all six fields) |

   Run 03:13–03:14 UTC on 2026-12-25 against commit
   `c27f299fe0e2d151900844decf3ddc210a7d820d` on a test host, PHP 8.5.13, with
   the patched `laravel/ai` 0.8.1 and the refreshed lock.

   **`v0.2.2` release candidate status — Live AI: OpenAI PASSED; Gemini
   non-streaming smoke WAIVED by the owner.**

   | Check | Gemini (`gemini-flash-latest`) | OpenAI (`gpt-4o-mini`) |
   | --- | --- | --- |
   | `evolayer:ai:smoke-test` | blocked by the provider (below); waived | passed |
   | `evolayer:ai:stream-check` | passed, about 22:20 UTC 2026-12-03 (8 `TextDelta` events, all six fields) | passed (241 `TextDelta` events, all six fields) |

   Run on 2026-12-03 against runtime commit
   `9a20d12b629d48b609b392229754d4174794537c` on a test host, PHP 8.5.13. From
   about 22:24 UTC every Gemini generation request returned HTTP 503
   `UNAVAILABLE`: "This model is currently experiencing high demand. Spikes in
   demand are usually temporary. Please try again later." The same 503 came
   back on `gemini-2.5-flash` and `gemini-flash-lite-latest` (diagnostic
   overrides only), and later on the stream check too, while the key's model
   listing returned 200. The Gemini non-streaming smoke test was therefore not
   passed. It was waived by the owner on 2026-12-04. This is a
   waiver, not a pass.
5. **Manual runtime smoke** — the following checks exercise browser behaviour
   that HTTP/string tests cannot verify. A human must perform them before
   tagging a release; no agent may claim these passed without actually running
   them in a browser.
    - Public `/` (route `welcome`) loads the EvoLayer Base explainer (`evolayer/base`).
    - Login/register path renders Fortify auth forms.

- Authenticated `/home` loads the Home launcher with command bar visible.
    - Home page command bar click opens the command palette (the default `AppLayout` → `app-sidebar-layout` header has no search-icon opener; the header search button in `resources/js/components/app-header.tsx` only belongs to the unused `app-header-layout` variant, which no routed page currently selects).
    - Home page command bar opens the command palette from a mobile viewport.
    - `Ctrl`/`Cmd`+`K` opens the command palette via keyboard shortcut.
    - Settings navigation reaches Profile, Security, and Appearance tabs.
    - Logout redirects back to the public landing page.
    - `/dashboard` loads (retained scaffold route, not the primary post-auth destination).

    **`v0.2.3` release candidate status — Human browser smoke: NOT PERFORMED.**
    Nobody looked at the pages by eye for this release. The owner decided on
    2026-12-25 to publish without a human look.

    In its place, an agent walked the checklist in headless browsers
    (Playwright 1.65.2: Chromium 158.0.8127.18, Firefox 159.0 and WebKit 27.2)
    against commit `2851b4058eee0633e27ab924563f84661edf607f`, served by
    `php artisan serve` with production-built assets. In each engine: the
    public `/` explainer; signing in, which landed on `/home` with the command
    bar; the palette opening, fully drawn, from a click on the command bar and
    from `Ctrl`+`K`; the Settings Profile, Security and Appearance pages; and
    signing out to `/`. At a 390×844 touch viewport, in Chromium and WebKit, the
    first three of those passed. No console or page errors were recorded.
    After the 2026-12-29 lock update for four packages, the same walk was run
    again against `602b99a`, with the same result.

    A passkey registered with Chromium's virtual authenticator on the
    `v0.2.1` and `v0.2.2` locks signed in after the same project moved to this
    release's locks. Real devices, other kinds of key and layout by eye were
    not covered.

    **`v0.2.0-rc.2` status — Human browser smoke: PASSED.**

    | Field | Value |
    | --- | --- |
    | Tester | The owner |
    | Date | 2026-07-28 |
    | Browser | Chrome 150.0.7871.182 (64-bit) on Windows 11 x64; spot-checked in Brave |
    | Runtime host | Ubuntu 24.04 LTS, headless |
    | Runtime commit | `9d03af75f9cfbf26f22f9503e3826ba4a83387f3` |
    | Runtime tree | `6eb5f49af1bca1c671fc6d38efda1aa1864eb828` |

    Every documented checklist item passed. `Cmd+K` was not applicable on
    Windows 11, which intercepts `Win+K`; `Ctrl+K` passed and exercises the same
    `metaKey || ctrlKey` handler. No release-attributable errors or warnings were
    observed in a clean Chrome Incognito profile with extensions disabled.

    Environment caveats are recorded with the attestation: the smoke ran against
    built assets served by `php artisan serve` rather than a Vite dev server,
    under `EVOLAYER_BASE_PROFILE=demo`, over a plain-HTTP origin, and with an
    unrelated Inertia SSR renderer reachable on the configured SSR port. That
    renderer was disclosed and assessed immaterial on recorded evidence: it
    differs from the tested runtime only in the three command-palette source
    files, and the palette emits no server-rendered markup.

    This 2026-07-28 human browser smoke applies only to the published
    `v0.2.0-rc.2` runtime.

    **Dependency-upgraded PR head status — Human browser smoke: PASSED.**

    | Field | Value |
    | --- | --- |
    | Tester | The owner |
    | Date | 2026-07-30 |
    | Operating system | Windows 11 Pro x64 |
    | Primary browser | Google Chrome 151.0.7922.72 (Official Build) (64-bit) |
    | Secondary browser | Brave 1.92.143 (Official Build) (64-bit), Chromium 150.0.7871.182 |
    | Runtime commit | `3b3200ff98bbad1de546e27700f75561c4637dd0` |
    | Runtime tree | `523556096ed6ff474bb632f8ab509e348942a615` |

    Chrome was updated, relaunched, and used for the final primary spot check.
    The tested dependency-upgraded runtime passed public landing-page rendering;
    login with the existing local test account; command-palette opening from its
    visible opener and with `Ctrl+K`; repeated opening; Escape closure and focus
    restoration; command search and execution; avatar/dropdown arrow-key
    navigation, Escape closure, and focus return; expanded-sidebar navigation;
    collapsed-sidebar tooltips; mouse and keyboard operation of the login
    checkbox; Thread Studio select interaction; the profile deletion dialog
    without destructive confirmation; appearance controls; responsive/mobile
    layout; and first-party Network requests. Chrome and Brave behaved
    consistently.

    Command execution was verified by navigating successfully to Thread Studio
    and by searching for `inb` and pressing Enter, which navigated to Inbox.

    No application exception, React hydration failure, or failed Inertia
    behaviour was observed. The only Console message was the expected
    development-only Laravel Boost browser logger:

    ```text
    Browser logger active (MCP server detected).
    Posting to: /_boost/browser-logs
    ```

    First-party document, JavaScript, CSS, font, favicon, and Inertia requests
    succeeded. No unexpected application `500` response was observed. The
    runtime used production-built assets; no Vite development or HMR endpoint
    was active.

    Registration was not separately exercised because the existing local test
    account was used. Standalone Radix Collapsible, Toggle, and ToggleGroup
    components have no live route and were not manually exercised. The header
    NavigationMenu exists only in an inactive layout and was not manually
    exercised. The exact-checkout SSR bundle and production-built assets were
    used, while PHP was served temporarily through Artisan over plain HTTP rather
    than Nginx/PHP-FPM. Social-preview verification remains outstanding.

    This 2026-07-30 attestation applies to the exact dependency-upgraded commit
    and runtime tree recorded above. It does not automatically cover a later
    commit or a changed runtime tree.

    **`v0.2.2` release candidate status — Human browser smoke: PASSED.**

    | Field | Value |
    | --- | --- |
    | Tester | The owner |
    | Date | 2026-12-03 |
    | Desktop | Google Chrome on Windows 11 (version not recorded) |
    | Phone | Google Chrome on Android (version not recorded) |
    | Runtime commit | `9a20d12b629d48b609b392229754d4174794537c` |
    | Commit tree | `30119e1b2c579404942932d4b37038c4474ccd7e` |
    | Runtime tree | `9b289c76e6d56d4a03e6735c413861b7c581574c` (after the demo-profile finalizer) |

    Every documented checklist item passed: the public `/` explainer; the login
    form and a new registration, which landed on `/home`; the Home launcher with
    its command bar; the command bar opening the palette by click on desktop and
    by tap on the phone; `Cmd`/`Ctrl`+`K` opening the palette; the Settings
    Profile, Security and Appearance tabs; logout returning to `/`; and
    `/dashboard`. The server log showed the corresponding requests and the
    application logged no errors.

    Environment: a clean checkout of the runtime commit, finalized with
    `EVOLAYER_BASE_INSTALL_PROFILE=demo` as CI does, production-built client
    and SSR assets with no Vite dev server, the commit's own Inertia SSR server,
    and PHP served by `php artisan serve` over plain HTTP rather than
    Nginx/PHP-FPM. Social-preview verification (item 6) remains outstanding.

    This 2026-12-03 attestation applies to the runtime commit and trees recorded
    above. The commit that records it changes only this file.

6. **Manual social preview smoke** — run on a staging/production URL with real
   `APP_URL` / optional `SITE_URL` values. Verify at least Slack, Teams,
   Discord, LinkedIn Post Inspector, Meta Sharing Debugger, WhatsApp, and
   iMessage / Apple Messages when available. Check Google URL Inspection and
   favicon recrawl where applicable. Do not claim platform preview support from
   local HTTP tests alone; live unfurlers cache and crawl differently.

    **Classification: post-publication verification, required before the
    release is declared complete — not a pre-tag gate.** Unlike item 5, this
    step carries no "before tagging" requirement, and it depends on a deployed
    public URL that does not exist until the release is published and hosted.
    This records the existing strictness rather than relaxing it: the release
    is not complete until the check is performed with real evidence, and a
    missing public URL is reported as an outstanding verification rather than
    treated as a pass.

    **`v0.2.0-rc.2` status — pending; no suitable public URL is available.**

7. Move the relevant `CHANGELOG.md` `[Unreleased]` entries into the new patch
   version immediately before tagging.

The first-hour install path has been rehearsed end-to-end from a clean
directory before tagging: `composer create-project` must resolve the current
starter release and its exact-pinned base package, apply the `laravel/ai` patch,
migrate/seed, generate Wayfinder and ontology, and then pass `npm install`,
`npm audit`, `npm run build`, `evolayer:doctor --strict`, and `composer test`.

## Distribution

`xuple/evolayer-base` and `xuple/evolayer-base-starter` are **public on GitHub
and published on Packagist**. The published Starter `v0.2.3` consumes Base
`v0.2.0`, exact-pinned while `0.x`, from Packagist. **GitHub is the public
publication source**. See the package `RELEASE.md` for the package-first release
flow.

## CI access note

Public CI runs on push, pull request, `workflow_dispatch`, and weekly (the
tests workflow, Monday 06:00 UTC, in this repository only). It no longer
needs a repository-access secret: `composer install` resolves the base package
from Packagist, then the workflows run validation, audits, generated frontend
contract preparation, build, strict doctor, tests, lint, and format checks.

## Open decisions

The base and starter packages are tagged, public, Packagist-visible, and covered
by public CI. Remaining launch polish: the minimum `evodevops.com/evolayer-base/docs`
page and external announcement copy. (Starter-side social-preview metadata and
the default OG image now ship in-repo.) The ThreadStudio provider roster is settled
(Gemini + OpenAI runtime-approved;
Anthropic diagnostic-eligible but blocked for ThreadStudio runtime / pending
re-verification; routers are router-backed diagnostic-eligible probe
candidates); what remains open there is Anthropic's structured-streaming
investigation. The public publication source is
`git@github.com:xuple/evolayer-base-starter.git`.
