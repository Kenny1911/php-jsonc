<?php

declare(strict_types=1);

namespace Kenny1911\Jsonc;

/**
 * @internal
 */
final readonly class JsoncCleaner
{
    private const SINGLE_LINE_COMMENT = '/\s*\/\/.*$/mU';
    private const MULTILINE_COMMENT = '/\/\*.*\*\//msU';
    private const TRAILING_COMMA = '/,\s*([}\]])/mU';

    public static function clean(string $jsonc): string
    {
        $jsonc = (string) preg_replace(self::MULTILINE_COMMENT, '', $jsonc);
        $jsonc = (string) preg_replace(self::SINGLE_LINE_COMMENT, '', $jsonc);
        $jsonc = (string) preg_replace(self::TRAILING_COMMA, '$1', $jsonc);

        return $jsonc;
    }
}
