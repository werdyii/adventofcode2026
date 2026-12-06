<?php

use Werdy\AdventOfCode2026\Day01\Puzzle1;
use Werdy\AdventOfCode2026\Day01\Puzzle2;

test('returns the correct answer for puzzle_1 example_1', function () {
    $result = (new Puzzle1)('example1.txt');
    expect($result)->toBe(186276);
});

test('returns the correct answer for puzzle_2 example_2', function () {
    $result = (new Puzzle2)('example2.txt');
    expect($result)->toBe(193050);
});
