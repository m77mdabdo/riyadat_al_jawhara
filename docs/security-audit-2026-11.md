# Security & quality audit — November 2026

Scope: PHP and npm dependencies, application code, configuration and the full test suite.

## Result

| Check | Before | After |
|---|---|---|
| Known-vulnerable PHP packages | 5 packages, 7 production advisories | 0 |
| npm advisories | 6 (2 critical, 2 high, 2 moderate) | 0 |
| Test suite (after the update) | — | 496 / 496 pass |

## Fixed

### PHP dependency updates

Each package moved to the newest release of its current line, which is what `composer update <package>` does for a
patch release. Packages with no advisory moved only because an updated package requires the newer version.

| Package | From | To | Why |
|---|---|---|---|
| symfony/mailer | 7.4.22 | 7.4.24 | 2 advisories (CVE-2026-133755, CVE-2026-133751) |
| symfony/routing | 7.4.23 | 7.4.24 | 2 advisories (CVE-2026-133746, CVE-2026-133754) |
| league/csv | 9.28.0 | 9.28.1 | 1 advisory — CharsetConverter - Denial of Service through unbounded buffering of… |
| symfony/html-sanitizer | 7.4.23 | 7.4.25 | 1 advisory (CVE-2026-133756) |
| symfony/http-kernel | 7.4.23 | 7.4.25 | 1 advisory (CVE-2026-133743) |
| symfony/http-foundation | 7.4.23 | 7.4.25 | none — required by another updated package |

### npm

`npm audit fix` (no breaking upgrades). These are build tools (Vite and its dependencies); none of them ship to the browser. `npm run build` passes.

`postcss-selector-parser` (moderate, build-time only) was pinned to 6.0.10 by `@tailwindcss/typography`, so `npm audit fix` could not reach it without a breaking upgrade. An `overrides` entry in `package.json` lifts it to 6.1.x, a compatible minor release. `npm run build` passes.

## Reviewed, no change needed

- Page blocks rendered with `{!! !!}` are cleaned with `sanitizeHtml()` in `App\Support\PageBlocks` before they reach the view.
- The contact form's consent label is escaped in full, then only the app's own privacy-policy link is put back.
- Public routes (catalogue, comments, search, contact) each have their own rate limiter.
- Session cookies are HTTPS-only in production by default.
- No secrets or `.env` files tracked in git.

## After merging

On the server: `composer install --no-dev --optimize-autoloader`, then `php artisan optimize`.
