<?php

declare(strict_types=1);

namespace Kenny1911\Jsonc\Tests;

use Kenny1911\Jsonc\JsoncCleaner;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Data\DataProvider;
use Testo\Test;

#[Test]
#[Covers(JsoncCleaner::class)]
final class JsoncCleanerTest
{
    #[DataProvider('dataClean')]
    public function clean(string $jsonc, string $expected): void
    {
        Assert::same(JsoncCleaner::clean($jsonc), $expected);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function dataClean(): iterable
    {
        yield 'empty string' => ['', ''];
        yield 'plain object unchanged' => ['{"a":1,"b":"text"}', '{"a":1,"b":"text"}'];
        yield 'plain array unchanged' => ['[1, 2, 3]', '[1, 2, 3]'];
        yield 'plain string' => ['"foo"', '"foo"'];
        yield 'plain int' => ['123', '123'];
        yield 'plain float' => ['12.34', '12.34'];
        yield 'plain bool' => ['true', 'true'];
        yield 'plain null' => ['null', 'null'];
        yield 'whitespace preserved' => ["{\n    \"a\": 1\n}", "{\n    \"a\": 1\n}"];

        yield 'single-line comment on its own line' => [
            "{\n  // comment\n  \"a\": 1\n}",
            "{\n  \"a\": 1\n}",
        ];
        yield 'single-line comment after value' => [
            "{\"a\": 1 // comment\n}",
            "{\"a\": 1\n}",
        ];
        yield 'multiple single-line comments' => [
            "// first\n// second\n{}",
            "\n{}",
        ];

        yield 'multiline comment inline' => [
            '{"a": /* comment */ 1}',
            '{"a":  1}',
        ];
        yield 'multiline comment spanning lines' => [
            "{\n  /*\n   * comment\n   */\n  \"a\": 1\n}",
            "{\n  \n  \"a\": 1\n}",
        ];
        yield 'multiple multiline comments' => [
            '/* one */{"a":/* two */1}/* three */',
            '{"a":1}',
        ];

        yield 'trailing comma in object' => [
            '{"a": 1,}',
            '{"a": 1}',
        ];
        yield 'trailing comma in array' => [
            '[1, 2,]',
            '[1, 2]',
        ];
        yield 'trailing comma in nested structures' => [
            '{"a": [1, 2,], "b": {"c": 3,},}',
            '{"a": [1, 2], "b": {"c": 3}}',
        ];
        yield 'trailing comma before newline' => [
            "{\n  \"a\": 1,\n}",
            "{\n  \"a\": 1}",
        ];

        yield 'comments and trailing commas together' => [
            "{\n  // comment\n  \"a\": 1, // another comment\n  \"b\": [\n    2,\n    3,\n  ],\n}",
            "{\n  \"a\": 1,\n  \"b\": [\n    2,\n    3]}",
        ];
    }
}
