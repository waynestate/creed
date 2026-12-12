# MAINTAINING: keeping CREED on key

How to build, test, release and keep CREED current. CREED is the policy file and handbook every other part of the
Wayne State app stack reads, so a mistake here travels far. Like any good frontman, it sets the key and the band
follows.

## What CREED is and what it depends on

- `waynestate/creed` on Packagist: `policy/policy.json` (supported PHP, Laravel, Node and Vue versions, their support
  dates and newest patches), a framework-free PHP reader, and the handbook in `handbook/`.
- No runtime dependencies beyond PHP. Dev: PHPUnit, Pint and PHPStan (presets from Pinstripe), opis/json-schema.
- **Who reads it:** PROCTOR, Rollcall and Booster carry a generated copy of the reader and policy (made by
  `bin/export.php`); ADVISOR bundles the policy and handbook in its `data/`; HELMET can read a `policy.json` at runtime;
  apps and the stack's front-page deploys install `waynestate/creed` from Packagist.

## Where it lives

Development happens on git.wayne.edu, the canonical repository ([enterprise-apps/creed](https://git.wayne.edu/enterprise-apps/creed)).
GitHub ([waynestate/creed](https://github.com/waynestate/creed)) is a read-only push mirror: `main` and tags are copied
automatically, and Packagist picks releases up from it. Changes, issues and merge requests go to git.wayne.edu; tags
are made there, by the maintainer, with an approver. Nobody pushes to the mirror.

## Build and test

You need PHP 8.3 or newer and Composer, or only Docker. Everything has a native path on Windows (PowerShell), Linux
and macOS.

| Task | Command |
|---|---|
| Install | `composer install` |
| All checks (what CI runs) | `composer ci` |
| Only the tests | `composer test` |
| Validate `policy.json` against its schema | `composer validate-policy` |
| Lint the handbook | `composer lint-handbook` |
| Fix code style | `composer fix` |

With only Docker (the same line works in PowerShell and sh):

```
docker run --rm -v "${PWD}:/app" -w /app composer:2.11.1@sha256:8de2184c6de224f4689e8f80ed5f5edaf0030b6b8b7839a22a2bcb6722ac87d0 sh -c "composer install --no-interaction && composer ci"
docker run --rm -v "${PWD}:/app" -w /app php:8.6-cli vendor/bin/phpunit
```

`composer ci` runs `composer validate --strict`, the tests, the policy validator, Pint, the handbook lint, the
handbook site, agent-ready and front page Table 2-1 freshness checks, PHPStan, `composer audit` and the docs
site freshness check. On Windows, if tests fail oddly after a Docker install, delete `vendor/` and install again.

## CI

- **GitLab:** Preflight components (`php-test` on PHP 8.3, 8.4, 8.5 and 8.6, `composer-audit`, `secret-detection`, `proctor` for the
  `deploy/` layer, which blocks on a failing check, `a11y`, which runs axe-core on every page in `site/`, and `mysql56-migrate` as the `mysql56-probe` job, which asks a real
  MySQL 5.6.51 about the databases chapter on main and tag pipelines, and again as the `mysql84-probe` job, which asks MySQL 8.4.13), plus `composer-ci` and `wayneui-copies` jobs. On scheduled pipelines, `refresh-patches`
  (check-only) runs on a schedule without `CREED_JOB`, and `policy-bot` on the Monday schedule that carries
  `CREED_JOB=policy-bot` (and by hand from the web).
- Green means the tests passed on all four PHP versions, and `composer ci` passed (once, on the pinned Composer image).

## Keeping the policy current

This is CREED's real maintenance job.

- **Patch levels are watched automatically.** `bin/refresh-patches.php` reads php.net (PHP), Packagist (Laravel),
  nodejs.org (Node) and endoflife.date (a PHP cross-check and Vue lines). It updates `latest_patch` and
  `latest_patch_checked`, and proposes new Vue lines. In CI the scheduled job is check-only: the refresh tool
  exits 3 when the policy changed and the job fails on the diff. The policy robot (`bin/policy-bot.php run`)
  runs the fuller `bin/refresh-policy.php` every Monday, commits `policy/policy.json`, `policy/sources.json`
  and `site/index.html` on main's commit and runs `composer ci` in its own job. It also rewrites the front
  page's Table 2-1 (`site/index.html`) from the policy before it stages anything, and `composer ci` fails
  when that page is stale (`site:versions-check`). Green: it pushes straight to `main` with the CI job
  token; GitLab starts no new pipeline for that push and nobody merges by hand. Red: it opens or updates
  `auto/policy-refresh` as a merge request labeled `auto-data` for a person, and the job fails, so the schedule
  owner gets mail. Held and refused items get an `auto-alert` issue every run, red or green. Missing CI
  variables stop the run before any push. The `policy-bot` job in `.gitlab-ci.yml` runs it on `main` only, on
  the schedule carrying `CREED_JOB=policy-bot` and by hand; without the masked `CREED_BOT_TOKEN` variable it
  prints "CREED_BOT_TOKEN not set; skipping the policy robot" and stays green. That token is only for the alert
  issues (scope `api`; `write_repository` is no longer needed). It never tags or releases. Review steps:
  `docs/guides/policy-bot.md`. The project setting "Allow Git push requests to the repository" (CI/CD > Job
  token permissions) must be on, the schedule owner must be allowed to push to the protected `main` (Maintainer
  or above), and `auto/policy-refresh` must stay unprotected for the fallback. The owner's setup (access token,
  `CREED_BOT_TOKEN` variable, schedule, job token setting) is the numbered list in "Keeping the patches fresh"
  in the README; the schedules live in the project's CI/CD settings on git.wayne.edu, not in this repo.
- **Support dates move only through review.** The robot writes a date that moves earlier or a later
  `active_until`, and holds a later `security_until` until two sources or 14 days agree; a person who edits a
  date by hand puts the upstream source in the commit message. End days are inclusive.
- **A red scheduled run is a to-do, not an outage:** run `php bin/refresh-patches.php`, read the diff, `composer ci`,
  add a CHANGELOG line, commit.
- **After any policy change,** the copies downstream are stale until refreshed. In each consumer (PROCTOR, Rollcall,
  Booster), run `php <creed>/bin/export.php --namespace='Waynestate\<Project>\Creed' --to=src/Creed`, then
  `composer creed-copy:check` with `CREED_PATH` pointing at this checkout. ADVISOR regenerates with
  `content:generate`. See "Carrying CREED in another package" in the README.
- **A support date that moves also moves on the front page.** The "Inspect a version" form runs the reader's rules
  in the browser on a copy of the dates in `site/assets/creed.js`. `FrontPageInspectorTest` fails `composer ci` until
  the copy matches `policy.json` and prints the lines to paste, so a robot refresh that moves a date opens a merge
  request for a person instead of pushing. Patch levels are not in the copy, so the weekly patch refresh never trips it.
- The schema is `version: 1`. Optional new fields keep it at 1; a breaking schema change needs a new version and a
  release of every reader.

The older-reader contract is pinned by `tests/OlderReaderContractTest.php`; change the fixture only with a
`schema_version` bump.

## Releasing

1. Move the lines under `## Unreleased` in `CHANGELOG.md` to a new `## X.Y.Z (YYYY-MM-DD)` heading, leaving an empty
   `## Unreleased`.
2. `composer ci` green locally, then on the git.wayne.edu pipeline for that commit.
3. Run a secrets scan of the history and check that nothing internal (server names, people, IDs) is in the tree.
4. Tag `X.Y.Z` (no `v`) on git.wayne.edu. The mirror carries the tag to GitHub, and Packagist picks it up from there.
5. A release needs a maintainer's approval. Never move or delete a published tag.
6. Then bump `waynestate/creed` where the stack pins it, and refresh the generated copies.

## The front page and its deploy

`site/` is the static front page. It is served on Citadel at `https://creed.apps.wayne.edu/` (pre-production first, at
`https://creed.appstest.wayne.edu/`) by the raw-PHP layer in `deploy/`: HELMET's headers in front, PROCTOR and this
policy in the release. `deploy/` is its own Composer project, separate from the library. Most of it is generated by
Squire (`deploy/.squire.json` records what), so regenerate it rather than hand-editing it. Only `deploy/public/index.php`,
`deploy/public/.htaccess` and `deploy/composer.json` are written by hand. Run it locally with [Parity](https://git.wayne.edu/enterprise-apps/parity): `deploy/parity.json` is committed, so there is no `parity init` step; inside `deploy/` run `parity up` (and `parity image get` first when Citadel's image is not on this computer yet).

When a stamp in `BEST_PRACTICES.md` changes, or a practice or chapter is added, run `composer site:tally` in the
same commit. It writes the front page's counts from `BEST_PRACTICES.md`: the tally on the title page, the meta
description, the contents heading, each chapter's stamp bar and clause range (a new chapter gets a contents row linked
to its heading), and the errata's backlog count; `site:tally-check` in `composer ci` fails while one is stale. The
stamp on a clause the page reprints is still yours to change, because it means rereading the clause, and
`FrontPageTallyTest` fails `composer ci` until it agrees. Then run `composer site:agent-ready` so `site/index.md` and
`llms-full.txt` follow.

## Open questions

`OPEN_QUESTIONS.md` lists what CREED does not know yet, and the front page prints the same list as its errata slip.
`OpenQuestionsTest` keeps the two level: every open errata row on the front page is named in the file, and every row
the file names is open on the page. Closing a question deletes its entry, moves the row to Settled with the date, and
adds a CHANGELOG line, in one merge request.

## Things that trip people up

- `composer.json` pins Pinstripe for dev; PROCTOR warns on any `dev-main` pin.
- A scheduled `refresh-patches` failure is expected whenever upstream ships a patch.
- No em or en dashes anywhere in the docs; the handbook lint and the house style both care. Creed Bratton would not
  care, but he is not reviewing the merge request.

## Who maintains it

The stack maintainer (a role, not a named person), Wayne State University Enterprise Applications. To reach them,
open an issue on git.wayne.edu. Internal runbook (accounts, tokens, mirrors, deploy access): ask Enterprise
Applications.

## The parts table in the README

The parts table in `README.md` (between the `stack-parts` markers) is generated from ADVISOR's parts list
(`generator/projects.seed.json` in ADVISOR). Never edit it by hand: change the seed in ADVISOR, then, with ADVISOR
cloned beside this repo as `../advisor`, run `composer stack-parts` and commit the README. `composer stack-parts:check` is the
same check the `stack-parts` CI job runs against the ADVISOR release it pins (1.0.3 in `.gitlab-ci.yml`); move that pin
when ADVISOR releases, and regenerate the table in the same commit.
