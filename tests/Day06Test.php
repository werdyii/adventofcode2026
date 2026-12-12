<?php

use Werdy\AdventOfCode2026\Day06\Puzzle1;
use Werdy\AdventOfCode2026\Day06\Puzzle2;

test('returns the correct answer for puzzle_1 example_1', function () {
    $result = (new Puzzle1)('example1.txt');
    expect($result)->toBe('6');
});

test('returns the correct answer for puzzle_2 example_2', function () {
    $result = (new Puzzle2)('example2.txt');
    expect($result)->toBe('12,22');
});
