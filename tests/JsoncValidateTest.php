<?php

declare(strict_types=1);

namespace Kenny1911\Jsonc\Tests;

use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Data\DataProvider;
use Testo\Test;

use function Kenny1911\Jsonc\jsonc_validate;

#[Test]
#[Covers('Kenny1911\Jsonc\jsonc_validate')]
final class JsoncValidateTest
{
    #[DataProvider(JsoncTestCases::class . '::validValidateCases')]
    #[DataProvider(JsoncTestCases::class . '::invalidValidateCases')]
    public function validatesJsonc(string $jsonc, bool $expected): void
    {
        Assert::same(jsonc_validate($jsonc), $expected);
    }

    public function respectsDepth(): void
    {
        $jsonc = <<<'JSONC'
            {
              "a": {
                "b": 1,
              },
            }
            JSONC;

        Assert::true(jsonc_validate($jsonc, 3));
        Assert::false(jsonc_validate($jsonc, 2));
    }

    public function honorsFlags(): void
    {
        $jsonc = "{\"a\": \"\xB1\"}";

        Assert::false(jsonc_validate($jsonc));
        Assert::true(jsonc_validate($jsonc, 512, JSON_INVALID_UTF8_IGNORE));
    }
}
