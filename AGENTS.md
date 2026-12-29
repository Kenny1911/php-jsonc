# AGENTS.md

## Project

`kenny1911/jsonc` is a small PHP library that adds JSONC support (comments and trailing commas) on top of PHP's native JSON functions.

Public API:

- `Kenny1911\Jsonc\jsonc_decode(string $json, ?bool $associative = null, int $depth = 512, int $flags = 0): mixed`
- `Kenny1911\Jsonc\jsonc_validate(string $json, int $depth = 512, int $flags = 0): bool`

Both functions are declared in `src/functions.php` and are autoloaded via Composer `files`.

## Architecture

- `src/functions.php` — public functions; delegates to native `json_decode()` / `json_validate()` after cleaning.
- `src/JsoncCleaner.php` — internal regex-based cleaner that strips comments and trailing commas.
- Keep the API backward-compatible with PHP's native `json_decode()` / `json_validate()`: same parameters, flags, depth behavior, return values, and exceptions.
- `JsoncCleaner` is marked `@internal`; do not rely on it as public API.

## Requirements and Tooling

- PHP 8.2+ (`symfony/polyfill-php83` provides `json_validate()` on PHP 8.2).
- `declare(strict_types=1);` in all PHP files.
- Code style: PHP CS Fixer via `composer cs-check` / `composer cs-fix`.
- Static analysis: PHPStan level max via `composer phpstan`.
- Tests use [Testo](https://github.com/php-testo/testo), not PHPUnit.

## Commands

```bash
composer test
composer cs-check
composer cs-fix
composer phpstan
composer checks
```

Run the relevant checks before finishing work.

## Tests

- Tests live in `tests/`.
- Shared JSONC fixtures and data providers live in `tests/JsoncTestCases.php`.
- Prefer adding new scenarios to the shared provider so `JsoncCleanerTest`, `JsoncDecodeTest`, and `JsoncValidateTest` stay consistent.
- Use heredoc/nowdoc for multi-line JSONC fixtures to keep tests readable.
- Testo syntax: `#[Test]`, `#[DataProvider]`, `Assert::*`, `Expect::exception()`, and `#[Covers]`. Do not use PHPUnit attributes or `setUp()`/`tearDown()`.
- Do not edit implementation files when the task is explicitly test-only.

## Documentation

- Keep `README.md` (English) and `README-RU.md` (Russian) in sync.
- Preserve the language switcher links at the top of both README files.
- Mention that this is a simple implementation built on PHP's native JSON functions and is backward-compatible with them.

## Scope

- Do not modify `vendor/`, `tools/`, or `var/`.
- Do not commit generated caches or tool artifacts.
