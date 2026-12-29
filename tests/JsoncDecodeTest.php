<?php

declare(strict_types=1);

namespace Kenny1911\Jsonc\Tests;

use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Data\DataProvider;
use Testo\Expect;
use Testo\Test;

use function Kenny1911\Jsonc\jsonc_decode;

#[Test]
#[Covers('Kenny1911\Jsonc\jsonc_decode')]
final class JsoncDecodeTest
{
    #[DataProvider(JsoncTestCases::class . '::decodeCases')]
    public function decodesValidJsonc(string $jsonc, mixed $expected): void
    {
        Assert::same(jsonc_decode($jsonc, true), $expected);
    }

    #[DataProvider('dataNonAssociative')]
    public function decodesObjectsAsStdClassWithoutAssociativeTrue(?bool $associative): void
    {
        $jsonc = <<<'JSONC'
            {
              "a": {"b": 1},
              "list": [2, 3,],
            }
            JSONC;

        Assert::equals(
            jsonc_decode($jsonc, $associative),
            \json_decode('{"a":{"b":1},"list":[2,3]}'),
        );
    }

    /**
     * @return iterable<string, array{?bool}>
     */
    public static function dataNonAssociative(): iterable
    {
        yield 'default null' => [null];
        yield 'explicit false' => [false];
    }

    public function honorsDecodeFlags(): void
    {
        Assert::same(
            jsonc_decode('{"a": 1,}', null, 512, JSON_OBJECT_AS_ARRAY),
            ['a' => 1],
        );
        Assert::same(
            jsonc_decode('{"id": 9223372036854775808,}', true, 512, JSON_BIGINT_AS_STRING),
            ['id' => '9223372036854775808'],
        );
    }

    public function decodesWithSufficientDepth(): void
    {
        $jsonc = <<<'JSONC'
            {
              "a": {
                "b": 1,
              },
            }
            JSONC;

        Assert::same(jsonc_decode($jsonc, true, 3), ['a' => ['b' => 1]]);
    }

    public function throwsOnInsufficientDepth(): never
    {
        Expect::exception(\JsonException::class);

        $jsonc = <<<'JSONC'
            {
              "a": {
                "b": 1,
              },
            }
            JSONC;

        jsonc_decode($jsonc, true, 2, JSON_THROW_ON_ERROR);

        Assert::fail('Expected JsonException to be thrown.');
    }

    #[DataProvider(JsoncTestCases::class . '::invalidCases')]
    public function returnsNullForInvalidJsonc(string $jsonc): void
    {
        Assert::same(jsonc_decode($jsonc, true), null);
    }

    public function throwsJsonExceptionForInvalidJsoncWithThrowFlag(): never
    {
        Expect::exception(\JsonException::class);

        jsonc_decode(<<<'JSONC'
            {
              "a": 1
            JSONC, true, 512, JSON_THROW_ON_ERROR);

        Assert::fail('Expected JsonException to be thrown.');
    }
}
