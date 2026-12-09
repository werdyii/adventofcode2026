<?php

namespace Werdy\AdventOfCode2026\Day04;


use Exception;
use Illuminate\Support\Collection;

class Puzzle1
{
    public function __invoke(string $fileName): int
    {
        $input = file_get_contents(__DIR__ . '/' . $fileName)
            ?: throw new Exception('Failed to read input file.');

        return collect(explode("\n", trim($input)))
            ->map(fn ($barcode) => $this->getTotalInstructions($barcode))
            ->sum();
    }

    private function minimumInstructions(string $barcode): int
    {
        $length = strlen($barcode);
        var_dump($barcode, $length);
        
        return collect(range(1, $length))
            ->first(
                fn ($patternLength) => $this->isValidPattern(
                    $barcode,
                    $patternLength
                )
            );
    }

    private function isValidPattern(
        string $barcode,
        int $patternLength
    ): bool {
        $length = strlen($barcode);

        return collect(range(0, $length - 1))
            ->every(function ($i) use ($barcode, $patternLength) {

                $current = $barcode[$i];
                $pattern = $barcode[$i % $patternLength];

                return $current === '?'
                    || $pattern === '?'
                    || $current === $pattern;
            });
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


    /**
     * Spočíta minimálny počet inštrukcií
     * pre všetky čiarové kódy.
     */
    private function getTotalInstructions(string $input): int
    {
        var_dump($input);
        return collect(preg_split('/\R/', trim($input)))
            ->filter(fn ($barcode) => $barcode !== '')
            ->map(fn ($barcode) => $this->getMinimumInstructions($barcode))
            ->sum();
    }
}
