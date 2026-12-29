<?php

declare(strict_types=1);

namespace Kenny1911\Jsonc\Tests;

final class JsoncTestCases
{
    /**
     * @return iterable<string, array{string, mixed}>
     */
    public static function decodeCases(): iterable
    {
        yield 'plain string' => ['"foo"', 'foo'];
        yield 'plain int' => ['123', 123];
        yield 'plain float' => ['12.34', 12.34];
        yield 'plain bool true' => ['true', true];
        yield 'plain bool false' => ['false', false];
        yield 'plain null' => ['null', null];
        yield 'plain object' => ['{"a":1,"b":"text"}', ['a' => 1, 'b' => 'text']];
        yield 'plain array' => ['[1, 2, 3]', [1, 2, 3]];

        yield 'single-line comment on its own line' => [
            <<<'JSONC'
                {
                  // comment
                  "a": 1
                }
                JSONC,
            ['a' => 1],
        ];

        yield 'single-line comment after value' => [
            <<<'JSONC'
                {
                  "a": 1 // comment
                }
                JSONC,
            ['a' => 1],
        ];

        yield 'multiple single-line comments' => [
            <<<'JSONC'
                // first
                // second
                {
                  "a": 1
                }
                JSONC,
            ['a' => 1],
        ];

        yield 'multiline comment inline' => [
            <<<'JSONC'
                {"a": /* comment */ 1}
                JSONC,
            ['a' => 1],
        ];

        yield 'multiline comment spanning lines' => [
            <<<'JSONC'
                {
                  /*
                   * comment
                   */
                  "a": 1
                }
                JSONC,
            ['a' => 1],
        ];

        yield 'multiple multiline comments' => [
            <<<'JSONC'
                /* one */{"a":/* two */1}/* three */
                JSONC,
            ['a' => 1],
        ];

        yield 'trailing comma in object' => [
            <<<'JSONC'
                {"a": 1,}
                JSONC,
            ['a' => 1],
        ];

        yield 'trailing comma in array' => [
            <<<'JSONC'
                [1, 2,]
                JSONC,
            [1, 2],
        ];

        yield 'trailing comma in nested structures' => [
            <<<'JSONC'
                {"a": [1, 2,], "b": {"c": 3,},}
                JSONC,
            ['a' => [1, 2], 'b' => ['c' => 3]],
        ];

        yield 'comments and trailing commas together' => [
            <<<'JSONC'
                {
                  // comment
                  "a": 1, // another comment
                  "b": [
                    2,
                    3,
                  ],
                }
                JSONC,
            ['a' => 1, 'b' => [2, 3]],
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
            ['a' => 1, 'b' => [1, 2]],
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
            ['value' => true],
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
            ['emptyObject' => [], 'emptyArray' => []],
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
            [
                'matrix' => [[1, 2], [3, 4]],
                'map' => ['x' => ['y' => [true, false]]],
            ],
        ];

        yield 'unicode and escaped characters' => [
            <<<'JSONC'
                {
                  // Комментарий на русском
                  "greeting": "Привет, мир",
                  "emoji": "🚀",
                  "escaped": "quote: \" slash: \\ end",
                }
                JSONC,
            [
                'greeting' => 'Привет, мир',
                'emoji' => '🚀',
                'escaped' => 'quote: " slash: \\ end',
            ],
        ];

        yield 'single slashes inside strings are preserved' => [
            <<<'JSONC'
                {
                  "fraction": "1/2",
                  "path": "src/JsoncCleaner.php",
                  "mixed": "a/b/c"
                }
                JSONC,
            [
                'fraction' => '1/2',
                'path' => 'src/JsoncCleaner.php',
                'mixed' => 'a/b/c',
            ],
        ];

        yield 'whitespace around comments and commas' => [
            <<<'JSONC'
                {
                  "a":"x"    // lots spaces before comment
                  ,
                  /* before key */ "b": 2,
                }
                JSONC,
            ['a' => 'x', 'b' => 2],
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
            ['a' => 1, 'b' => [1, 2]],
        ];

        yield 'commented out last array element' => [
            <<<'JSONC'
                [
                  1,
                  // last commented element
                ]
                JSONC,
            [1],
        ];

        yield 'deeply nested structure' => [
            <<<'JSONC'
                {"level1":{"level2":[{"level3":[
                  // deep value
                  1,
                  /* trailing */ 2,
                ]}]}}
                JSONC,
            ['level1' => ['level2' => [['level3' => [1, 2]]]]],
        ];

        yield 'tsconfig-like nested config' => [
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
            [
                'compilerOptions' => [
                    'target' => 'ES2022',
                    'strict' => true,
                    'paths' => ['@app' => ['./src/app']],
                ],
                'include' => ['src', 'tests'],
            ],
        ];

        yield 'top-level scalar with line comment' => [
            <<<'JSONC'
                true // comment
                JSONC,
            true,
        ];
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function validValidateCases(): iterable
    {
        foreach (self::decodeCases() as $label => [$jsonc]) {
            yield $label => [$jsonc, true];
        }
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidCases(): iterable
    {
        yield 'empty string' => [''];

        $missingClosingBrace = <<<'JSONC'
            {
              "a": 1
            JSONC;
        yield 'missing closing brace' => [$missingClosingBrace];

        $missingValue = <<<'JSONC'
            {
              "a":
            }
            JSONC;
        yield 'missing value' => [$missingValue];

        $unclosedBlockComment = <<<'JSONC'
            {
              /* comment never ends
              "a": 1
            }
            JSONC;
        yield 'unclosed block comment' => [$unclosedBlockComment];

        $unclosedString = <<<'JSONC'
            {
              "a": "unterminated
            }
            JSONC;
        yield 'unclosed string' => [$unclosedString];

        $unquotedKey = <<<'JSONC'
            {
              a: 1
            }
            JSONC;
        yield 'unquoted key' => [$unquotedKey];

        $doubleCommaInArray = <<<'JSONC'
            [1,, 2]
            JSONC;
        yield 'double comma in array' => [$doubleCommaInArray];

        $leadingComma = <<<'JSONC'
            [,1]
            JSONC;
        yield 'leading comma' => [$leadingComma];

        $invalidLiterals = <<<'JSONC'
            {
              "a": NaN,
              "b": undefined
            }
            JSONC;
        yield 'invalid literals' => [$invalidLiterals];

        $singleQuotes = <<<'JSONC'
            {'a': 1}
            JSONC;
        yield 'single quotes' => [$singleQuotes];

        $garbageAfterObject = <<<'JSONC'
            {"a": 1}
            garbage
            JSONC;
        yield 'garbage after object' => [$garbageAfterObject];

        $mismatchedBrackets = <<<'JSONC'
            [1, 2}
            JSONC;
        yield 'mismatched brackets' => [$mismatchedBrackets];

        $straySlash = <<<'JSONC'
            {
              "a": 1 / 2
            }
            JSONC;
        yield 'stray slash' => [$straySlash];

        $extraClosingBrace = <<<'JSONC'
            {"a": 1}}
            JSONC;
        yield 'extra closing brace' => [$extraClosingBrace];

        yield 'double trailing comma leaves invalid comma' => [
            <<<'JSONC'
                [1,,]
                JSONC,
        ];

        yield 'double trailing comma in object leaves invalid comma' => [
            <<<'JSONC'
                {"a": 1,,}
                JSONC,
        ];

        yield 'comment inside unterminated object' => [
            <<<'JSONC'
                {
                  "a": 1 // comment
                JSONC,
        ];

        yield 'comment-only input leaves whitespace' => [
            <<<'JSONC'
                // only a comment
                JSONC,
        ];
    }

    /**
     * @return iterable<string, array{string, bool}>
     */
    public static function invalidValidateCases(): iterable
    {
        foreach (self::invalidCases() as $label => [$jsonc]) {
            yield $label => [$jsonc, false];
        }
    }
}
