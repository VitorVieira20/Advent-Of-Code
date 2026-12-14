<?php

class Day12
{
    private string $input = __DIR__ . '/input.txt';
    private array $rooms = [];
    private array $distances = [];

    private string $startRoom = '';
    private int $roomSize = 0;

    private const SHAPES = [
        '-' => [1, 3],
        '|' => [0, 2],
        '7' => [3, 2],
        'L' => [0, 1],
        'J' => [0, 3],
        'F' => [1, 2],
    ];


    private function parse(): void
    {
        $content = file_get_contents($this->input);

        $content = str_replace(["\r\n", "\r"], "\n", $content);

        preg_match_all(
            '/^Room\s+"([^"]+)"\s*:\s*$/m',
            $content,
            $matches,
            PREG_OFFSET_CAPTURE
        );

        $count = count($matches[0]);

        $this->startRoom = 'T';

        for ($i = 0; $i < $count; $i++) {
            $name = $matches[1][$i][0];

            $start = $matches[0][$i][1] + strlen($matches[0][$i][0]);

            $end = ($i + 1 < $count) ? $matches[0][$i + 1][1] : strlen($content);

            $block = substr($content, $start, $end - $start);

            $lines = array_values(array_filter(
                array_map('trim', explode("\n", $block)),
                static fn(string $line): bool => $line !== ''
            ));

            $size = intdiv(count($lines), 2);

            $this->roomSize = $size;

            $recursive = array_slice($lines, 0, $size);
            $mundane = array_slice($lines, $size, $size);

            foreach (array_merge($recursive, $mundane) as $row) {
                if (strlen($row) !== $size) {
                    throw new RuntimeException(
                        "Sala $name: linha com dimensão inválida: $row"
                    );
                }
            }

            $this->rooms[$name] = [
                'recursive' => $recursive,
                'mundane' => $mundane,
            ];
        }
    }


    private function calculateMundaneDistances(array $grid): array
    {
        $n = $this->roomSize;
        $mid = intdiv($n, 2);

        $starts = [
            [ $mid, 0 ],
            [ $n - 1, $mid ],
            [ $mid, $n - 1 ],
            [ 0, $mid ],
        ];

        $allDistances = [];

        foreach ($starts as $startIndex => [$startX, $startY]) {
            $queue = new SplQueue();

            $startKey = $startY * $n + $startX;

            $visited = [
                $startKey => 0,
            ];

            $queue->enqueue([$startX, $startY]);

            while (!$queue->isEmpty()) {
                [$x, $y] = $queue->dequeue();

                $currentKey = $y * $n + $x;
                $currentDistance = $visited[$currentKey];

                $neighbors = [
                    [$x + 1, $y],
                    [$x - 1, $y],
                    [$x, $y + 1],
                    [$x, $y - 1],
                ];

                foreach ($neighbors as [$nx, $ny]) {
                    if ($nx < 0 || $ny < 0 || $nx >= $n || $ny >= $n) {
                        continue;
                    }

                    if ($grid[$ny][$nx] !== '.') {
                        continue;
                    }

                    $nextKey = $ny * $n + $nx;

                    if (isset($visited[$nextKey])) {
                        continue;
                    }

                    $visited[$nextKey] = $currentDistance + 1;

                    $queue->enqueue([$nx, $ny]);
                }
            }

            $allDistances[$startIndex] = [];

            foreach ($starts as $targetIndex => [$tx, $ty]) {
                $targetKey = $ty * $n + $tx;

                $allDistances[$startIndex][$targetIndex] =
                    $visited[$targetKey] ?? null;
            }
        }

        return $allDistances;
    }


    private function convertDistances(array $matrix): array
    {
        $result = [];

        foreach (self::SHAPES as $shape => [$a, $b]) {
            $result[$shape] = $matrix[$a][$b];
        }

        return $result;
    }


    private function calculateInitialDistances(): void
    {
        foreach ($this->rooms as $name => $room) {
            $matrix = $this->calculateMundaneDistances(
                $room['mundane']
            );

            $this->distances[$name] =
                $this->convertDistances($matrix);
        }
    }


    private function addEdge(array &$graph, int $from, int $to, int $cost): void {
        $graph[$from][] = [$to, $cost];
        $graph[$to][] = [$from, $cost];
    }


    private function dijkstra(array $graph, int $start, int $target): ?int {
        $queue = new SplPriorityQueue();
        $queue->setExtractFlags(SplPriorityQueue::EXTR_BOTH);

        $distances = [
            $start => 0,
        ];

        $queue->insert($start, 0);

        while (!$queue->isEmpty()) {
            $entry = $queue->extract();

            $node = $entry['data'];
            $distance = -$entry['priority'];

            if (!isset($distances[$node]) || $distances[$node] !== $distance) {
                continue;
            }

            if ($node === $target) {
                return $distance;
            }

            foreach ($graph[$node] ?? [] as [$next, $cost]) {
                $newDistance = $distance + $cost;

                if (
                    isset($distances[$next]) &&
                    $distances[$next] <= $newDistance
                ) {
                    continue;
                }

                $distances[$next] = $newDistance;

                $queue->insert($next, -$newDistance);
            }
        }

        return null;
    }


    private function calculateRecursiveDistances(array $recursiveGrid): array {
        $n = $this->roomSize;
        $nodeCount = $n * $n * 4;

        $graph = array_fill(0, $nodeCount, []);


        $node = static function (int $x, int $y, int $direction) use ($n): int {
            return (($y * $n) + $x) * 4 + $direction;
        };

        for ($y = 0; $y < $n; $y++) {
            for ($x = 0; $x < $n; $x++) {
                $roomType = $recursiveGrid[$y][$x];

                foreach (self::SHAPES as $shape => [$a, $b]) {
                    $cost = $this->distances[$roomType][$shape];

                    if ($cost === null) {
                        continue;
                    }

                    $this->addEdge(
                        $graph,
                        $node($x, $y, $a),
                        $node($x, $y, $b),
                        $cost
                    );
                }

                if ($x + 1 < $n) {
                    $this->addEdge(
                        $graph,
                        $node($x, $y, 1),
                        $node($x + 1, $y, 3),
                        1
                    );
                }

                if ($y + 1 < $n) {
                    $this->addEdge(
                        $graph,
                        $node($x, $y, 2),
                        $node($x, $y + 1, 0),
                        1
                    );
                }
            }
        }

        $mid = intdiv($n, 2);

        $starts = [
            $node($mid, 0, 0),
            $node($n - 1, $mid, 1),
            $node($mid, $n - 1, 2),
            $node(0, $mid, 3),
        ];

        $result = [];

        foreach (self::SHAPES as $shape => [$a, $b]) {
            $result[$shape] = $this->dijkstra(
                $graph,
                $starts[$a],
                $starts[$b]
            );
        }

        return $result;
    }


    public function solve(): string
    {
        $this->parse();
        $this->calculateInitialDistances();

        for ($level = 1; $level <= 9; $level++) {
            $newDistances = [];

            foreach ($this->rooms as $name => $room) {
                $newDistances[$name] =
                    $this->calculateRecursiveDistances(
                        $room['recursive']
                    );
            }

            $this->distances = $newDistances;
        }

        $answer = $this->distances[$this->startRoom]['-'];

        return "Solution: $answer" . PHP_EOL;
    }
}

$solver = new Day12();

echo $solver->solve();