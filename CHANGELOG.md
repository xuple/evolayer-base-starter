# Changelog

All notable changes to `xuple/evolayer-base-starter` are documented here. The
format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and
this project aims to follow [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.2.3] - 2026-12-29

### Security

- Updated the locked PHP dependencies within their existing constraints to
  clear 68 of the 69 Composer advisories reported against the previous lock
  (reported 2026-10-20 to 2026-12-23). Among them: Laravel Framework `13.44.1` →
  `13.49.0`, Fortify `1.44.0` → `1.45.0`, `symfony/http-foundation`,
  `http-kernel`, `mime`, `mailer`, `routing`, `serializer` and `error-handler`
  `8.1` → `8.2.2`, Guzzle `8.6.0` → `8.8.1`, `spatie/laravel-medialibrary`
  `11.23.14` → `11.25.3`, `spomky-labs/pki-framework` `1.6.3` → `1.7.0`,
  `cbor-php` `3.4.2` → `3.5.1`, `web-auth/webauthn-lib` `5.3.17` → `5.3.20`,
  `league/commonmark` `2.10.8` → `2.11.4`, Carbon `3.15.1` → `3.16.1` and
  `mtdowling/jmespath.php` `2.9.2` → `2.11.0`, and other updates within range:
  76 packages changed in all (71 updated, 4 added, 1 removed). The
  `xuple/evolayer-base` pin stays at exactly `0.2.0`.
- Updated four locked packages again for six advisories reported on 26–28
  December 2026, after the refresh above: `egulias/email-validator` `4.0.5` →
  `4.0.7` (two high), `league/commonmark` `2.11.4` → `2.12.0` (medium),
  `nesbot/carbon` `3.16.1` → `3.17.0` (medium and low) and `nette/utils`
  `4.1.6` → `4.1.7` (low). No other package moved. Of the two high ones in
  `egulias/email-validator`: the SMTP command injection through an unfolded
  line break can't be carried through Laravel's mailer, because
  `symfony/mime` refuses an address that contains control characters, as the
  advisory itself records. The quadratic CPU use in `RFCValidation` applies to
  apps that call `RFCValidation` themselves or through Symfony's validator,
  where a single address of a few hundred KB can hold a PHP worker for
  seconds; Laravel's own `email` rule in this lock (13.49.0) refuses an address
  longer than 254 bytes before it reaches the package.
- One advisory is waived, not cleared: `PKSA-q4kk-fdbg-szk2` (low, `laravel/ai`:
  no size limit on remote attachment downloads). `xuple/evolayer-base` `0.2.0`
  requires `laravel/ai` `^0.8.1`; the fixed releases are `0.11.3` and later in
  0.x and `1.2.4` and later in 1.x, where the structured-streaming patch no
  longer applies. The waiver is in
  `composer.json` under `config.audit.ignore`, with its reason
  and an expiry of 2027-01-31; Composer 2.10 otherwise refuses any
  `composer update` while the locked version is flagged. It goes when Base
  lifts the cap. New projects are told about it once, while `composer
  create-project` sets them up, and their README explains
  `config.audit.ignore`.
- Updated the npm lock to clear all three advisories `npm audit` reported, all
  transitive: `es-toolkit` `1.48.1` → `1.54.0` (high) and `semver` `6.3.1` →
  `6.3.2` (moderate) in production dependencies, and `minimatch` `11.0.9` →
  `11.0.23` (low, development only). `npm audit` reports no vulnerabilities.

### Added

- `tests/Unit/ComposerAdvisoryWaiverTest.php`: every Composer advisory waiver
  must name an expiry date (`expires YYYY-MM-DD` in its reason), and the suite
  fails once that date has passed. It runs in this repository only (it is
  export-ignored, so new projects don't inherit a test that starts failing on
  a fixed date), and the tests workflow now also runs weekly here (Monday
  06:00 UTC; the scheduled run does nothing in a project created from the
  starter), so a lapsed waiver or a new advisory shows up here.

### Changed

- Laravel Boost `2.10.4` → `2.11.2`, with the agent guidelines and skills
  regenerated on PHP 8.4.
- `RELEASE.md` is no longer copied into new projects (export-ignored, like
  `README.md` and `CHANGELOG.md`). Its release records no longer name people or
  their machines.
- The framework-update instructions in this README and in a new project's
  README now use `composer require xuple/evolayer-base:X.Y.Z
  --with-all-dependencies`. Base is pinned to one exact version, so the
  `composer update xuple/evolayer-base` they gave before moved nothing.
  `--with-all-dependencies` is needed because the starter requires
  `laravel/framework`, Inertia, Fortify and others directly: when a new Base
  needs a newer one of those, `--with-dependencies` keeps it locked and
  Composer stops with an error. The framework-bump workflow's
  `composer update xuple/evolayer-base` now uses `--with-all-dependencies` for
  the same reason.

### Fixed

- `composer evolayer:resync` no longer replaces an application's own
  ontology. It used to force-publish Base's `ontology.yaml` stub over the host
  file whatever it held. The publish now runs through
  `scripts/evolayer-publish-ontology.php`, which refreshes the file only when
  it is absent or declares `namespace: evolayer.base`, and skips it with a
  message when it declares any other namespace. Resync runs the script's
  `--check` as its first step. It refuses, and resync stops before the
  frontend, config or ontology is changed, when at that moment `ontology.yaml`
  can't be read, isn't valid YAML, declares no namespace, or would be published
  but is a symbolic link (dangling or not), isn't writable, or doesn't exist
  yet and its folder can't be written to. A failure in a later step, or a file
  changed while resync runs, can still leave part of the job done. The script's
  `--path=<file>` option, which inspects another file, works only with
  `--check`, and any other argument is refused. A host file that declares
  `evolayer.base` is still refreshed from the package, as before.

## [0.2.2] - 2026-12-04

### Added

- Configurable trusted proxies. Set `TRUSTED_PROXIES` in `.env` to a
  comma-separated list of proxy IPs/CIDR ranges, or `*`, so generated URLs,
  `request()->isSecure()`, and `request()->ip()` are correct behind Nginx or a
  load balancer. Blank trusts no proxy, except that the framework's automatic
  trust of the platform proxy on Laravel Cloud, Forge and Vapor hosts is
  unchanged; an explicit value overrides it. Read through
  `config/trustedproxy.php` on every request, so it works with `config:cache`.
  See `docs/local-dev-hosting.md`.

### Security

- Updated the locked PHP dependencies to clear the thirteen Composer advisories
  reported between 2026-10-28 and 2026-11-13 against the previous lock:
  Laravel Framework `13.33.0` → `13.43.0` (CVE-2026-128083, task output
  injection in `Concurrency`), and `symfony/filesystem`, `http-foundation`,
  `http-kernel`, `mime`, `routing`, `serializer` and `yaml` to their `8.1.10`/
  `8.1.11` patch releases, with the transitive updates those require.
  `composer audit --locked` is clean.
- Updated the npm lock to clear the advisories `npm audit` reported against
  the previous lock: `vite` `8.1.0` → `8.3.8`, `source-map-js` `1.2.1` →
  `1.2.4`, `zod` `4.4.3` → `4.6.7` (development only, through
  `eslint-plugin-react-hooks`), and `minimatch` through `typescript-eslint` `8.62.0` →
  `8.73.0`. The `shell-quote` override in `package.json` moves from `1.9.0`,
  which is now itself a vulnerable release, to `1.12.0`, with `concurrently`
  `9.2.4` → `9.2.5`. `npm audit` reports no vulnerabilities.

- Updated the locked passkey dependencies to clear forty Composer advisories
  newly listed against the previous lock: `web-auth/webauthn-lib` `5.3.5` →
  `5.3.17`, `web-auth/cose-lib` `4.5.2` → `4.8.2`, `spomky-labs/cbor-php`
  `3.2.3` → `3.4.2` and `spomky-labs/pki-framework` `1.4.2` → `1.6.3`. They
  are runtime dependencies of `laravel/passkeys`. No other locked package
  changed version; `symfony/polyfill-php81` `1.38.1` was added because
  `spomky-labs/cbor-php` `3.4` requires it. `composer audit --locked` is
  clean.

- Updated the npm lock to clear the critical `cross-spawn` advisory
  GHSA-ghv9-86vm-4v8m (command injection on Windows when spawning batch
  files), which the starter's CI audit gate reported against the locked
  `cross-spawn` `7.0.6`: `7.0.6` → `7.1.2`, within ESLint's existing `^7.0.6` range (development only).
  `npm audit` reports no vulnerabilities, so `npm run audit:full` passes again
  without using the dated ESLint exception.

### Changed

- Moved runtime packages in the lock together with the security update.
  Laravel `13.40+` adds the `QUERY` HTTP verb, and the generated Wayfinder
  routes only type-check from Wayfinder `0.1.22`: Wayfinder `0.1.20` →
  `0.1.23` and Inertia Laravel `3.3.0` → `3.7.0`. Guzzle moves `7.15.5` →
  `8.6.0`, with `guzzlehttp/psr7` `3.6.0` and `guzzlehttp/promises` `3.2.0`.
  Laravel `13.43.0` accepts Guzzle `^7.8.2 || ^8.0`, so Guzzle 8 is the newest
  release the constraints allow, not a minimum for the security fix.
- Moved development-only packages in the lock, because Wayfinder `0.1.21+`
  and Inertia Laravel `3.7.0` conflict with Boost older than `2.5`: Boost
  `2.4.13` → `2.10.4`, Laravel MCP `0.8.1` → `1.2.1` and Roster `0.5.1` →
  `1.0.0`. This is a lock-only change: Composer ran with `--no-scripts`, so
  the Boost guidance block and skills in `AGENTS.md`/`CLAUDE.md` are still the
  `2.4.13` output until they are regenerated in a follow-up change.
- Raised the declared PHP floor from `^8.4` to `^8.4.1`, the lowest version
  the locked Symfony packages accept.
- `doctrine/deprecations` (`1.1.6` → `1.2.0`) and `webmozart/assert`
  (`2.4.1` → `2.5.1`) also moved. They are runtime dependencies reached
  through `web-auth/webauthn-lib` and phpDocumentor, and were picked up by
  `--with-dependencies`.
- CI now tests on PHP 8.5 as well as PHP 8.4, and uses Node 24 in place of
  Node 22. The framework-bump workflow still resolves the lock on PHP 8.4,
  the declared floor, so the result installs on both versions.
- The production Inertia SSR server now listens on the host and port given by
  `INERTIA_SSR_URL` instead of the `@inertiajs/react` default of
  `0.0.0.0:13714`. The address is compiled into `bootstrap/ssr/` by
  `npm run build`, so rebuild after changing it. With the shipped default the
  renderer is loopback-only (`127.0.0.1:13714`); a renderer that must accept
  connections from another host or container needs an `INERTIA_SSR_URL` whose
  host is an address the renderer can bind. The build reads the URL from the
  process environment first and then from the root `.env` only, the sources
  Laravel reads; `.env.local` and `.env.[mode]` are ignored for this value.
  The build rejects a set but blank value, non-`http` URLs, and URLs carrying
  credentials, a path, a query, or a fragment.
- Refreshed the `laravel/ai` vendor patch dossier (`patches/README.md`) to the
  locked `v0.8.1` target and recorded the 2026-10-02 upstream check: the
  structured-streaming guard is still present through `laravel/ai` `v1.0.1`,
  and the patch stops applying from `v0.10.0`.

- Refreshed the rest of the committed PHP dependency lock within the existing
  constraints, resolved on PHP 8.4 (the declared floor): Fortify `1.37.3` →
  `1.44.0`, Pint `1.30.0` → `1.32.3`, Pest `4.7.4` → `4.7.8`, PHPUnit
  `12.5.30` → `12.5.33`, Media Library `11.23.3` → `11.23.14` and Pao `1.1.2`
  → `1.1.6`, with Laravel Framework `13.43.0` → `13.44.1`, the Symfony
  components to `8.1.12`, `brick/math` `0.17.2` → `1.0.0` and other transitive
  patch releases (46 locked packages in all, including the Sail removal below).
  Fortify `1.44` requires `laravel/passkeys` `^0.3`, so it moves `0.2.1` →
  `0.3.0`. `composer audit --locked` and `npm audit` are clean.
- Regenerated the Boost guidelines block and skills on PHP 8.4 with the locked
  Boost `2.10.4`, finishing the follow-up noted above. Boost 2.10 replaces the
  Pest-only `pest-testing` skill with `testing-best-practices` (removed from
  `.claude/skills/` and `.agents/skills/`, since Boost does not prune skills it
  no longer ships) and adds `infer-conventions`; `boost.json` follows.
  `AGENTS.md`/`CLAUDE.md` now say the block is regenerated on PHP 8.4, because
  Boost writes the running PHP version into it, and `scripts/boost-update.php`
  skips regeneration on any other PHP minor (`BOOST_UPDATE_ANY_PHP=1`
  overrides), so a `composer update` on a newer runtime cannot rewrite the
  committed guidance.

### Removed

- `laravel/sail` from `require-dev`. The starter ships no Sail compose file and
  documents no Sail workflow; the Boost guidelines block drops its Sail line.

### Fixed

- Removed the generated-application blocks (the operational-profile banner and
  the generated-application identity note) that #30 committed into `AGENTS.md`
  and `CLAUDE.md`. `scripts/evolayer-finalize-install.php` writes them into
  applications created with `composer create-project`; the public starter's own
  guides must not carry them. A contract test now asserts that the starter
  ships both guides without either block.

## [0.2.1] - 2026-10-01

### Fixed

- Corrected the tracked resync manifest (`.evolayer/resync.lock.json`) to
  record the stable Base dependency already pinned by Composer:
  `xuple/evolayer-base` `v0.2.0` at `df00dfd85538fe2d2426bb80a06a52683190fa1b`.
  Package-managed files and their hashes are unchanged.

## [0.2.0] - 2026-10-01

### Added

- Added an application install profile with explicit preparation and
  verification for generated application contracts.
- Added private contact attachment storage and authenticated downloads.

### Changed

- Updated the exact Base dependency pin to stable `xuple/evolayer-base` `0.2.0`.
- Updated the Laravel and frontend dependency graphs, including Laravel
  Framework `13.33.0`, Inertia Laravel `3.3.0`, CommonMark `2.10.3`, and
  Flysystem `3.36.0`.
- Made Inertia SSR endpoints configurable through `INERTIA_SSR_*` settings and
  aligned the Vite development defaults with `APP_URL` and the example proxy.

### Fixed

- Preserved Boost skills during Composer updates when JavaScript dependencies
  are not installed.
- Expanded CI coverage for application and demo profiles and kept generated
  distributions' patch documentation intact.

### Security

- Updated locked PHP and JavaScript dependencies to resolve current Composer
  and npm advisories. `composer audit --locked` and the production and full npm
  audit checks pass.

## [0.2.0-rc.2] - 2026-07-28

### Added

- Integrated the official Starter-owned `application` profile with EvoLayer
  Base's profile lifecycle. Fresh generated applications can select application
  posture before migrations and seeding, so public registration and the known
  demonstration account are never enabled or created during a normal
  application install.
- Added reviewed profile preparation and non-mutating verification checks for
  generated Wayfinder and ontology contracts, Starter-owned authentication,
  navigation, guidance, seeding, frontend inputs, and page-surface
  classification. The ignored preparation receipt is local workflow evidence,
  not an attestation.
- Added distribution-strict manifest refresh and check commands. The tracked
  manifest is bound to the exact public Base ZIP reference and canonical managed
  descriptors while keeping Starter-owned navigation and public layout source
  outside Base ownership.

### Changed

- The Starter now exact-pins public `xuple/evolayer-base:v0.2.0-rc.2`, which
  resolves to commit `73f30df35a1a416d07e65044257c7c1a11ce9455` at both the
  source and dist reference.
- Command-palette focus restoration is consumed from Base's package source
  rather than implemented locally. The corrected `command-palette-dialog.tsx`,
  `ui/command.tsx`, and `command-palette-provider.tsx` bytes arrive through the
  supported resync and manifest-refresh process, so the Starter keeps no
  parallel fix for a package-owned surface.
- Generated repository metadata separates `kind: generated-application` from
  operational profile intent. Fresh kitchen-sink installations remain in
  `demo`; legacy `mode: application` identifies origin only and does not
  silently select application posture.
- Existing legacy `test@example.com` accounts are preserved and reported for
  deliberate operator resolution during demo-to-application transitions. They
  are never deleted or adopted using weak identity heuristics.
- Public, authentication, application, settings, and administration pages now
  resolve through explicit Starter-owned page-surface rules. Public pages do
  not inherit the authenticated application shell merely because a user is
  signed in.
- The exact supported upgrade path starts from Starter `v0.1.19` with Base
  `v0.1.9`, adopts only recognised pristine provenance, explicitly selects the
  target profile, reconciles Starter-owned source, prepares generated contracts,
  and verifies the resulting state.

### Fixed

- Mobile sidebar navigation now closes after a selection, so the chosen page is
  visible instead of remaining behind the open navigation sheet.
- The public metadata response test explicitly disables Inertia SSR before
  issuing its request. It previously asserted whichever markup happened to be
  produced, so an unrelated SSR process reachable on the configured SSR port
  could change the rendering path and the assertion outcome. The test now pins
  the deterministic Blade fallback regardless of ambient SSR availability.

### Security

- Contact attachments now default to private storage. New installations set
  `MEDIA_DISK=local`, attachment bytes live under `storage/app/private`, and
  links are served through an authenticated, verified-admin Starter route
  instead of a public static path. Existing deployments must set `MEDIA_DISK`
  to a private disk explicitly; changing the default neither moves existing
  Media Library files nor rewrites their recorded disk.
- CI blocks production npm advisories and separately checks the full npm audit
  against a bounded, expiring exception for the reviewed development-only
  ESLint dependency chain.

## [0.1.19] - 2026-07-04

### Fixed

- The Vite config now bundles all SSR dependencies (`ssr: { noExternal: true }`),
  so the built `bootstrap/ssr` server is self-contained. Slim deployment images
  that ship the SSR build without `node_modules` previously FATAL'd on boot
  (`ERR_MODULE_NOT_FOUND: react`) and Inertia silently fell back to client-side
  rendering. Harmless for classic deploys where `node_modules` is present.
  Existing generated apps don't receive `vite.config.ts` via resync — apply the
  one-liner by hand (see the hosting guide) if you containerize.

## [0.1.18] - 2026-07-03

### Changed

- **BREAKING (pre-1.0 route-contract cleanup).** The authenticated Home is now
  **host-owned** by the starter. Public `/` is renamed to route `welcome`
  (component `evolayer/base`); the authenticated launcher `/home` is a
  starter-owned route named `home` rendering a new host-owned
  `resources/js/pages/home.tsx`. This removes a hidden Wayfinder compile-time
  coupling — the shell no longer imports a feature-gated package route
  (`@/routes/evolayer/base`) for canonical Home, so type-checking/building with
  `EVOLAYER_BASE_EXAMPLE_MARKETING_PAGES=false` no longer fails. Route names now
  match developer expectations: `welcome` = public root, `home` = authenticated
  launcher, and public chrome links move from `home()` to `welcome()`. Requires
  `xuple/evolayer-base` `0.1.9`, which drops the package `evolayer.base.home`
  route and renames the public explainer `evolayer/about` → `evolayer/base`.

## [0.1.17] - 2026-07-02

### Added

- Config-driven local-business structured data. Setting `SITE_JSONLD_TYPE` (one or
  more schema.org types, comma-separated) emits a business node in the JSON-LD
  `@graph` with any of `SITE_JSONLD_TELEPHONE`, `SITE_JSONLD_EMAIL`,
  `SITE_JSONLD_AREA_SERVED`, `SITE_JSONLD_PRICE_RANGE` and `SITE_JSONLD_SAME_AS`
  (comma-separated URLs), plus the site logo/OG image folded in. Rendered
  server-side in the initial HTML and mirrored client-side by `SiteHead`; a blank
  `SITE_JSONLD_TYPE` leaves output unchanged (WebSite + optional Organization).
  `SITE_JSONLD_SAME_AS` also enriches the existing Organization-from-logo node.
- `SITE_ASSET_VERSION` + the `useVersionedAsset()` hook: append a global `?v=`
  cache-buster to public asset paths referenced from React (relative-preserving,
  CDN-safe), so replacing an image in place is picked up past a CDN cache. Blank
  (off) by default; exposed on the shared `site.assetVersion` prop.

### Fixed

- `SiteMetadataTest::useStarterSiteDefaults()` is now a hermetic fixture: it pins
  the full set of host-overridable fields the starter-default preview assertions
  check (theme colour, robots, OG locale, social image URL/alt/dimensions/type/
  version, Twitter handles, structured-data toggle) instead of only four. A
  generated app that brands its own social preview (custom `SOCIAL_IMAGE_ALT`,
  `SOCIAL_IMAGE_VERSION`, `SITE_THEME_COLOR`, …) no longer inherits false
  failures from `test_public_landing_initial_html_contains_default_preview_metadata`.
  That test now also injects hostile `.env`-style overrides before the fixture
  runs, so it doubles as a neutralisation guard.

## [0.1.16] - 2026-06-30

### Added

- Single-source public landing branding: the Inertia title callback derives its
  separator from the shared `site.name`, `PublicLayout`/`about.tsx` render from
  the brand contract (`useBrand()`), and blank `SITE_NAME` now inherits
  `EVOLAYER_BASE_BRAND_NAME` (then `APP_NAME`) while blank `SITE_TITLE_TEMPLATE`
  derives from the resolved site name — so a brand change no longer leaves stale
  public nav or title text.
- CONTRIBUTING note recording the accepted starter↔package patch-mechanism
  asymmetry (starter `cweagans/composer-patches` vs package `apply-patches.php`).

### Fixed

- The `PublicLayout` registration link is now wrapped in `@chisel-registration`
  markers and registered in `chisel-paths.php` / `chisel.php`, so an
  `install:features` auth-trim that drops registration no longer leaves a
  dangling `register()` reference (previously only `welcome.tsx` was guarded).
- The `about.tsx` CTA uses the `login()` Wayfinder route helper instead of a
  hardcoded `/login`, so it tracks any Fortify route prefix/domain.
- The authenticated `/home` greeting reads the server-provided `greetingHour`
  prop from base 0.1.8 instead of `new Date()` in render, removing an
  SSR/hydration mismatch under server/client timezone differences.

### Changed

- Consume `xuple/evolayer-base` 0.1.8 (exact-pinned), refreshing `composer.lock`
  and the `.evolayer/resync.lock.json` manifest.

## [0.1.15] - 2026-06-29

### Changed

- Switched the Vite font pipeline from build-time Bunny CDN fetching to the
  local `@fontsource/instrument-sans` package so fresh installs do not fail when
  remote font fetches time out during `npm run build`.
- Bumped the exact-pinned base package from `xuple/evolayer-base` `0.1.6` to
  `0.1.7`, picking up the package-normalized frontend stubs.
- Refreshed the Composer lockfile and EvoLayer resync manifest against the
  published base `v0.1.7` release.

## [0.1.14] - 2026-06-29

### Changed

- Bumped the exact-pinned base package from `xuple/evolayer-base` `0.1.5` to
  `0.1.6`, picking up the package's Laravel AI SDK alignment and refreshed
  framework stubs.
- Refreshed the committed Composer and npm lockfiles, including Laravel AI
  `0.8.1`, Laravel Framework `13.17.0`, and current in-range frontend tooling
  updates.
- Updated the EvoLayer brand defaults and resync lock metadata generated from
  the refreshed base package.

### Tests

- Tightened the kitchen-sink contract test so it only treats
  `EVOLAYER_BASE_EXAMPLE_*` and `EVOLAYER_BASE_FEATURE_*` keys as boolean
  enablement flags; string-valued brand keys are intentionally excluded.

## [0.1.13] - 2026-06-19

### Changed

- The generated-app README is now genuinely useful, not a thin stub. It ports the
  operational content developers actually need — example surfaces + feature flags,
  AI providers + `evolayer:ai:stream-check`, `evolayer:resync`, tooling/verification
  — in an *app-voiced* form, while dropping the starter's marketing/distribution
  chrome (badges, social image, `create-project` Quick Start, developer-preview)
  that is wrong inside a generated app. [EDV-11]

## [0.1.12] - 2026-06-19

### Fixed

- Generated apps no longer inherit the *starter's* `CONTRIBUTING.md` (shipped in
  the dist, describing contributing to the public starter). The finaliser now
  replaces it with app-appropriate guidance. [EDV-11]

## [0.1.11] - 2026-06-19

### Fixed

- Generated apps now always get a README. The starter's `README.md` is
  `export-ignore`d from the Composer dist, so `create-project` apps shipped
  **without one** (and the finaliser's README branding silently no-op'd). The
  finaliser now writes a fresh, app-appropriate README when none is present. [EDV-11]

## [0.1.10] - 2026-06-18

### Fixed

- Generated-app identity insertion is now `boost:update`-idempotent: the banner is
  surrounded by single blank lines (no double blanks for boost to normalize) and
  the committed agent docs are boost-normalized — so a generated app's
  `composer update` no longer churns `AGENTS.md`/`CLAUDE.md`. [EDV-10]

### Notes

- `boost:update` detects JS-provided skills (e.g. `inertia-react-development`)
  from installed packages. Run `npm install` before `composer update` so those
  skills are not pruned for lack of `node_modules`.

## [0.1.9] - 2026-06-18

### Added

- Generated-app identity finalization in `post-create-project-cmd`: new apps keep
  the inherited Composer package name for lock stability, receive generated-app
  notes in `README.md`, `AGENTS.md`, and `CLAUDE.md` (kept byte-identical), and
  record the suggested private app package name in `.evolayer/project.json`.

### Fixed

- Finalizer only brands during `composer create-project` (explicit
  `--create-project` flag), so a manual run can't self-brand the starter source.
- Normalized `resources/js/hooks/use-brand.ts` formatting (greens `format:check`).

## [0.1.8] - 2026-06-15

### Changed

- Bumped `xuple/evolayer-base` `0.1.4` → `0.1.5` via the scheduled framework-bump
  workflow, picking up the package's config-driven branding
  (`evolayer.base.brand` + `useBrand()`), the manifest-safe
  `evolayer:resync` / `evolayer:eject` commands, and `evolayer:profile`
  demo/lean profiles.
- Rewrote `README.md` as a public docs hub — hero, badges, nav links, The
  Promise, Quick Start, "Why EvoLayer Base?", and "Choose Your Path" — with deep
  links to the live Diátaxis docs at `evodevops.com/evolayer-base/docs`. The
  long-form patch / resync / pre-applied / social sections were condensed.

### Added

- Documented "docs touchpoints" in `AGENTS.md`, `CLAUDE.md`, and
  `CONTRIBUTING.md`: when repo behaviour changes (commands, flags, config, the
  contract, the promise), update the matching page in the `evodevops.com` docs
  site so the repos and the live docs stay in sync.
- Added the ThreadStudio hero preview image
  (`public/social/thread-studio-preview.png`).

## [0.1.7] - 2026-06-14

### Added

- Added a starter-owned `config/site.php` metadata contract, shared Inertia
  `site` prop, reusable `SiteHead` component, Blade fallback tags, and a default
  social preview image for public link previews.

### Changed

- **Test runner is now Pest-first.** The starter ships Pest 4 layered on
  PHPUnit 12, and `composer test` runs `php artisan test` (Pest). Write new
  tests in Pest's `it()` / `test()` style; existing PHPUnit `Tests\TestCase`
  classes still run under Pest, so conversion is opportunistic — green tests are
  not mass-rewritten. (Reverses the earlier PHPUnit-only posture.)
- **The starter now ships a committed, reproducible `composer.lock`.**
  `xuple/evolayer-base` is exact-pinned (`0.x`) and `composer create-project`
  installs the locked dependency graph rather than re-resolving to latest. The
  CI lock guards are inverted accordingly — the lock must be tracked, not
  `.gitignore`d, and not `export-ignore`d. Bump the pin via a release PR, not by
  letting installs drift. (Reverses the earlier no-committed-lock policy.)
- Updated `composer evolayer:resync` to use the package's
  `evolayer-base-frontend-preserve-overrides` publish tag so package-owned
  frontend stubs refresh without overwriting starter-owned landing pages. This
  requires an installed `xuple/evolayer-base` version that provides the tag. The
  wrapper additionally force-publishes the package-owned `config` and `ontology`
  stubs (which intentionally track upstream) and regenerates Wayfinder + ontology
  artifacts — steps outside the manifest-safe `php artisan evolayer:resync`,
  which only refreshes pristine framework-managed frontend surfaces.

## [0.1.6] - 2026-06-11

### Added

- Added optional `VITE_DEV_SERVER_ORIGIN` support so hosted local development
  can publish Vite assets and HMR through the browser-visible app origin while
  still binding Vite to the fixed loopback `VITE_DEV_SERVER_PORT`.

### Changed

- Documented agent handoff expectations for hosted Vite dev-server sessions and
  clarified that LAN/dev-domain HMR/origin policy stays downstream-specific.

### Tests

- Added starter shell contract coverage for the Inertia title suffix callback,
  layout resolver branches, and mirrored `AGENTS.md` / `CLAUDE.md` guidance.

## [0.1.5] - 2026-06-10

### Added

- Added optional `VITE_DEV_SERVER_PORT` support so hosted local development can
  bind Vite to a fixed loopback port with `strictPort` using plain
  `npm run dev`.

### Changed

- Updated hosted Nginx/PHP-FPM local-development docs to prefer the env-driven
  fixed-port Vite workflow and refreshed the current public version line.

## [0.1.4] - 2026-06-10

### Added

- Added shell contract coverage for the public `/` route versus authenticated
  `/home` (`evolayer.base.home`), command-palette mounting, and centralized
  navigation wiring.

### Changed

- The authenticated shell now treats `/home` as the canonical Fortify landing
  path for successful login, registration, verification, password reset, and
  passkey fallback flows. Public `/` remains the logout/public landing route.
- Sidebar, header, settings, and command-palette navigation now share the same
  navigation source.
- Wayfinder generation paths now clear stale route caches first, and the lint
  workflow pins Node 22 to match the tests workflow.
- Added a semantic `brand-foreground` color token for brand-filled UI.

### Fixed

- Mounted the global command-palette provider and dialog in the Inertia app shell
  and connected the header search affordance to the same palette.

## [0.1.3] - 2026-06-09

### Added

- Added a hosted Nginx/PHP-FPM first-hour guide covering Laravel writable
  directories, the SQLite database file, `tempnam()` troubleshooting, and
  proxied Vite `--strictPort` usage.
- Added a generic Nginx dev vhost example for PHP 8.4-FPM and Vite HMR.

### Changed

- Refreshed public-state documentation now that the starter is public on GitHub
  and Packagist, CI is live, and the current public line is starter `v0.1.3`
  with base `v0.1.1`.
- Clarified that the starter repository intentionally omits `composer.lock`, but
  created client applications should normally commit their generated lockfile.

## [0.1.2] - 2026-06-09

### Fixed

- Added an npm override for `shell-quote` 1.8.4 so fresh public installs no
  longer report the critical audit finding through `concurrently` during
  `npm install`.

## [0.1.1] - 2026-06-09

### Fixed

- Corrected the starter PHP floor to `^8.4`, matching the package and Laravel 13
  dependency stack. Pairs with `xuple/evolayer-base` v0.1.1.
- Public GitHub Actions now run on PHP 8.4 only, create `.env` before Composer
  scripts that need app context, and generate Wayfinder / ontology files before
  frontend linting resolves imports.

## [0.1.0] - 2026-06-09

First public release — the publicly installable starter for the EvoLayer Base
**developer preview**. Pairs with `xuple/evolayer-base` v0.1.0 (consumed as
`^0.1` from Packagist). Pre-1.0; APIs may change before 1.0.

EvoLayer Base Starter — the Laravel React Inertia starter kit with the EvoLayer
Base layer pre-wired. Part of the EvoDevOps starter-kit family.

### Added

- `composer create-project xuple/evolayer-base-starter` scaffold, a thin fork of
  `laravel/react-starter-kit` requiring `xuple/evolayer-base`.
- Kitchen-sink posture: every `EVOLAYER_BASE_EXAMPLE_*` flag enabled in
  `.env.example`; committed EvoLayer frontend so the repo clones and builds.
- Host-side integration pre-applied: `evolayer` shared prop in
  `HandleInertiaRequests`, `HasRoles` on `User`, `useExampleNavItems()` in the
  sidebar, `evolayer` prop typing, `|` title separator, and a `DatabaseSeeder`
  that seeds the AI capability ledger plus an admin demo user
  (`test@example.com`).
- `laravel/ai` structured-streaming patch committed to `patches/` and applied via
  `cweagans/composer-patches` (`extra.patches`, root-relative).
- Spatie config + migrations committed (`permission`, `activitylog`,
  `medialibrary`, `tags`); EvoLayer migrations auto-load from the package.
- Minimal post-create hook (`key:generate`, sqlite, `migrate --seed`,
  `wayfinder:generate`, `evolayer:ontology:compile`) and a `composer evolayer:resync`
  script to re-publish the package frontend on upgrade.
- Public contribution, security, and support policies (`CONTRIBUTING.md`,
  `SECURITY.md`, `SUPPORT.md`).
- `tests/Feature/KitchenSinkContractTest.php` locks the documented kitchen-sink
  install posture: every `EVOLAYER_BASE_*` env key read by `config/evolayer.php`
  is set to `true` in `.env.example`, the shared `evolayer.base.{examples,features}`
  Inertia prop exposes them all, and disabling a flag propagates to the prop.
- README section "Where this sits in the EvoDevOps family" positioning Base as
  the AI / ontology / blocks substrate, with sibling layers (Commerce / SaaS /
  RLS) planned in their own starter repos.
- Agent-support tooling: `AGENTS.md` and `CLAUDE.md` (byte-identical) carrying the
  package/starter boundary, feature-flag conventions, and verification suite;
  Laravel Boost as a `require-dev` dependency with `.mcp.json`, `.codex/config.toml`,
  and `opencode.json` wiring `php artisan boost:mcp` for Claude Code, Codex, and
  OpenCode; six Boost skills published under `.claude/skills/` and `.agents/skills/`.
  The MCP layer assumes dev dependencies — `composer install --no-dev` omits Boost.
  The test runner is documented as PHPUnit-first.
- `CONTRIBUTING.md` "Where does my change belong?" routing matrix mapping
  concrete paths to starter / package / both, plus an explicit rule against
  editing `vendor/xuple/evolayer-base` from this starter (also surfaced in
  the README).
- `CONTRIBUTING.md` "Feature-flag conventions" section distinguishing
  `EVOLAYER_BASE_EXAMPLE_*` (bundled demo surfaces) from
  `EVOLAYER_BASE_FEATURE_*` (substrate capabilities), with PR documentation
  requirements for new flags.
- `CONTRIBUTING.md` "Testing scope" section: the starter ships PHPUnit
  Feature/HTTP coverage only; browser/E2E coverage belongs in the package.
- Starter CI fails the build if `composer.lock` is committed to the repo, and
  the tests workflow enforces `evolayer:doctor` strictness — any advisory from
  the (otherwise informational, zero-exit) doctor command now fails the build.

### Changed

- `composer evolayer:resync` now also publishes the `evolayer-base-ontology`
  tag, so `ontology.yaml` refreshes alongside the frontend and config when a
  newer `xuple/evolayer-base` release lands. Previously the ontology stub
  stayed stale through resync until manually re-published.
- `ontology.yaml` `change_event` entity now fully matches the package's published
  schema after resync: `actor_user_id` → `actor_type` + `actor_id`; the `actor`
  relation is `morph_to → any` (was `belongs_to → user`, vs the migration's
  polymorphic `nullableMorphs('actor')`); `tenant_id: string?` is present;
  `subject_id` is `ulid?`; `created_at` / `updated_at` added.
- `ontology.yaml` now carries the package's broader ontology↔migration sync
  corrections: `form_submission.honeypot`, AI invocation subject/tenant/cost/
  duration fields, attempt provider metadata, `ai_capability.conditions`, and
  timestamps are declared; AI invocation statuses now match runtime
  (`started` / `succeeded` / `failed`); and provider/model details live on
  invocation attempts rather than the parent invocation entity.
- `npm run build` defaults to the combined client + SSR build (`build` runs
  `build:ssr`).
- Spatie host-owned migrations use ULID-compatible morph columns
  (`nullableUlidMorphs` / `ulidMorphs` on `activity_log.subject_id`,
  `taggables.taggable_id`, `media.model_id`) so PostgreSQL hosts can point them
  at EvoLayer ULID models.
- Vite production output splits vendor chunks.
- README "Features" intro distinguishes example surfaces
  (`EVOLAYER_BASE_EXAMPLE_*`) from substrate capabilities
  (`EVOLAYER_BASE_FEATURE_*`); the `CONTACT_ATTACHMENTS` flag was previously
  described under the `EXAMPLE_*` prefix by mistake.
- README opening softened: the starter is a Laravel host application carrying
  EvoLayer-published examples, not a copy of package internals.
- ThreadStudio provider posture aligned to the package's Verified Runtime Strategy:
  README, `.env.example`, and the resynced `config/evolayer-ai.php` describe
  **Gemini** (default) and **OpenAI** as the runtime-approved/selectable ThreadStudio
  providers; **Anthropic** as diagnostic-eligible but blocked for ThreadStudio
  runtime / pending re-verification (structured streaming emits no usable
  `TextDelta` events); and **NVIDIA / OpenCode / OpenRouter** as router-backed
  diagnostic-eligible probe candidates, not runtime-approved.
  `OPENAI_CHAT_MODEL` (`gpt-4o-mini` default) added so OpenAI resolves a default
  model. The published config and ThreadStudio frontend were resynced to the
  package's Verified Runtime Strategy snapshot.
- Starter CI generates the Wayfinder helpers and compiles the ontology (after
  creating + migrating the SQLite database) before `npm run types:check` and
  `npm run build` — without these the gitignored generated route/action/ontology
  types are absent on a fresh CI checkout.
- Starter CI consumes the package's `evolayer:doctor --strict --no-ansi`
  exit-code contract directly, replacing the earlier grep-the-summary-line
  wrapper.
- `composer setup` creates the SQLite database file before migrating, so a fresh
  direct clone sets up without a manual `touch`.
- Frontend identity fixes: the `Repository` / `Documentation` links point at the
  EvoLayer Base repo and docs (not the upstream Laravel kit); `welcome.tsx` is
  documented as the inherited Laravel-kit fallback retained for the chisel
  auth-trim flow; README opening tightened and public-facing URLs marked
  post-launch.

### Notes

- Historical: during private pre-public staging, the package resolved from the
  Forge `vcs` repository at `dev-main` while `composer.lock` stayed uncommitted.
  The public line now resolves `^0.1` from Packagist. See `RELEASE.md`.

[Unreleased]: https://github.com/xuple/evolayer-base-starter/compare/v0.2.3...HEAD
[0.2.3]: https://github.com/xuple/evolayer-base-starter/compare/v0.2.2...v0.2.3
[0.2.2]: https://github.com/xuple/evolayer-base-starter/compare/v0.2.1...v0.2.2
[0.2.1]: https://github.com/xuple/evolayer-base-starter/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/xuple/evolayer-base-starter/compare/v0.2.0-rc.2...v0.2.0
[0.2.0-rc.2]: https://github.com/xuple/evolayer-base-starter/compare/v0.1.19...v0.2.0-rc.2
