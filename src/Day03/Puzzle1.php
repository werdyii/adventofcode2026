<?php

namespace Werdy\AdventOfCode2026\Day03;


use Exception;
use Illuminate\Support\Collection;

class Puzzle1
{
    public function __invoke(string $fileName): String
    {
        $input = file_get_contents(__DIR__ . '/' . $fileName)
            ?: throw new Exception('Failed to read input file.');

        return collect(explode("\n\n", trim($input)))
            ->map(fn ($mapa) => collect(explode("\n", trim($mapa))))
            ->map(fn ($mapa) => $this->trees($mapa))
            ->map(fn ($trees) => $this->findSquares(collect($trees)))
            ->implode(',');
    }

    /**
     * Extract coordinates of all trees.
     */
    private function trees(Collection $mapa): Collection
    {
        return $mapa
            ->map(fn ($row) => str_split($row))
            ->map(fn ($row, $y) => collect($row)
                ->map(fn ($cell, $x) => $cell === '#'
                    ? ['x' => $x, 'y' => $y]
                    : null
                )
                ->filter()
            )
            ->flatten(1)
            ->values();
    }

    /**
     * Create lookup table for fast tree existence checks.
     */
    private function treeLookup(Collection $trees): Collection
    {
        return $trees->mapWithKeys(
            fn ($tree) => [
                "{$tree['x']},{$tree['y']}" => true
            ]
        );
    }

    /**
     * Count all grid-aligned or rotated squares.
     */
    private function findSquares(Collection $trees): int
    {
        $count = 0;

        $treeLookup = $this->treeLookup($trees);

        $trees->each(function ($a, $i) use ($trees, $treeLookup, &$count) {

            $trees->slice($i + 1)->each(function ($b) use ($a, $treeLookup, &$count) {

                // Stromy musia byť v rovnakom riadku.
                if ($a['y'] !== $b['y']) {
                    return;
                }

                // B musí byť napravo od A.
                if ($b['x'] <= $a['x']) {
                    return;
                }

                $size = $b['x'] - $a['x'];

                // Dolné vrcholy štvorca.
                $c = [
                    'x' => $a['x'],
                    'y' => $a['y'] + $size,
                ];

                $d = [
                    'x' => $b['x'],
                    'y' => $b['y'] + $size,
                ];

                if (
                    $treeLookup->has("{$c['x']},{$c['y']}")
                    && $treeLookup->has("{$d['x']},{$d['y']}")
                ) {
                    $count++;
                }
            });
        });

        return $count;
    }
}

