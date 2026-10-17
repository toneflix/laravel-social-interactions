# Changelog

All notable changes to `social-interactions` will be documented in this file

## 2.0.0 - 2026-10-17

### What's Changed

feat: add Laravel 13 support and move to the toneflix vendor

- Renamed the package from `toneflix-code/social-interactions` to `toneflix/social-interactions`
- Renamed the namespace from `ToneflixCode\SocialInteractions` to `Toneflix\SocialInteractions`
- Require PHP `^8.3|^8.4` and Illuminate `^12.0|^13.0`
- Upgraded dev tooling to Testbench `^10.11|^11.1` and Pest `^4`
- Updated the README and CI matrix for Laravel 12 and 13

#### Upgrading

```bash
composer remove toneflix-code/social-interactions
composer require toneflix/social-interactions:^2.0

```
Then replace `ToneflixCode\SocialInteractions` with `Toneflix\SocialInteractions` in your imports and published config. This release requires Laravel 12 or 13 and PHP 8.3 or later.

**Full Changelog**: https://github.com/toneflix/laravel-social-interactions/compare/1.1.1...2.0.0

## 1.1.1 - 2025-08-13

**Full Changelog**: https://github.com/toneflix/laravel-social-interactions/compare/1.1.0...1.1.1

## 1.1.0 - 2025-08-12

### What's Changed

* refactor: refactor the library for best performance. by @3m1n3nc3 in https://github.com/toneflix/laravel-social-interactions/pull/19

**Full Changelog**: https://github.com/toneflix/laravel-social-interactions/compare/1.0.7...1.1.0

## 1.0.7 - 2025-04-24

- Adds support for Laravel 12
- Drops support for Laravel 10

## 1.0.6 - 2024-08-23

- Increment migration file name by the second during publishing.

**Full Changelog**: https://github.com/toneflix/laravel-social-interactions/compare/1.0.5...1.0.6

## 1.0.5 - 2024-08-23

- Rename migrations to allow for proper order when published.
- **Full Changelog**: https://github.com/toneflix/laravel-social-interactions/compare/1.0.4...1.0.5

## 1.0.4 - 2024-07-11

Add list name attribute to interation data array.

**Full Changelog**: https://github.com/toneflix/laravel-social-interactions/compare/1.0.3...1.0.4

## 1.0.3 - 2024-07-11

1. Associates saved items to other interactions
2. Fix minor bugs
3. Move socialInteractionData implementation to the interaction model's interactionData attribute
4. socialInteractionData is now a mirror of the interaction model's interactionData attribute

### What's Changed

* Bump codecov/codecov-action from 4.0.1 to 4.5.0 by @dependabot in https://github.com/toneflix/laravel-social-interactions/pull/1
* Bump dependabot/fetch-metadata from 2.1.0 to 2.2.0 by @dependabot in https://github.com/toneflix/laravel-social-interactions/pull/2

### New Contributors

* @dependabot made their first contribution in https://github.com/toneflix/laravel-social-interactions/pull/1

**Full Changelog**: https://github.com/toneflix/laravel-social-interactions/compare/1.0.2...1.0.3

## 1.0.2 - 2024-07-07

**Full Changelog**: https://github.com/toneflix/laravel-social-interactions/compare/1.0.1...1.0.2

## 1.0.1 - 2024-07-05

Fixes issues with migration

## 1.0.0 - 201X-XX-XX

- initial release
