# Advent of Code 2026

My solutions to the [Advent of Code 2026](https://adventofcode.com/2026). Written in PHP.

## Installation

```
composer install
```

## Running test

```
./vendor/bin/pest
./vendor/bin/phpunit
composer test
composer pest
./vendor/bin/pest ./tests/DayXTest.php 
./vendor/bin/pest ./tests/DayXTest.php --colors
```

## Running opinionated PHP code style fixer for minimalists

```
./vendor/bin/pint 
composer lint
```

## Running a solution

```
composer solve <day> <puzzle> <input>
```

## Running all solutions

```
composer solve all
```

## Generating the next day

```
bash ./scaffold.sh <dayX> <session>
```

`<session>` je hodnota cookie `session` z Advent of Code.

Ako ju získať:
1. Prihlás sa na [adventofcode.com](https://adventofcode.com/).
2. Otvor Developer Tools v prehliadači (F12).
3. V časti **Application/Storage → Cookies → https://adventofcode.com** nájdi cookie `session`.
4. Skopíruj jej hodnotu a použi ju ako druhý argument skriptu.

Príklad:
```
bash ./scaffold.sh 5 <session-token>
```