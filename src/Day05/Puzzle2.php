<?php

namespace Werdy\AdventOfCode2026\Day05;

use Exception;
use InvalidArgumentException;
use Illuminate\Support\Collection;

class Puzzle2
{
    /**
     * Maximálna hodnota displeja.
     */
    const MAX_DISPLAY_VALUE = 9999;

    public function __invoke(string $fileName)
    {
        $input = file_get_contents(__DIR__.'/'.$fileName)
            ?: throw new Exception('Failed to read input file.');

        // TODO: Solve puzzle 2.
        return (new Collection(explode("\n", $input)))
            ->filter(fn (string $line) => trim($line) !== '')
            ->map(fn (string $line) => $this->getAllReachableNumbers($line))
            ->flatten()
            ->sum();

    }

    /**
     * Aplikuje jedno tlačidlo na aktuálnu hodnotu.
     *
     * Ak výsledok presiahne 9999, displej sa nezmení.
     */
    private function applyButton(int $value, string $button): int
    {
        $result = match (true) {

            // Násobenie
            preg_match('/^\*(\d+)$/', $button, $m) === 1
                => $value * (int) $m[1],

            // Celočíselné delenie
            preg_match('/^\/(\d+)$/', $button, $m) === 1
                => intdiv($value, (int) $m[1]),

            // Prevod do osmičkovej sústavy
            $button === 'oct'
                => (int) decoct($value),

            // Odstránenie poslednej číslice
            $button === 'bksp'
                => intdiv($value, 10),

            // Nahradenie číslice
            preg_match('/^(\d)->(\d)$/', $button, $m) === 1
                => (int) str_replace($m[1], $m[2], (string) $value),

            // Pripojenie číslice sprava
            preg_match('/^\d$/', $button) === 1
                => (int) ($value === 0
                    ? $button
                    : $value . $button),

            default => throw new InvalidArgumentException(
                "Unknown button: {$button}"
            ),
        };

        // Ak výsledok prekročí limit, tlačidlo neurobí nič.
        return $result <= $this::MAX_DISPLAY_VALUE
            ? $result
            : $value;
    }


    /**
     * Nájde všetky dosiahnuteľné čísla.
     *
     * Algoritmus končí až vtedy, keď nenájde
     * žiadny nový stav.
     */
    private function getAllReachableNumbers(
        string $buttonsInput
    ): Collection {

        $reachable = collect([0]);

        $buttons = collect(preg_split('/\s+/', trim($buttonsInput)))
            ->map(fn (string $button) => trim($button, '[]'))
            ->filter(fn (string $button) => $button !== '')
            ->values();

        // Stavy, ktoré ešte potrebujeme spracovať.
        $frontier = collect([0]);

        while ($frontier->isNotEmpty()) {

            // Vygenerujeme všetky nasledujúce stavy.
            $next = $frontier
                ->flatMap(
                    fn (int $value) => $buttons->map(
                        fn (string $button) =>
                            $this->applyButton($value, $button)
                    )
                )
                ->unique()
                // Ponecháme iba doposiaľ neobjavené hodnoty.
                ->reject(
                    fn (int $value) =>
                        $reachable->containsStrict($value)
                )
                ->values();

            // Ak už neexistujú nové stavy, sme hotoví.
            if ($next->isEmpty()) {
                break;
            }

            // Evidujeme nové dosiahnuteľné hodnoty.
            $reachable = $reachable->merge($next);

            // Pokračujeme iba z nových stavov.
            $frontier = $next;
        }

        return $reachable;
    }
}
