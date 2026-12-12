<?php

namespace Werdy\AdventOfCode2026\Day06;

use Exception;
use Illuminate\Support\Collection;

class Puzzle2
{
    public function __invoke(string $fileName)
    {
        $expectedOrientation = collect();
        $light = null;

        if ($fileName === 'example2.txt') {
            $expectedOrientation = collect([
                [11, 20], // svetlo 1
                [10, 22], // svetlo 2
                [12, 20], // svetlo 3
            ]);

            $light = 7;
        } elseif ($fileName === 'input.txt') {
            $expectedOrientation = collect([
                [47, 30],
                [29, 59],
                [56, 35],
            ]);

            $light = 2026;
        } else {
            throw new Exception("Neznámy vstupný súbor: {$fileName}");
        }

        $input = file_get_contents(__DIR__.'/'.$fileName)
            ?: throw new Exception('Chyba pri čítaní vstupného súboru.');

        // Zostavíme neorientovaný graf zo všetkých spojení.
        $graph = (new Collection(preg_split('/\R/', trim($input))))
            ->filter()
            ->reduce(fn ($carry, $line) => $this->buildGraph(new Collection([$line]), $carry), collect());

        // Nájdeme štyri rohové svetlá
        $corners = $this->findCorners($graph);

        if ($corners->count() !== 4) {
            throw new Exception('Musia existovať presne štyri rohové svetlá.');
        }

        // Vypočítame relatívne súradnice všetkých svetiel
        $relativePositions = $this->getGridPositions($graph, $corners);

        // Nájdeme správnu transformáciu (rotácia/preklopenie) mriežky
        $transformation = $this->findOrientation(
            $relativePositions,
            $expectedOrientation,
            [1, 2, 3]
        );

        if ($transformation === null) {
            throw new Exception('Nebola nájdená správna transformácia mriežky.');
        }

        // Transformujeme súradnice všetkých svetiel do výsledného systému
        $finalPositions = $relativePositions->mapWithKeys(function ($coords, $id) use ($transformation) {
            $transformed = $this->transformCoordinates($coords, $transformation);
            $offsetRow = $transformation['offsetRow'] ?? 0;
            $offsetCol = $transformation['offsetCol'] ?? 0;

            return [$id => [
                $transformed[0] + $offsetRow,
                $transformed[1] + $offsetCol,
            ]];
        });

        if (! $finalPositions->has((string) $light)) {
            throw new Exception("Svetlo {$light} nie je dostupné.");
        }

        return implode(',', $finalPositions->get((string) $light));
    }

    /*
     * Zostaví neorientovaný graf zo zadaných riadkov.
     * @param Collection $lines
     * @param Collection $graph
     * @return Collection
     */
    private function buildGraph(Collection $lines, Collection $graph): Collection
    {
        $graph ??= collect();

        $lines->each(function ($line) use (&$graph) {
            [$id, $neighbors] = explode('-', trim($line), 2);
            $id = trim($id);

            // Zabezpečiť existenciu uzla v grafe
            // if (!$graph->has($id)) {
            $graph->put($id, $graph->get($id, collect()));
            // }

            collect(explode(',', $neighbors))
                ->map(fn ($neighbor) => trim($neighbor))
                ->filter()
                ->each(function ($neighbor) use (&$graph, $id) {
                    // Spojenie A -> B
                    $graph->put(
                        $id,
                        $graph->get($id, collect())
                            ->push($neighbor)
                            ->unique()
                            ->values()
                    );

                    // Spojenie B -> A
                    $graph->put(
                        $neighbor,
                        $graph->get($neighbor, collect())
                            ->push($id)
                            ->unique()
                            ->values()
                    );
                });
        });

        return $graph;
    }

    /*
     * Vykoná BFS pre graf a vráti vzdialenosti od počiatočného uzla.
     * @param Collection $graph
     * @param string $start
     * @return Collection
     */
    private function bfs(Collection $graph, string $start): Collection
    {
        $distances = collect([$start => 0]);

        $queue = [$start];
        $head = 0;

        while ($head < count($queue)) {

            $current = $queue[$head++];

            $graph->get($current, collect())
                ->each(function ($neighbor) use (
                    &$distances,
                    &$queue,
                    $current
                ) {

                    // Uzol sme už navštívili.
                    if ($distances->has($neighbor)) {
                        return;
                    }

                    // Vzdialenosť suseda je o 1 väčšia.
                    $distances->put(
                        $neighbor,
                        $distances->get($current) + 1
                    );

                    $queue[] = $neighbor;
                });
        }

        return $distances;
    }

    /**
     * Nájde štyri rohové svetlá v grafe (uzly s titkom = 2).
     */
    private function findCorners(Collection $graph): Collection
    {
        return $graph
            ->filter(fn ($neighbors) => $neighbors->count() === 2)
            ->keys();
    }

    /**
     * Vypočíta relatívne súradnice všetkých svetiel v mriežke.
     * Používa BFS vzdialenosti od dvoch protiľahlých rohových svetiel.
     */
    private function getGridPositions(Collection $graph, Collection $corners): Collection
    {
        // Zvolíme prvý roh ako začiatok A
        $cornerArray = $corners->values()->toArray();
        $cornerA = $cornerArray[0];

        // Počítame vzdialenosti od rohu A
        $distancesA = $this->bfs($graph, $cornerA);

        // Nájdeme dva ďalšie rohové uzly a vyberieme si jeden ako B
        // Chceme aby A a B boli čo najďalej od seba (v diagónale)
        $otherCorners = $corners
            ->filter(fn ($id) => $id !== $cornerA);

        // Skúsime všetky kombinácie dvoch ďalších rohov a vyberieme tú,
        // ktorá dá konzistentnú mriežku
        foreach ($otherCorners as $cornerB) {
            $distancesB = $this->bfs($graph, $cornerB);

            // Vzdialenosť A -> B
            $dAB = $distancesA->get($cornerB);

            // Skúsime vypočítať súradnice všetkých svetiel
            $positions = $graph->keys()
                ->mapWithKeys(function ($id) use ($distancesA, $distancesB, $dAB) {
                    $dA = $distancesA->get($id);
                    $dB = $distancesB->get($id);

                    // Formulka na výpočet súradníc
                    $row = (int) round(($dA + $dB - $dAB) / 2.0);
                    $col = (int) round(($dA - $dB + $dAB) / 2.0);

                    return [$id => [$row, $col]];
                });

            // Kontrola konzistentnosti: všetky svetlá by mali mať jedinečné súradnice
            $coordStrings = $positions->map(fn ($c) => implode(',', $c));
            if ($coordStrings->unique()->count() === $coordStrings->count()) {
                return $positions;
            }
        }

        throw new Exception('Nedalo sa nájsť konzistentnú rekonštrukciu mriežky.');
    }

    /**
     * Hľadá správnu transformáciu (rotácia, preklopenie) mriežky.
     * Skúša všetkých osem možných transformácií.
     */
    private function findOrientation(
        Collection $relativePositions,
        Collection $expectedOrientation,
        array $referenceIds
    ): ?array {
        // Osem transformácií: 4 rotácie × 2 preklopenia
        $transformations = [
            // Bez preklopenia
            ['rotate' => 0, 'flipH' => false, 'flipV' => false],
            ['rotate' => 1, 'flipH' => false, 'flipV' => false],
            ['rotate' => 2, 'flipH' => false, 'flipV' => false],
            ['rotate' => 3, 'flipH' => false, 'flipV' => false],
            // S vodorovným preklopením
            ['rotate' => 0, 'flipH' => true, 'flipV' => false],
            ['rotate' => 1, 'flipH' => true, 'flipV' => false],
            ['rotate' => 2, 'flipH' => true, 'flipV' => false],
            ['rotate' => 3, 'flipH' => true, 'flipV' => false],
        ];

        foreach ($transformations as $transformation) {
            // Aplikujeme transformáciu na prvý referenčný bod
            $firstId = (string) $referenceIds[0];
            $firstExpected = $expectedOrientation->get(0);
            $firstActual = $relativePositions->get($firstId);

            if ($firstActual === null) {
                continue;
            }

            $firstTransformed = $this->transformCoordinates($firstActual, $transformation);

            // Vypočítame ofset (ako sa musíme posunúť)
            $offsetRow = $firstExpected[0] - $firstTransformed[0];
            $offsetCol = $firstExpected[1] - $firstTransformed[1];

            // Skúsime túto transformáciu a ofset na všetkých referenčných bodoch
            $match = true;

            foreach ($referenceIds as $index => $id) {
                $expected = $expectedOrientation->get($index);
                $actual = $relativePositions->get((string) $id);

                if ($actual === null) {
                    $match = false;
                    break;
                }

                $transformed = $this->transformCoordinates($actual, $transformation);
                $final = [$transformed[0] + $offsetRow, $transformed[1] + $offsetCol];

                if ($final[0] !== $expected[0] || $final[1] !== $expected[1]) {
                    $match = false;
                    break;
                }
            }

            if ($match) {
                return array_merge($transformation, [
                    'offsetRow' => $offsetRow,
                    'offsetCol' => $offsetCol,
                ]);
            }
        }

        return null;
    }

    /**
     * Aplikuje transformáciu (rotácia, preklopenie) na súradnice.
     *
     * @param  array  $coords  Pôvodné súradnice [row, col].
     * @param  array  $transformation  Transformácia obsahujúca 'flipH', 'flipV' a 'rotate'.
     * @return array Transformované súradnice [row, col].
     */
    private function transformCoordinates(array $coords, array $transformation): array
    {
        [$row, $col] = $coords;

        // Aplikujeme preklopenia
        if ($transformation['flipH']) {
            $col = -$col;
        }
        if ($transformation['flipV']) {
            $row = -$row;
        }

        // Aplikujeme rotácie
        for ($i = 0; $i < $transformation['rotate']; $i++) {
            // Rotácia o 90° v smere hodinových ručičiek: (r, c) -> (c, -r)
            $temp = $row;
            $row = $col;
            $col = -$temp;
        }

        return [$row, $col];
    }
}
