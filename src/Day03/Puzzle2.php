<?php

namespace Werdy\AdventOfCode2026\Day03;


use Exception;
use Illuminate\Support\Collection;
    
class Puzzle2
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

                $dx = $b['x'] - $a['x'];
                $dy = $b['y'] - $a['y'];

                // Rotation +90 degrees
                $c = [
                    'x' => $a['x'] - $dy,
                    'y' => $a['y'] + $dx,
                ];

                $d = [
                    'x' => $b['x'] - $dy,
                    'y' => $b['y'] + $dx,
                ];

                if (
                    $treeLookup->has("{$c['x']},{$c['y']}")
                    && $treeLookup->has("{$d['x']},{$d['y']}")
                ) {
                    $count++;
                }

                // Rotation -90 degrees
                $c = [
                    'x' => $a['x'] + $dy,
                    'y' => $a['y'] - $dx,
                ];

                $d = [
                    'x' => $b['x'] + $dy,
                    'y' => $b['y'] - $dx,
                ];

                if (
                    $treeLookup->has("{$c['x']},{$c['y']}")
                    && $treeLookup->has("{$d['x']},{$d['y']}")
                ) {
                    $count++;
                }
            });
        });

        return intdiv($count, 4);
    }
}

