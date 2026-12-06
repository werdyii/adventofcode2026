<?php

namespace Werdy\AdventOfCode2026\Day01;

use Exception;
use Illuminate\Support\Collection;

class Puzzle1
{
    public function __invoke(string $fileName)
    {
        $input = file_get_contents(__DIR__.'/'.$fileName)
            ?: throw new Exception('Failed to read input file.');

        return (new Collection(explode("\n", $input)))
            ->map(static fn (string $item) => trim($item))
            ->filter(static fn (string $item) => $item !== '')
            ->map(static fn (string $item) => (int) $item)
            ->countBy()
            ->map(static fn (int $count, string $number) => [
                'number' => (int) $number,
                'count' => $count,
            ])
            ->sortBy([
                ['count', 'desc'],
                ['number', 'asc'],
            ])
            ->pluck('number')
            ->take(3)
            ->reduce(static fn (int $carry, int $number) => $carry * $number, 1);
    }
}
