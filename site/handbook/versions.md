---
title: "CREED Handbook: 1 Versions"
description: "Chapter 1 of the CREED handbook, the written rules for the Wayne State app stack: Versions."
url: https://creed.apps.wayne.edu/handbook/versions.html
llms: https://creed.apps.wayne.edu/llms.txt
generator: Squire agent-ready
---

Chapter 1

# Versions

4 sections · 4 provisions · **MUST NOT** 2 · **MUST** 5

Decided

Key words The key words **MUST**, **MUST NOT**, **SHOULD**, **SHOULD NOT** and **MAY** in this chapter are to be interpreted as described in [RFC 2119](https://www.rfc-editor.org/rfc/rfc2119).

The stack's version policy states:

Table 1-1

| State | Runtime (Baseline) | Check / CI | Platform |
| --- | --- | --- | --- |
| active | silent | pass |  |
| security-only | ribbon warning in non-production; log line in production | warning |  |
| EOL | ribbon error in non-production; daily log line | fail | Citadel retires the image on its own schedule; elsewhere the owner retires it, and the gate fails either way |
| EOL + 90 days | as above | fail; no override |  |

- The dates live in [`policy/policy.json`](https://github.com/waynestate/creed/blob/main/policy/policy.json). Every tool **MUST** derive a version's state from the date, through the CREED reader; no other code decides state (the stack's version policy). No check exists yet.
- The PHP floor is `^8.2`, the oldest non-EOL version today (the stack's version policy). It moves to `^8.3` on 2027-01-01. [PROCTOR](https://proctor.apps.wayne.edu/) check: `php-floor`.
- Stack packages **MUST** raise their own `php` floor in a new major when a PHP version reaches EOL, so security fixes require the upgrade (the stack's version policy). No check exists yet.
- `policy.json` is a contract, versioned like [WayneUI](https://wayneui.apps.wayne.edu/)'s `/v2/`. Older Check versions **MUST** still read newer policy files (the stack's version policy). Held by: CREED's own CI, where `tests/OlderReaderContractTest.php` reads a future-shaped policy file with today's reader.

## [§1.1](https://creed.apps.wayne.edu/handbook/versions.html#latest-patches) Latest patches

Each version can also carry a [`latest_patch`](https://github.com/waynestate/creed/blob/main/policy/policy.json): the newest patch release for that version as of a [`latest_patch_checked`](https://github.com/waynestate/creed/blob/main/policy/policy.json) date. It is informational: a version's state (active, security-only, EOL) is still derived from the dates alone (the stack's version policy); `latest_patch` only tells you how far behind the newest patch you are. `bin/refresh-patches.php` keeps it current by reading the four upstream feeds (php.net's active releases, Packagist's `laravel/framework`, nodejs.org's dist index, and endoflife.date's PHP data) and writing `latest_patch` and `latest_patch_checked` for every version the feeds cover; a version the feeds do not cover (an EOL branch, for instance) is left as-is with a warning, and a php.net / endoflife.date disagreement is reported but never fails the run. Run it with `--dry-run` to preview, or `--offline <dir>` to test against saved feeds.

For the picture between refreshes, CREED's site has a [live view](https://creed.apps.wayne.edu/php/): every PHP branch with its latest patch, the support timeline, the next release php.net has announced or php-src has tagged (or "no timeline released yet" for the lines still to come), every release's own timeline, and which PHP lines Laravel, CakePHP and Slim allow, which Laravel announces and which passed CREED's own test of each skeleton. It reads php.net, php-src, the php.net wiki, endoflife.date, Packagist and Laravel's support table itself, at most 30 minutes behind. It is a view, not a gate: the gates read `policy.json`.

## [§1.2](https://creed.apps.wayne.edu/handbook/versions.html#base-images) Base images

A base image **MUST** be rebuilt when the policy's `latest_patch` for its branch changes. The policy robot lands that change itself: it pushes the refresh to `main` when its `composer ci` gate is green, and opens a merge request for a person only when the gate is red. So an image never sits behind the patch level the policy records (the stack's version policy). Every such change to `latest_patch` is a rebuild. An image **MUST NOT** be pinned to a branch the policy marks EOL (the stack's version policy). PROCTOR check: `unpatched`, which warns when the PHP an app runs on (`--php-runtime`) is behind `latest_patch`; nothing reads the PHP image tag itself yet.

`images.docker` names the official image for a plain Docker target. Citadel names its own images, so `images.citadel` stays unset until Citadel publishes names. `openshift` and `coolify` are not filled yet.

## [§1.3](https://creed.apps.wayne.edu/handbook/versions.html#node) Node

The policy lists even Node majors only, because even majors are the LTS lines; odd majors **MUST NOT** be a target and are not listed (the stack's version policy). Held by: CREED's own CI. The refresher adds even majors only, and `tests/PolicySchemaTest.php` fails if an odd major is ever written into `policy.json` by hand.

An app **MUST** build on a Node line that has not reached end of life. PROCTOR check: `node-eol`. It reads `.nvmrc`, `.node-version`, `volta.node` and the `node` image in CI and Dockerfiles: an active line passes, a security-only line warns and an EOL line fails. `engines.node` and an odd major warn.

## [§1.4](https://creed.apps.wayne.edu/handbook/versions.html#tool-minimums) Tool minimums

The `tools` block sets a minimum version for a developer tool. Each key is a tool name, each value a `minimum` version. Today it holds Composer at 2.11.0.

Composer 2.11.0 is the start of the oldest line upstream still supports: 2.8 reached end of life on 2025-11-13 and 2.10 on 2026-10-29 ([https://endoflife.date/composer](https://endoflife.date/composer)). The minimum follows that window, and the policy robot refuses a refresh while the minimum sits on a line past its end of life.

PROCTOR will check a developer's Composer against this minimum and fail fast below it. PROCTOR check: `composer-version`. The minimum is a floor, not a ceiling: we do not go lower, no matter how the crowd sings for more.

In [`policy.json`](https://github.com/waynestate/creed/blob/main/policy/policy.json)

- **`components.*.versions.*.latest_patch`**: set per version
- **`components.*.versions.*.latest_patch_checked`**: set per version

Set from [`handbook/versions.md` on GitHub](https://github.com/waynestate/creed/blob/main/handbook/versions.md), impression `0fa07a1`. Found a mistake? Fix the Markdown; this page is rebuilt from it.
