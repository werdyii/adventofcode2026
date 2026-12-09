<?php

namespace Werdy\AdventOfCode2026\Day04;

use Exception;

class Puzzle2
{
    public function __invoke(string $fileName)
    {
        $input = file_get_contents(__DIR__.'/'.$fileName)
            ?: throw new Exception('Failed to read input file.');

        // TODO: Solve puzzle 2.
        $barcode = preg_replace('/\s+/', '', $input);

        return $this->getMinimumInstructions($barcode);
    }

    /**
     * Vypočíta minimálny počet inštrukcií
     * potrebných na vytvorenie čiarového kódu.
     */
    private function getMinimumInstructions(string $barcode): int
    {
        $characters = collect(str_split($barcode));

        // Skúšame všetky možné dĺžky inštrukcií.
        return collect(range(1, $characters->count()))
            ->first(function (int $period) use ($characters) {

                // Rozdelíme znaky podľa pozície modulo period.
                $groups = $characters->groupBy(
                    fn ($color, $index) => $index % $period
                );

                // Debug output for groups
                // var_dump($groups);
                // Každá skupina môže obsahovať
                // maximálne jednu rôznu známu farbu.
                return $groups->every(
                    fn ($group) => $group
                        ->filter(fn ($color) => $color !== '?')
                        ->unique()
                        ->count() <= 1
                );
            });
    }
}
