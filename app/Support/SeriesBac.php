<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;

final class SeriesBac
{
    private const ALIASES = [
        'A1' => ['A1', 'A'],
        'A2' => ['A2', 'A'],
        'B' => ['B'],
        'C' => ['C'],
        'D' => ['D'],
        'E' => ['E'],
        'EA' => ['EA'],
        'F1' => ['F1', 'F'],
        'F2' => ['F2', 'F'],
        'F3' => ['F3', 'F'],
        'F4' => ['F4', 'F'],
        'G1' => ['G1', 'G'],
        'G2' => ['G2', 'G'],
        'G3' => ['G3', 'G'],
    ];

    public static function supported(): array
    {
        return array_keys(self::ALIASES);
    }

    public static function filter(Builder $query, ?string $serie): Builder
    {
        $serie = strtoupper(trim((string) $serie));
        $aliases = self::ALIASES[$serie] ?? null;

        if ($aliases === null) {
            return $query->whereRaw('1 = 0');
        }

        // Match complete series tokens, so E won't match DEAT and A1 won't match A2.
        $pattern = '(^|[^A-Z0-9])('.implode('|', $aliases).')([^A-Z0-9]|$)';

        return $query->where(function (Builder $query) use ($pattern): void {
            $query->whereRaw("UPPER(COALESCE(bac_recommande, '')) REGEXP ?", [$pattern])
                // The guide marks these programs as open to every series.
                ->orWhereRaw("UPPER(COALESCE(bac_recommande, '')) LIKE ?", ['TOUTES S_RIES CONFONDUES%']);
        });
    }
}
