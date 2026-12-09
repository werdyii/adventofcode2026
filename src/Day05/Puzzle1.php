<?php

namespace Werdy\AdventOfCode2026\Day05;

use Exception;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class Puzzle1
{
    public function __invoke(string $fileName): int
    {
        $input = file_get_contents(__DIR__.'/'.$fileName)
            ?: throw new Exception('Failed to read input file.');

        return (new Collection(preg_split('/\r?\n/', trim($input))))
            ->filter(fn (string $line) => trim($line) !== '')
            ->map(fn (string $line) => $this->getReachableNumbers($line, 3))
            ->flatten()
            ->sum();
    }

    /**
     * Aplikuje jedno tlačidlo na aktuálnu hodnotu displeja.
     */
    private function applyButton(int $value, string $button): int
    {
        // Násobenie [*A]
        if (preg_match('/^\*(\d+)$/', $button, $matches)) {
            return $value * (int) $matches[1];
        }

        // Delenie nadol [/A]
        if (preg_match('/^\/(\d+)$/', $button, $matches)) {
            $divisor = (int) $matches[1];

            if ($divisor === 0) {
                throw new InvalidArgumentException('Division by zero');
            }

            return intdiv($value, $divisor);
        }

        // Osmičková sústava [oct]
        if ($button === 'oct') {
            return (int) decoct($value);
        }

        // Odstránenie poslednej číslice [bksp]
        if ($button === 'bksp') {
            return intdiv($value, 10);
        }

        // Nahradenie číslice A číslicou B [A->B]
        if (preg_match('/^(\d+)->(\d+)$/', $button, $matches)) {
            return (int) str_replace(
                $matches[1],
                $matches[2],
                (string) $value
            );
        }

        // Pripojenie číslice sprava [A]
        if (preg_match('/^\d+$/', $button)) {
            return (int) ($value === 0
                ? $button
                : $value . $button);
        }

        throw new InvalidArgumentException(
            "Unknown button: {$button}"
        );
    }

    /**
     * Vráti všetky čísla dosiahnuteľné
     * maximálne daným počtom stlačení.
     */
    private function getReachableNumbers(
        string $buttons,
        int $maxPresses = 3
    ): Collection {
        $buttons = collect(preg_split('/\s+/', trim($buttons)))
            // odstrániť hranaté zátvorky priamo pomocou trim() s maskou
            ->map(fn (string $button) => trim($button, '[]'))
            ->filter(fn (string $button) => $button !== '')
            ->values();

        $frontier = collect([0]);
        $reachable = collect([0]);

        for ($press = 1; $press <= $maxPresses; $press++) {
            $next = $frontier
                ->flatMap(
                    fn (int $value) => $buttons->map(
                        fn (string $button) =>
                            $this->applyButton($value, $button)
                    )
                )
                ->unique()
                ->values();

            $reachable = $reachable
                ->merge($next)
                ->unique()
                ->values();

            $frontier = $next;
        }

        return $reachable;
    }
}
