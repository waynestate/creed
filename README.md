<div align="center">
  <a href="site/index.html"><img src="docs/readme/hero.jpg" width="100%" alt="CREED's front page: the title page of the Wayne State App Stack Code, 2026 edition, with clause §0.1 spelling out the name, and a green cloth-bound book stamped with CREED's keystone arch mark."></a>
</div>

# CREED

<div align="center">
  <img src="docs/readme/badges/php.svg" alt="php ^8.3">
  <img src="docs/readme/badges/license.svg" alt="license MIT">
  <img src="docs/readme/badges/policy.svg" alt="policy schema v1, 6 components">
</div>

**C**&IT **R**ules for **E**very **E**nterprise **D**eveloper.

**The standard everything rests on.** The Wayne State App Stack Code: one policy file, one reader, and an
inspector who stamps what he finds.

**Not to be confused with:** CREED is the rules; PROCTOR checks an app against them.

Checks: `composer ci` (the same command CI runs on git.wayne.edu).

Front page: [`site/index.html`](site/index.html), a static page you can open in a browser or serve from `site/`.
On Citadel it is served by the raw-PHP deploy layer in [`deploy/`](deploy/): a Squire kit whose front controller serves `site/` behind HELMET's security headers. For local development, keep serving `site/` directly.

Live PHP: [`/php`](https://creed.apps.wayne.edu/php/) (`site/php/index.html`) shows the whole PHP lifecycle as of now, with every release's timeline from first alpha to last security fix, and, per framework major, which PHP lines Composer allows, which Laravel's support table announces (CakePHP and Slim publish none a server can read, so they show as unknown) and which passed our own test (green needs both), read from php.net, php-src, the php.net wiki, endoflife.date, Packagist, Laravel's releases.md and `data/framework-php-tests.json` by `deploy/public/php-feed.php` and at most 30 minutes behind; served from `site/` alone it reads endoflife.date and php-src from the browser and says so. See [The live PHP page](docs/guides/live-php.md).

One command, two clouds, zero excuses. Higher.

![Singer of the band Creed in a white tank top and black leather pants on a stage with a red backdrop, one arm stretched out over a cheering crowd](docs/readme/creed-band.gif)

CREED is the Wayne State app stack's version policy, as data. One file,
`policy/policy.json`, lists the support dates for PHP, Laravel, Node, MySQL,
Vue and Inertia, plus the rules every check runs against. A small
framework-free PHP reader, `Waynestate\Creed\Policy`, answers the one question
every tool needs: what state is this version in, on this date?

## Documentation

The documentation site lives at [`site/docs/index.html`](site/docs/index.html) and deploys to [https://creed.apps.wayne.edu/docs/](https://creed.apps.wayne.edu/docs/). It is built from `docs/` by Squire's shared docs builder, and `composer ci` fails when the committed pages go stale. Creed Bratton keeps his records in a filing cabinet nobody can find; ours are in `docs/`, where anyone can.

The docs pages are bound into the same code book as the front page: the running head and main menu, the cream stock and green cloth spine, Source Serif and IBM Plex Mono, stamped callouts and the green colophon. Dark mode is the same book read after hours (warm graphite, cream type, gold foil), never a green wallpaper, and the front page and the handbook pages read it with the docs: the after hours section of `site/assets/creed.css` holds the same values as `docs/theme/creed.css`, so change one, change both. The cover's gold ribbon marks the page you are reading, and each callout's stamp is pressed as it scrolls in, for readers who allow motion. That look lives in two files, `docs/_header.html` and `docs/theme/creed.css`, named by the `theme` key in `docs/docs.json`; edit those, never the kit's `site/assets/docs.css`.

## Where the code lives

The canonical repository is [enterprise-apps/creed](https://git.wayne.edu/enterprise-apps/creed) on git.wayne.edu: clone it over SSH as `git@git.wayne.edu:enterprise-apps/creed.git`, or over HTTPS as `https://git.wayne.edu/enterprise-apps/creed.git`. Open issues and merge requests there; tags are made there, by the maintainer, with an approver. CI runs on git.wayne.edu.

GitHub ([waynestate/creed](https://github.com/waynestate/creed)) is a read-only push mirror of it: nobody pushes to it, and Packagist reads from it.

Creed Bratton would say the code lives wherever he last left it. Ours lives on git.wayne.edu.

No other code in the stack decides a version's state. The rules live in one
place, and every tool reads them from here.

## Install

```
composer require waynestate/creed
```

### Develop on it

The same commands work in PowerShell and sh:

- Windows (PowerShell): `composer install`, then `composer ci` for everything CI runs, or `composer test` for just the tests.
- Linux and macOS (sh): the very same three commands, `composer install`, `composer ci`, `composer test`.

With only Docker (the same line works in PowerShell and sh):

```
docker run --rm -v "${PWD}:/app" -w /app composer:2.11.1@sha256:8de2184c6de224f4689e8f80ed5f5edaf0030b6b8b7839a22a2bcb6722ac87d0 sh -c "composer install --no-interaction && composer ci"
docker run --rm -v "${PWD}:/app" -w /app php:8.6-cli vendor/bin/phpunit
```

The whole band fits in three commands, and nobody needs a solo.

## Usage

```php
use Waynestate\Creed\Policy;
use Waynestate\Creed\State;

$policy = Policy::bundled();

// What state is PHP 8.2 in, on this date?
$state = $policy->stateOf('php', '8.2', new DateTimeImmutable('2026-10-27'));
// State::Security

// What is the oldest PHP an app may declare?
$floor = $policy->oldestSupported('php', new DateTimeImmutable('2026-10-27'));
// '8.2'
```

### Reading the policy from PHP

The reader's public members, one line each:

- `Policy::bundled()`, `Policy::fromFile($path)`, `Policy::fromArray($data)`: load a policy; `origin()` says where it came from.
- `stateOf($component, $version, $on)`: the state, or an exception; `tryStateOf()` is the same answer as `null` when it cannot be answered.
- `oldestSupported($component, $on)`: the lowest version still Active or Security; `supported()` lists all of them, oldest first.
- `latestPatch($component, $version)`: the current patch in that line; `latestPatchChecked()` says when it was last checked.
- `minimumPatch($component, $version)`: the oldest patch the stack accepts in that line, or null when the line sets none.
- `line($component, $version)`: the raw line, with `active_until`, `security_until`, `latest_patch`, `latest_patch_checked` (each a string or null) and `current` (true or null).
- `requires($component, $version)`: the line's `requires` object (`php` range, `mysql` and `mariadb` minimums), or null; `phpRange()` is its PHP range as `['min' => ..., 'max' => ...]`.
- `activeUntil()`, `securityUntil()`: those dates as `DateTimeImmutable`, or null.
- `daysToEol($component, $version, $on)`: whole days until `security_until`, signed; `isPastGrace()` says whether the grace period is over.
- `resolveVersion($component, $version)`: the policy line a full version like `8.3.12` belongs to.
- `isAheadOfPolicy($component, $version)`: whether a version sorts above every line the policy lists.
- `belowOldestLineReason($component, $version)`: the reason a version is `Eol` for sorting below every listed line, or null.
- `hasComponent()`, `components()`, `versions($component)`, `tools()`, `toolMinimum($tool)`, `toolCooldownPeriod($tool)`, `toolCooldownIgnore($tool)`, `rules()`: the shape of the policy itself.
- `abandonedPackages()`, `overrideMaxDays()`, `overrideSelfApproval()`: one rule each, with the stack's default when the policy predates it (`fail`, 90, `warn`).
- `fixWithinDays($severity)`: the days an app has to ship a fix for an advisory of that severity (`critical`, `high`, `medium` or `low`), or null while the policy states none.
- `gateStage($checkId, $on)`: the deploy-gate stage (`report`, `warn` or `block`) of one PROCTOR check on a date.
- `deprecationWindowDays()`: the days a removal must wait after the release that announced the deprecation (28 when the policy sets none; a value that is not a positive integer throws `InvalidArgumentException`).
- `deprecations()`: the announcements recorded in the policy's `deprecations` list, in file order, each entry as written (empty when the policy has none; an entry that lacks a required key, has a bad date, or removes inside the window throws `InvalidArgumentException`).

One last time: the reader answers, it does not guess.

### With Arms Wide Open

The support window stays open until `security_until`. A version is still
`Security` on that day, moves to `Eol` the day after, and stays in `Eol` for
`eol_grace_days` (90) more days before it is `EolGraceExpired`. The boundary
is inclusive, and the reader never guesses.

<div align="center"><img src="docs/readme/form-cr1.svg" width="100%" alt="Form CR-1 from the front page, filled in four times from policy.json and stamped: PHP 8.2 on 2026-10-29 is Security only, 63 days left; PHP 8.2 on 2027-01-01 is EOL, in grace until 2027-03-31; PHP 8.1 on 2026-10-29 is past grace; Laravel 13 on 2026-10-29 is Supported."></div>
<div align="center"><sub>Form CR-1, as the front page fills it in: four real rows of <code>policy/policy.json</code>, the same answers <code>Policy::stateOf</code> gives, stamped.</sub></div>

<details>
<summary><b>Read the rest of the book</b>: the contents, Table 2-1 and the errata slip, as printed on a phone</summary>
<br>
<div align="center"><img src="docs/readme/gallery.jpg" width="100%" alt="Three pages of the front page on a phone: the table of contents, Table 2-1 with each PHP edition's dates and state, and the errata slip of open amendments."></div>
</details>

### Versions CREED hasn't heard of

The reader refuses what it does not know, except the newest thing and the
oldest. A version that sorts above every line the policy lists is `Active`,
and `isAheadOfPolicy()` says so. A version that parses and sorts below every
listed line is `Eol`: it is older than the oldest listed line, and that is
end of life by definition. `belowOldestLineReason()` gives the reason,
`older than the oldest listed line (8.1)`. A version that falls between
listed lines, or that does not parse, is still unknown, and still throws.
Current versions are never refused.

A line marked `"current": true` is `Active` on every date and carries no
`security_until`: the policy says the line is current, and the reader does not
guess when it stops being so.

### Higher

CREED itself requires PHP `^8.3`, like every stack package, and CI tests it on
8.3, 8.4, 8.5 and 8.6. The policy's floor for apps is a different number: `^8.2`
until PHP 8.2 reaches end of life on 2026-12-31, then `^8.3`. Creed has always
been one version ahead of everyone else, at least by his own account.

## Proof

Proof runs against real Wayne State applications are on a private
site, [proof.apps.wayne.edu/creed](https://proof.apps.wayne.edu/creed/), behind a Wayne State employee sign-in.

## The handbook

The rules, chapter by chapter, live in [`handbook/`](handbook/README.md).

## Keeping the patches fresh

`bin/refresh-patches.php` re-reads the upstream feeds, rewrites the
`latest_patch` fields in `policy/policy.json`, and proposes new Vue lines from
endoflife.date. A scheduled CI job runs the refresh and is check-only: when
the policy changed, the tool exits 3 and the job fails on the diff.

The policy robot (`bin/policy-bot.php run`) is the committing path, and it
runs every Monday. It runs the fuller `bin/refresh-policy.php` (below), commits
`policy/policy.json` and `policy/sources.json` on main's commit as "policy:
refresh from upstream sources", and runs `composer ci` in its own job. Green:
it pushes the commit straight to `main` with the CI job token. GitLab starts
no new pipeline for that push (the job already ran the gate), and nobody
merges anything by hand. Red: it opens or updates `auto/policy-refresh` as a
merge request labeled `auto-data` for a person, and the job fails, so the
schedule owner gets mail. Every run, red or green, each held or refused item,
each disagreement between sources the policy cannot settle, and each listed
line within 60 days of its `security_until` gets one GitLab issue labeled
`auto-alert`, noted on later runs and closed when it clears. When
`refreshed_on` is a week old and nothing moved, the robot stamps it anyway
(the heartbeat). It never tags or releases, it pushes only from `main`, and a
missing CI variable stops it before any push. To review a red week's merge
request, read the failed job and the body (one line per change, with its
class), check any date against its source, and never commit to
`auto/policy-refresh`: the next run overwrites it. If the gate went red for
an unrelated reason, fix `main` and start the robot by hand. The [policy
robot guide](https://creed.apps.wayne.edu/docs/guides/policy-bot.html) has
the details.

The `policy-bot` job in `.gitlab-ci.yml` runs the robot on `main` only: on
the schedule that carries `CREED_JOB=policy-bot` and by hand from the web.
Without the token the job prints "CREED_BOT_TOKEN not set; skipping the
policy robot" and stays green. The setup, all on the CREED project on
git.wayne.edu (the canonical repository):

1. A project access token (Settings > Access tokens) for the alert issues
   only: role Maintainer, scope `api`, an expiry of 90 days, then rotate. The
   push uses the job token, so `write_repository` is no longer needed; a
   token that already has it keeps working as it is.
2. A CI/CD variable `CREED_BOT_TOKEN` holding the token: masked and hidden,
   protected, not a file. The schedule runs on `main`, which is a protected
   branch, so the protected variable is available there.
3. A pipeline schedule on `main` (Build > Pipeline schedules): weekly, Monday,
   with the variable `CREED_JOB` = `policy-bot`. Its owner must be allowed to
   push to the protected `main` (Maintainer or above), because the job token
   pushes as the schedule owner.
4. "Allow Git push requests to the repository" turned on (Settings > CI/CD >
   Job token permissions), so the job token may push.

The branch `auto/policy-refresh` must not be protected, or the red-week
fallback cannot push it. These are GitLab project settings, not files in this repo.
The GitHub mirror runs the same check on a cron and on demand.

## Refreshing the policy

`bin/refresh-policy.php` keeps every support date, patch and new line in
`policy/policy.json` tied to a canonical source, so nobody types a date by
hand. PHP dates come from php.net, Node dates from the Node.js release
schedule, and Laravel, MySQL, Vue and Composer from endoflife.date; patches
come from php.net, nodejs.org, Packagist and npm. Each run sorts every change:

| Class | What it is | What happens |
|---|---|---|
| `tighten` | a date moves earlier, or a `current` line gets its first end date | written |
| `neutral` | a new `latest_patch`, or a new line above every listed line | written |
| `loosen-warning` | `active_until` moves later (a warning tier, never a failure) | written |
| `loosen-fail` | `security_until` moves later, or an EOL line would be supported again | held, unless two independent sources agree (php.net and endoflife.date for PHP, schedule.json and endoflife.date for Node) or `policy/sources.json` shows the same value from the same source for 14 days |
| `refused` | removing a line or a date, or any change to `tools` or `rules` | never automatic; reported (a Composer minimum on an EOL line shows up here) |

A source that is down, slow or returns something unreadable changes nothing:
its fields keep their last good value. A line missing from a feed is never
removed. Where a first-party source and endoflife.date disagree, the first
party wins and the disagreement is reported.

```
php bin/refresh-policy.php [--dry-run] [--offline <dir>] [--policy <path>]
    [--sources <path>] [--report <file>] [--today YYYY-MM-DD] [--touch]
```

`--report` writes JSON with `changes`, `held`, `refused`,
`disagreements` and `source_errors`. `--touch` sets `refreshed_on` to today even
when nothing else changed (the weekly heartbeat). `policy/sources.json` records,
per value, which source said it, and the first and last day it was seen.

Exit codes: `0` nothing worth committing (always `0` with `--dry-run`); `1` hard
failure; `3` something was written to `policy/policy.json` or `policy/sources.json`,
including a released `loosen-fail` (the policy robot raises the alert from the
report); `4` something was held or refused (whatever could be written was
written; the held or refused items stay out). The refresher never commits: the
policy robot does.
`bin/refresh-patches.php` still works as before.

## Carrying CREED in another package

PROCTOR, Booster and Rollcall each carry a generated copy of the reader
under their own namespace, so two tools in one app never fight over a class
name (the generator below keeps the copies in step). ADVISOR carries CREED's
policy and handbook as a data bundle instead. The copies began
because CREED was not on Packagist. It is now (`waynestate/creed`, 0.1.15 at this writing), so
each copy can become a real `require`, one consumer at a time; until a
consumer switches, its copy stays. CREED owns the generator and the check:

```
php bin/export.php --namespace=Waynestate\Proctor\Creed --to=vendor/creed-copy
php bin/export.php --check --namespace=Waynestate\Proctor\Creed --to=vendor/creed-copy
```

The copy is the reader with the namespace rewritten and `bundled()` repointed
at its own `policy.json`; `--check` fails when the copy drifts from the source.
Creed Bratton would have a form for this.

## Tests

Maintainers: how to build, test and release this project, and where its data comes from, is in [MAINTAINING.md](MAINTAINING.md).
What CREED does not know yet, and who can answer it, is in [OPEN_QUESTIONS.md](OPEN_QUESTIONS.md).

No PHP on the machine? Fine. Docker runs the suite:

```
docker run --rm -v "${PWD}:/app" -w /app composer:2.11.1@sha256:8de2184c6de224f4689e8f80ed5f5edaf0030b6b8b7839a22a2bcb6722ac87d0 composer install --no-interaction
docker run --rm -v "${PWD}:/app" -w /app php:8.4-cli vendor/bin/phpunit
docker run --rm -v "${PWD}:/app" -w /app php:8.3-cli vendor/bin/phpunit
```

The policy validates against its schema:

```
docker run --rm -v "${PWD}:/app" -w /app composer:2.11.1@sha256:8de2184c6de224f4689e8f80ed5f5edaf0030b6b8b7839a22a2bcb6722ac87d0 composer validate-policy
```

The site carries an accessibility gate: Preflight's own checker (vendored in `tools/a11y/check.mjs` at the same
Preflight tag as CI), axe-core against WCAG 2.2 AA in a real Chromium browser, run in Docker. Every page is checked
in light and dark at 320 and 1280 pixels wide, so a page that passes locally passes CI. `scripts/a11y.sh` on Linux
and macOS, `scripts/a11y.ps1` on Windows.

The databases chapter's MySQL 5.6 claims are checked against a real 5.6.51: `scripts/mysql56-probe.sh` (or `.ps1`)
starts the server in Docker and runs `bin/mysql56-probe.php`, 32 probes written in the SQL Laravel 13 sends. Give it
`8.4` (`-Server 8.4` in PowerShell) and the same probes ask MySQL 8.4.13 instead, which is how the chapter's "Moving to
8.4" section is proven. Creed Bratton tells stories about 1966 that nobody can check; 5.6 gets no such courtesy.

The frameworks are tested here too, not taken at their `require.php`: `scripts/framework-matrix.ps1` (or `.sh`)
creates the official Laravel 13 and 12, CakePHP 5 and 4, and Slim 4 and 3 skeletons on every PHP line from 8.0 to 8.6
that each major's newest release allows, runs their own tests, serves them and counts every deprecation PHP prints.
The results are `data/framework-php-tests.json`, summed up in
[Our framework tests](docs/guides/framework-php-tests.md).

## Strongly recommended: a git.wayne.edu instance runner

git.wayne.edu now has an instance runner, and the stack's CI runs on it.
Every product in the stack still strongly recommends a git.wayne.edu
instance runner, so that capacity stays there.

![Creed Bratton from The Office in a dark suit and blue shirt with a wide, wild-eyed grin](docs/readme/creed-bratton.gif)

Creed Bratton, whose quality assurance work we all admire. His past is a
mystery. Ours is in `policy/policy.json`, where it belongs.

<details>
<summary><b>The brand board</b>: the keystone arch, the lockups, the cloth, the ink and the type</summary>
<br>
<div align="center"><img src="docs/readme/board.jpg" width="100%" alt="CREED's brand board: the stone arch mark with its gold keystone, lockups, the palette and the type."></div>
</details>

## Where it sits in WELD

CREED is one part of WELD, the Wayne State application stack: the one every other part reads its dates from. The full lineup, no reunion tour required:

<!-- stack-parts:start -->

<!-- generated by advisor stack-parts; edit ADVISOR's projects.seed.json -->

| Part | What it is |
|---|---|
| **WayneUI** | interface (project 0) |
| **CREED** | version policy and written standards |
| **PROCTOR** | checks an app |
| **SESAME** | sign-in inside the app |
| **HELMET** | runtime baseline |
| **Sourdough** | starter |
| **Preflight** | CI components |
| **Pinstripe** | coding standard |
| **Booster** | upgrades |
| **Rollcall** | fleet census |
| **Drawbridge** | sign-in gateway |
| **Squire** | deploy kit |
| **Parity** | Citadel on your computer |
| **PEREGRINE** | Markdown to accessible PDF |
| **ADVISOR** | MCP server |
| **WELD** | the Laravel starter app |

<!-- stack-parts:end -->

The table is generated from ADVISOR's parts list: with ADVISOR cloned beside this repo, `composer stack-parts` rewrites it, and the `stack-parts` CI job fails when it drifts.

<div align="center"><b>Authorities having jurisdiction</b><br><sub>WayneUI and the stack. Every one of them reads its dates from here.</sub></div>

<div align="center">
  <a href="https://github.com/waynestate/wayne-ui" title="WayneUI"><img src="docs/readme/cast/wayneui.png" width="40" alt="WayneUI"></a>
  <a href="https://github.com/waynestate/creed" title="CREED"><img src="docs/readme/cast/creed.png" width="40" alt="CREED"></a>
  <a href="https://github.com/waynestate/proctor" title="PROCTOR"><img src="docs/readme/cast/proctor.png" width="40" alt="PROCTOR"></a>
  <a href="https://github.com/waynestate/sesame" title="SESAME"><img src="docs/readme/cast/sesame.png" width="40" alt="SESAME"></a>
  <a href="https://github.com/waynestate/helmet" title="HELMET"><img src="docs/readme/cast/helmet.png" width="40" alt="HELMET"></a>
  <a href="https://github.com/waynestate/sourdough" title="Sourdough"><img src="docs/readme/cast/sourdough.png" width="40" alt="Sourdough"></a>
  <a href="https://github.com/waynestate/squire" title="Squire"><img src="docs/readme/cast/squire.png" width="40" alt="Squire"></a>
  <a href="https://git.wayne.edu/enterprise-apps/parity" title="Parity"><img src="docs/readme/cast/parity.png" width="40" alt="Parity"></a>
  <a href="https://git.wayne.edu/enterprise-apps/peregrine" title="PEREGRINE"><img src="docs/readme/cast/peregrine.png" width="40" alt="PEREGRINE"></a>
  <a href="https://github.com/waynestate/preflight" title="Preflight"><img src="docs/readme/cast/preflight.png" width="40" alt="Preflight"></a>
  <a href="https://github.com/waynestate/pinstripe" title="Pinstripe"><img src="docs/readme/cast/pinstripe.png" width="40" alt="Pinstripe"></a>
  <a href="https://github.com/waynestate/booster" title="Booster"><img src="docs/readme/cast/booster.png" width="40" alt="Booster"></a>
  <a href="https://github.com/waynestate/rollcall" title="Rollcall"><img src="docs/readme/cast/rollcall.png" width="40" alt="Rollcall"></a>
  <a href="https://git.wayne.edu/enterprise-apps/drawbridge" title="Drawbridge"><img src="docs/readme/cast/drawbridge.png" width="40" alt="Drawbridge"></a>
  <a href="https://github.com/waynestate/advisor" title="ADVISOR"><img src="docs/readme/cast/advisor.png" width="40" alt="ADVISOR"></a>
  <a href="https://github.com/waynestate/weld" title="WELD"><img src="docs/readme/cast/weld.png" width="40" alt="WELD"></a>
</div>

<div align="center"><sub>Images are regenerated from the front page and the policy by <a href="scripts/readme-art/README.md"><code>scripts/readme-art</code></a>. Inspected, stamped, and filed one version ahead.</sub></div>

Found a security problem? See [SECURITY.md](SECURITY.md); please do not open a public issue.
