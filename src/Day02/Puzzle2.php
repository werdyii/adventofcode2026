<?php

namespace Werdy\AdventOfCode2026\Day02;

use Exception;
use Illuminate\Support\Collection;

class Puzzle2
{
    public function __invoke(string $fileName)
    {
        $input = file_get_contents(__DIR__.'/'.$fileName)
            ?: throw new Exception('Failed to read input file.');

        $colors = collect(['r', 'o', 'y', 'g', 'b', 'v']);

        $counts = $colors->mapWithKeys(fn ($key) => [$key => 0]);

        // TODO: Solve puzzle 2.
        return (new Collection(explode("\n", $input)))
            ->map(function (string $program) use ($colors, $counts) {
                // var_dump($program);

                // Spočítaj počet výskytov jednotlivých farieb v programe
                $instructions = collect(str_split($program))
                    ->countBy()
                    ->union($counts)
                    ->sortKeys();
                
                $currentPosition = 0;
                $totalDistance = 0;

                // Map farieb na ich indexy v poradí
                $colorIndexes = $colors->flip();

                while ($instructions->sum() > 0) {

                    // Vyberieme farbu s najväčšou vzdialenosťou
                    $next = $instructions
                        ->filter(fn ($count) => $count > 0)
                        ->map(function ($count, $color) use ($colorIndexes, $currentPosition) {
                            $index = $colorIndexes[$color];

                            $distance = ($index - $currentPosition + 6) % 6;

                            return [
                                'color' => $color,
                                'distance' => $distance ?: 6,
                                'index' => $index,
                            ];
                        })
                        ->sortByDesc('distance')
                        ->first();

                    $totalDistance += $next['distance'];

                    $currentPosition = $next['index'];

                    // Zníž počet dostupných inštrukcií pre vybranú farbu
                    $instructions->put(
                        $next['color'],
                        $instructions->get($next['color']) - 1
                    );
                }

                return $totalDistance;

            })
            ->implode(',');
    }
}
