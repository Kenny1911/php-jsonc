# JSONC для PHP

[English](README.md) | **Русский**

Небольшая PHP-библиотека для работы с JSONC (JSON с комментариями и завершающими запятыми).

> **Примечание:** Это простая реализация JSONC-функций, использующая оригинальные JSON-функции PHP (`json_decode()` и `json_validate()`). Она обратно совместима с оригинальными функциями: списки параметров, флаги, обработка глубины, возвращаемые значения и исключения соответствуют нативному поведению, при этом входные данные могут содержать комментарии JSONC и завершающие запятые.

## Установка

```bash
composer require kenny1911/jsonc
```

Требуется PHP 8.2+. Для PHP 8.2 функция `json_validate()` предоставляется пакетом `symfony/polyfill-php83`.

## Использование

### Декодирование JSONC

```php
<?php

use function Kenny1911\Jsonc\jsonc_decode;

$jsonc = <<<'JSONC'
{
  // Настройки сервера
  "host": "localhost",
  "port": 8080, /* HTTP-порт */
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

`jsonc_decode()` принимает те же параметры, что и `json_decode()`:

```php
jsonc_decode(
    string $json,
    ?bool $associative = null,
    int $depth = 512,
    int $flags = 0,
): mixed
```

Поддерживаются все нативные флаги, включая `JSON_THROW_ON_ERROR`, `JSON_OBJECT_AS_ARRAY`, `JSON_BIGINT_AS_STRING` и другие.

```php
try {
    $data = jsonc_decode($jsonc, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $e) {
    // Обработка невалидного JSONC/JSON
}
```

### Валидация JSONC

```php
<?php

use function Kenny1911\Jsonc\jsonc_validate;

jsonc_validate(<<<'JSONC'
{"a": 1, // комментарий
}
JSONC); // true

jsonc_validate('{"a": }'); // false
```

`jsonc_validate()` принимает те же параметры, что и `json_validate()`:

```php
jsonc_validate(string $json, int $depth = 512, int $flags = 0): bool
```

## Как это работает

1. `JsoncCleaner` удаляет однострочные комментарии `//` и блочные комментарии `/* ... */`.
2. Удаляет завершающие запятые перед `}` и `]`.
3. Очищенная строка передаётся в нативные функции PHP `json_decode()` или `json_validate()`.

Благодаря делегированию парсинга нативным JSON-функциям PHP сохраняются их поведение, флаги, ограничения глубины и обработка ошибок.

## Разработка

```bash
composer test       # Запустить тесты
composer cs-check   # Проверить стиль кода
composer cs-fix     # Исправить стиль кода
composer psalm      # Запустить Psalm
composer checks     # Запустить все проверки
```

Тесты написаны с использованием [Testo](https://github.com/php-testo/testo).

## Лицензия

MIT
