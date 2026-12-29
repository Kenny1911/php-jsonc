# JSONC for PHP

**English** | [Русский](README-RU.md)

A small PHP library for working with JSONC (JSON with comments and trailing commas).

> **Note:** This is a simple implementation of JSONC functions built on top of PHP's native JSON functions (`json_decode()` and `json_validate()`). It is backward-compatible with the original PHP functions: parameter lists, flags, depth handling, return values and exceptions follow native behavior, while the input may also contain JSONC comments and trailing commas.

## Installation

```bash
composer require kenny1911/jsonc
```

Requires PHP 8.2+. On PHP 8.2, `symfony/polyfill-php83` provides `json_validate()`.

## Usage

### Decode JSONC

```php
<?php

use function Kenny1911\Jsonc\jsonc_decode;

$jsonc = <<<'JSONC'
{
  // Server settings
  "host": "localhost",
  "port": 8080, /* HTTP port */
  "features": ["http", "https",],
}
JSONC;

$data = jsonc_decode($jsonc, true);

// [
//     'host' => 'localhost',
//     'port' => 8080,
//     'features' => ['http', 'https'],
// ]
```

`jsonc_decode()` accepts the same parameters as `json_decode()`:

```php
jsonc_decode(
    string $json,
    ?bool $associative = null,
    int $depth = 512,
    int $flags = 0,
): mixed
```

It supports all native flags, including `JSON_THROW_ON_ERROR`, `JSON_OBJECT_AS_ARRAY`, `JSON_BIGINT_AS_STRING`, etc.

```php
try {
    $data = jsonc_decode($jsonc, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $e) {
    // Handle invalid JSONC/JSON
}
```

### Validate JSONC

```php
<?php

use function Kenny1911\Jsonc\jsonc_validate;

jsonc_validate(<<<'JSONC'
{"a": 1, // comment
}
JSONC); // true

jsonc_validate('{"a": }'); // false
```

`jsonc_validate()` accepts the same parameters as `json_validate()`:

```php
jsonc_validate(string $json, int $depth = 512, int $flags = 0): bool
```

## How it works

1. JsoncCleaner removes `//` single-line comments and `/* ... */` block comments.
2. It removes trailing commas before `}` and `]`.
3. The cleaned string is passed to PHP's native `json_decode()` or `json_validate()`.

Because the library delegates parsing to the native PHP JSON functions, it preserves their behavior, flags, depth limits and error handling.

## Development

```bash
composer test       # Run tests
composer cs-check   # Check code style
composer cs-fix     # Fix code style
composer psalm      # Run Psalm
composer checks     # Run all checks
```

Tests are written with [Testo](https://github.com/php-testo/testo).

## License

MIT
