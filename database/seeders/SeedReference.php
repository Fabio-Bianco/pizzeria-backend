<?php

namespace Database\Seeders;

use Illuminate\Support\Collection;
use RuntimeException;

final class SeedReference
{
    /**
     * @param  Collection<array-key, mixed>  $idsByKey
     * @param  list<string>  $keys
     * @return list<mixed>
     */
    public static function ids(Collection $idsByKey, array $keys): array
    {
        return array_map(
            fn (string $key): mixed => $idsByKey[$key] ?? throw new RuntimeException("Unknown seed reference: {$key}"),
            $keys,
        );
    }
}
