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
    #[DataProvider('dataComplexClean')]
    #[DataProvider('dataInvalidClean')]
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

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function dataComplexClean(): iterable
    {
        yield 'tsconfig-like config' => [
            <<<'JSONC'
                {
                  // Compiler options
                  "compilerOptions": {
                    "target": "ES2022", // modern target
                    "strict": true, /* enable strict type checking */
                    "paths": {
                      "@app": ["./src/app",], // path mapping
                    },
                  },
                  "include": ["src", "tests",],
                }
                JSONC,
            <<<'JSON'
                {
                  "compilerOptions": {
                    "target": "ES2022",
                    "strict": true, 
                    "paths": {
                      "@app": ["./src/app"]}},
                  "include": ["src", "tests"]}
                JSON,
        ];

        yield 'comments in unusual positions' => [
            <<<'JSONC'
                {
                  "a" /* key comment */ : /* value comment */ 1,
                  "b" /* trailing */ : [
                    /* first */ 1 /* after */,
                    2 // second
                  ],
                }
                JSONC,
            <<<'JSON'
                {
                  "a"  :  1,
                  "b"  : [
                     1 ,
                    2
                  ]}
                JSON,
        ];

        yield 'JSON-like content inside block comment' => [
            <<<'JSONC'
                {
                  /*
                   * Example:
                   * { "ignored": [1, 2,], } // not code
                   */
                  "value": true,
                }
                JSONC,
            <<<'JSON'
                {
                  
                  "value": true}
                JSON,
        ];

        yield 'multiple comment sections' => [
            <<<'JSONC'
                // header
                //
                /* block */
                {
                  // section
                  "emptyObject": {},
                  "emptyArray": [], // empty
                }
                JSONC,
            <<<'JSON'
                
                
                {
                  "emptyObject": {},
                  "emptyArray": []}
                JSON,
        ];

        yield 'nested matrices and maps with trailing commas' => [
            <<<'JSONC'
                {
                  "matrix": [
                    [1, 2,],
                    [3, 4,],
                  ],
                  "map": {
                    "x": {"y": [true, false,],},
                  },
                }
                JSONC,
            <<<'JSON'
                {
                  "matrix": [
                    [1, 2],
                    [3, 4]],
                  "map": {
                    "x": {"y": [true, false]}}}
                JSON,
        ];

        yield 'unicode and escaped characters' => [
            <<<'JSONC'
                {
                  // Комментарий на русском
                  "greeting": "Привет, мир",
                  "emoji": "🚀",
                  "escaped": "quote: \" slash: \\",
                }
                JSONC,
            <<<'JSON'
                {
                  "greeting": "Привет, мир",
                  "emoji": "🚀",
                  "escaped": "quote: \" slash: \\"}
                JSON,
        ];

        yield 'single slashes inside strings are preserved' => [
            <<<'JSONC'
                {
                  "fraction": "1/2",
                  "path": "src/JsoncCleaner.php",
                  "mixed": "a/b/c"
                }
                JSONC,
            <<<'JSON'
                {
                  "fraction": "1/2",
                  "path": "src/JsoncCleaner.php",
                  "mixed": "a/b/c"
                }
                JSON,
        ];

        yield 'whitespace around comments and commas' => [
            <<<'JSONC'
                {
                  "a":"x"    // lots spaces before comment
                  ,
                  /* before key */ "b": 2,
                }
                JSONC,
            <<<'JSON'
                {
                  "a":"x"
                  ,
                   "b": 2}
                JSON,
        ];

        yield 'empty and banner-like block comments' => [
            <<<'JSONC'
                {
                  /**/
                  "a": 1,
                  /***/
                  "b": [
                    1,
                    /* inline */ 2,
                  ]
                }
                JSONC,
            <<<'JSON'
                {
                  
                  "a": 1,
                  
                  "b": [
                    1,
                     2]
                }
                JSON,
        ];

        yield 'commented out last array element' => [
            <<<'JSONC'
                [
                  1,
                  // last commented element
                ]
                JSONC,
            <<<'JSON'
                [
                  1]
                JSON,
        ];

        yield 'deeply nested structure' => [
            <<<'JSONC'
                {"level1":{"level2":[{"level3":[
                  // deep value
                  1,
                  /* trailing */ 2,
                ]}]}}
                JSONC,
            <<<'JSON'
                {"level1":{"level2":[{"level3":[
                  1,
                   2]}]}}
                JSON,
        ];

        yield 'comments and trailing comma inside nested config' => [
            <<<'JSONC'
                {
                  "server": {
                    "host": "localhost", // hostname
                    "ports": [8080, 8443,], /* listening ports */
                    "tls": {
                      "enabled": true,
                    },
                  },
                  "features": ["a", "b",],
                }
                JSONC,
            <<<'JSON'
                {
                  "server": {
                    "host": "localhost",
                    "ports": [8080, 8443], 
                    "tls": {
                      "enabled": true}},
                  "features": ["a", "b"]}
                JSON,
        ];
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function dataInvalidClean(): iterable
    {
        $missingClosingBrace = <<<'JSONC'
            {
              "a": 1
            JSONC;
        yield 'missing closing brace' => [$missingClosingBrace, $missingClosingBrace];

        $missingValue = <<<'JSONC'
            {
              "a":
            }
            JSONC;
        yield 'missing value' => [$missingValue, $missingValue];

        $unclosedBlockComment = <<<'JSONC'
            {
              /* comment never ends
              "a": 1
            }
            JSONC;
        yield 'unclosed block comment' => [$unclosedBlockComment, $unclosedBlockComment];

        $unclosedString = <<<'JSONC'
            {
              "a": "unterminated
            }
            JSONC;
        yield 'unclosed string' => [$unclosedString, $unclosedString];

        $unquotedKey = <<<'JSONC'
            {
              a: 1
            }
            JSONC;
        yield 'unquoted key' => [$unquotedKey, $unquotedKey];

        $doubleCommaInArray = <<<'JSONC'
            [1,, 2]
            JSONC;
        yield 'double comma in array' => [$doubleCommaInArray, $doubleCommaInArray];

        $leadingComma = <<<'JSONC'
            [,1]
            JSONC;
        yield 'leading comma' => [$leadingComma, $leadingComma];

        $invalidLiterals = <<<'JSONC'
            {
              "a": NaN,
              "b": undefined
            }
            JSONC;
        yield 'invalid literals' => [$invalidLiterals, $invalidLiterals];

        $singleQuotes = <<<'JSONC'
            {'a': 1}
            JSONC;
        yield 'single quotes' => [$singleQuotes, $singleQuotes];

        $garbageAfterObject = <<<'JSONC'
            {"a": 1}
            garbage
            JSONC;
        yield 'garbage after object' => [$garbageAfterObject, $garbageAfterObject];

        $mismatchedBrackets = <<<'JSONC'
            [1, 2}
            JSONC;
        yield 'mismatched brackets' => [$mismatchedBrackets, $mismatchedBrackets];

        $straySlash = <<<'JSONC'
            {
              "a": 1 / 2
            }
            JSONC;
        yield 'stray slash' => [$straySlash, $straySlash];

        $extraClosingBrace = <<<'JSONC'
            {"a": 1}}
            JSONC;
        yield 'extra closing brace' => [$extraClosingBrace, $extraClosingBrace];

        yield 'double trailing comma leaves invalid comma' => [
            <<<'JSONC'
                [1,,]
                JSONC,
            <<<'JSON'
                [1,]
                JSON,
        ];

        yield 'double trailing comma in object leaves invalid comma' => [
            <<<'JSONC'
                {"a": 1,,}
                JSONC,
            <<<'JSON'
                {"a": 1,}
                JSON,
        ];

        yield 'comment inside unterminated object' => [
            <<<'JSONC'
                {
                  "a": 1 // comment
                JSONC,
            <<<'JSON'
                {
                  "a": 1
                JSON,
        ];

        yield 'comment-only input leaves whitespace' => [
            <<<'JSONC'
                // only a comment
                JSONC,
            <<<'JSON'

                JSON,
        ];
    }
}
