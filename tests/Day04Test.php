<?php

use Werdy\AdventOfCode2026\Day04\Puzzle1;
use Werdy\AdventOfCode2026\Day04\Puzzle2;

test('returns the correct answer for puzzle_1 example_1', function () {
    $result = (new Puzzle1)('example1.txt');
    // (3 + 2 + 5 + 4 + 1 + 1) = 16
    expect($result)->toBe(16);
});

test('returns the correct answer for puzzle_2 example_2', function () {
    $result = (new Puzzle2)('example2.txt');
    expect($result)->toBe(16);
});
