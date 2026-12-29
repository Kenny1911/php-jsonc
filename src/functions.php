<?php

declare(strict_types=1);

namespace Kenny1911\Jsonc;

/**
 * @param int<1, 2147483647> $depth
 */
function jsonc_decode(string $json, ?bool $associative = null, int $depth = 512, int $flags = 0): mixed
{
    return json_decode(JsoncCleaner::clean($json), $associative, $depth, $flags);
}

/**
 * @param int<1, 2147483647> $depth
 */
function jsonc_validate(string $json, int $depth = 512, int $flags = 0): bool
{
    return json_validate(JsoncCleaner::clean($json), $depth, $flags);
}
