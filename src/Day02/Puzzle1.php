<?php

namespace Werdy\AdventOfCode2026\Day02;

use Exception;
use Illuminate\Support\Collection;

class Puzzle1
{
    public function __invoke(string $fileName)
    {
        $input = file_get_contents(__DIR__.'/'.$fileName)
            ?: throw new Exception('Failed to read input file.');

        $colors = collect(['r', 'o', 'y', 'g', 'b', 'v']);

        // TODO: Solve puzzle 1.
        return (new Collection(explode("\n", $input)))
            ->map(function (string $program) use ($colors) {
                // Rozdel program na jednotlivé inštrukcie
                // var_dump($program);

                return collect(str_split($program))
                    ->reduce(function (array $state, string $instruction) use ($colors) {
                        // var_dump($state, $instruction);
                        
                        // Zisti index cieľovej farby
                        $target = $colors->search($instruction);

                        // Vypočítaj vzdialenosť medzi aktuálnou pozíciou a cieľovou farbou
                        $distance = ($target - $state['position'] + 6) % 6 ?: 6;

                        return [
                            'position' => $target,
                            'distance' => $state['distance'] + $distance,
                        ];

                    }, [
                        'position' => 0,
                        'distance' => 0,
                    ])['distance'];

            })
            ->implode(',');
    }
}
