# Changelog

All notable changes to `personal-data-export` will be documented in this file

## 4.3.4 - 2026-12-15

### Fixed

- Accept a single file path in `Zip::add()`, as its existing signature declares.
- Ignore missing files when counting ZIP entries so `size()` returns zero when no files were added.

Thanks to @mokshupadhyay for the fix and regression tests in #88.

**Full Changelog**: https://github.com/spatie/laravel-personal-data-export/compare/4.3.3...4.3.4

## 4.3.3 - 2026-11-06

### Fixed

- Use explicit nullable parameter types in personal data file selection to avoid PHP 8.4+ declaration deprecations.
- Avoid null-to-string deprecations when copying local or storage-disk files without a directory. Defaults, explicit nulls, named arguments and fluent behavior remain unchanged.
- Add regression coverage for omitted, null, empty and custom directories on both copy paths.

### Maintenance

- Update the CI matrix for current Laravel versions and PHP 8.6 development builds (#87), without changing production dependency constraints.
- Update the README sponsor image URL.

Thanks to @jbraud for the nullable type fix in #86.

**Full Changelog**: https://github.com/spatie/laravel-personal-data-export/compare/4.3.2...4.3.3

## 4.3.2 - 2026-02-21

Support Laravel 13

## 4.3.1 - 2025-02-19

### What's Changed

* Laravel 12.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-personal-data-export/pull/82

**Full Changelog**: https://github.com/spatie/laravel-personal-data-export/compare/4.3.0...4.3.1

## 4.3.0 - 2024-02-28

### What's Changed

* Laravel 11.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-personal-data-export/pull/81

**Full Changelog**: https://github.com/spatie/laravel-personal-data-export/compare/4.2.2...4.3.0

## 4.2.2 - 2023-09-13

### What's Changed

- Make method arguments consistent with interface by @BostjanOb in https://github.com/spatie/laravel-personal-data-export/pull/76
- fix invalid variable name in README.md by @MrKrisKrisu in https://github.com/spatie/laravel-personal-data-export/pull/79
- Make zipFilename and user properties public by @ericlun21 in https://github.com/spatie/laravel-personal-data-export/pull/80

### New Contributors

- @BostjanOb made their first contribution in https://github.com/spatie/laravel-personal-data-export/pull/76
- @MrKrisKrisu made their first contribution in https://github.com/spatie/laravel-personal-data-export/pull/79
- @ericlun21 made their first contribution in https://github.com/spatie/laravel-personal-data-export/pull/80

**Full Changelog**: https://github.com/spatie/laravel-personal-data-export/compare/4.2.1...4.2.2

## 4.2.1 - 2023-01-25

### What's Changed

- Add PHP 8.2 Support by @patinthehat in https://github.com/spatie/laravel-personal-data-export/pull/74
- Laravel 10.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-personal-data-export/pull/75

### New Contributors

- @patinthehat made their first contribution in https://github.com/spatie/laravel-personal-data-export/pull/74

**Full Changelog**: https://github.com/spatie/laravel-personal-data-export/compare/4.2.0...4.2.1

## 4.2.0 - 2022-07-06

### What's Changed

- Add option to ignore storage folder structrue in added files by @pelmered in https://github.com/spatie/laravel-personal-data-export/pull/73

### New Contributors

- @pelmered made their first contribution in https://github.com/spatie/laravel-personal-data-export/pull/73

**Full Changelog**: https://github.com/spatie/laravel-personal-data-export/compare/4.1.0...4.2.0

## 4.1.0 - 2022-06-04

### What's Changed

- Allow to store files in sub-folder by @jeremyallebe in https://github.com/spatie/laravel-personal-data-export/pull/72

### New Contributors

- @jeremyallebe made their first contribution in https://github.com/spatie/laravel-personal-data-export/pull/72

**Full Changelog**: https://github.com/spatie/laravel-personal-data-export/compare/4.0.0...4.1.0

## 4.0.0 - 2022-02-13

- support Laravel 9
- drop support for older Laravel versions.

**Full Changelog**: https://github.com/spatie/laravel-personal-data-export/compare/3.0.0...4.0.0

## 3.0.0 - 2021-08-01

- improve translations
- refactor internals

## 2.0.2 - 2021-05-05

- deps: update spatie/temporary-directory (#57)

## 2.0.1 - 2021-03-11

- remove the deleted views from the service provider (#56)

## 2.0.0 - 2020-12-14

- replace mailable with notification
- drop support for PHP 7
- drop support for anything below Laravel 8

## 1.3.2 - 2020-09-09

- Add support for Laravel 8

## 1.3.1 - 2020-08-08

- use default traits in job and allow to configure the job connection and queue (#42)

## 1.3.0 - 2020-03-03

- support Laravel 7

## 1.2.0 - 2019-09-05

- support Laravel 6

## 1.1.1 - 2019-07-01

- format exported JSON

## 1.1.0 - 2019-06-15

- made API fluent
- readme corrections

## 1.0.4 - 2019-06-03

- add uuid compatibility

## 1.0.3 - 2019-05-28

- fix issue where using files using with disk parameter was not included in final zip

## 1.0.2 - 2019-05-08

- fix #11

## 1.0.1 - 2019-03-18

- make properties of events public

## 1.0.0 - 2019-03-11

- initial release
