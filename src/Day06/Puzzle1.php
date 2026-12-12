<?php

namespace Werdy\AdventOfCode2026\Day06;

use Exception;
use Illuminate\Support\Collection;
use RuntimeException;

class Puzzle1
{
    public function __invoke(string $fileName)
    {
        $input = file_get_contents(__DIR__.'/'.$fileName)
            ?: throw new Exception('Failed to read input file.');

        // TODO: Solve puzzle 1.
        $graph = (new Collection(preg_split('/\R/', trim($input))))
            ->filter()
            ->reduce(fn ($carry, $line) => $this->buildGraph(new Collection([$line]), $carry), collect());

        return $this->findGridCenter($graph)
            ->join(',');
    }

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

    private function findGridCenter(Collection $graph): Collection
    {
        // Rohové svetlá majú práve dvoch susedov.
        // var_dump($graph);
        $corners = $graph
            ->filter(fn ($neighbors) => $neighbors->count() === 2)
            ->keys();

        if ($corners->count() !== 4) {
            throw new RuntimeException(
                'Očakávali sa presne štyri rohové svetlá.'
            );
        }

        // BFS zo všetkých štyroch rohov.
        $distanceMaps = $corners->map(
            fn ($corner) => $this->bfs($graph, $corner)
        );

        // Pre každé svetlo vypočítame najväčšiu
        // vzdialenosť od ktoréhokoľvek rohu.
        $eccentricities = $graph->map(
            function ($neighbors, $node) use ($distanceMaps) {

                return $distanceMaps
                    ->map(fn ($distances) => $distances->get($node))
                    ->max();
            }
        );

        // Hľadáme minimálnu maximálnu vzdialenosť.
        $minimum = $eccentricities->min();

        // Vrátime všetky svetlá v strede.
        return $eccentricities
            ->filter(fn ($distance) => $distance === $minimum)
            ->keys()
            ->values();
    }
}
