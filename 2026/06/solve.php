
<?php

class Day06
{
    private string $input = __DIR__ . '/input.txt';

    private function parse(): array
    {
        $lines = file($this->input, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $graph = [];

        foreach ($lines as $line) {
            [$id, $connections] = explode('-', trim($line), 2);

            $id = (int) $id;

            $graph[$id] ??= [];

            foreach (explode(',', $connections) as $connection) {
                $connection = (int) $connection;

                $graph[$id][$connection] = true;
                $graph[$connection][$id] = true;
            }
        }

        return $graph;
    }


    private function bfs(array $graph, int $start): array
    {
        $distances = [$start => 0];

        $queue = new SplQueue();
        $queue->enqueue($start);

        while (!$queue->isEmpty()) {
            $current = $queue->dequeue();

            foreach ($graph[$current] as $neighbor => $_) {
                if (isset($distances[$neighbor])) {
                    continue;
                }

                $distances[$neighbor] = $distances[$current] + 1;

                $queue->enqueue($neighbor);
            }
        }

        return $distances;
    }


    private function buildGrid(array $graph): array
    {
        $numberOfLights = count($graph);

        $size = (int) sqrt($numberOfLights);

        if ($size * $size !== $numberOfLights) {
            throw new RuntimeException('The grid is not square.');
        }

        $corners = [];

        foreach ($graph as $id => $neighbors) {
            if (count($neighbors) === 2) {
                $corners[] = $id;
            }
        }

        if (count($corners) !== 4) {
            throw new RuntimeException('Expected exactly 4 corners.');
        }

        $cornerA = null;
        $cornerB = null;

        foreach ($corners as $corner) {
            $distances = $this->bfs($graph, $corner);

            foreach ($corners as $otherCorner) {
                if ($corner === $otherCorner) {
                    continue;
                }

                if (($distances[$otherCorner] ?? -1) === $size - 1) {
                    $cornerA = $corner;
                    $cornerB = $otherCorner;
                    break 2;
                }
            }
        }

        if ($cornerA === null || $cornerB === null) {
            throw new RuntimeException('Could not identify adjacent corners.');
        }

        $distA = $this->bfs($graph, $cornerA);
        $distB = $this->bfs($graph, $cornerB);

        $grid = [];

        foreach ($graph as $id => $neighbors) {
            $a = $distA[$id];
            $b = $distB[$id];

            $xNumerator = $a - $b + $size - 1;

            if ($xNumerator % 2 !== 0) {
                throw new RuntimeException('Invalid grid coordinates.');
            }

            $x = intdiv($xNumerator, 2);
            $y = $a - $x;

            if ($x < 0 || $x >= $size || $y < 0 || $y >= $size) {
                throw new RuntimeException('Coordinates outside the grid.');
            }

            if (isset($grid[$y][$x])) {
                throw new RuntimeException('Two lights occupy the same position.');
            }

            $grid[$y][$x] = $id;
        }

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if (!isset($grid[$y][$x])) {
                    throw new RuntimeException('Missing light in the grid.');
                }
            }
        }

        foreach ($graph as $id => $neighbors) {
            $position = null;

            foreach ($grid as $y => $row) {
                foreach ($row as $x => $lightId) {
                    if ($lightId === $id) {
                        $position = [$x, $y];
                        break 2;
                    }
                }
            }

            [$x, $y] = $position;

            foreach ($neighbors as $neighbor => $_) {
                $found = false;

                foreach ($grid as $ny => $row) {
                    foreach ($row as $nx => $lightId) {
                        if ($lightId === $neighbor) {
                            if (abs($x - $nx) + abs($y - $ny) !== 1) {
                                throw new RuntimeException(
                                    'Invalid connection in reconstructed grid.'
                                );
                            }

                            $found = true;
                            break 2;
                        }
                    }
                }

                if (!$found) {
                    throw new RuntimeException('Invalid neighbor.');
                }
            }
        }

        return $grid;
    }

    public function solvePart1(): string
    {
        $graph = $this->parse();

        $grid = $this->buildGrid($graph);

        $size = count($grid);

        if ($size % 2 === 0) {
            throw new RuntimeException(
                'An even-sized grid has no single central light.'
            );
        }

        $middle = intdiv($size, 2);

        $answer = $grid[$middle][$middle];

        return "Part 1: $answer";
    }



    public function solvePart2(): string
    {
        $graph = $this->parse();

        $grid = $this->buildGrid($graph);

        $positions = [];

        foreach ($grid as $y => $row) {
            foreach ($row as $x => $id) {
                $positions[$id] = [$x, $y];
            }
        }

        $targets = [
            1 => [47, 30],
            2 => [29, 59],
            3 => [56, 35],
        ];

        $transforms = [
            [[1,  0], [0,  1]],
            [[1,  0], [0, -1]],
            [[-1,  0], [0,  1]],
            [[-1,  0], [0, -1]],
            [[0,  1], [1,  0]],
            [[0,  1], [-1,  0]],
            [[0, -1], [1,  0]],
            [[0, -1], [-1,  0]],
        ];

        $correctTransform = null;
        $offsetX = 0;
        $offsetY = 0;

        foreach ($transforms as $transform) {

            [$x1, $y1] = $positions[1];

            $transformedX = $transform[0][0] * $x1 + $transform[0][1] * $y1;

            $transformedY = $transform[1][0] * $x1 + $transform[1][1] * $y1;

            $dx = $targets[1][0] - $transformedX;
            $dy = $targets[1][1] - $transformedY;

            $valid = true;

            foreach ($targets as $id => [$targetX, $targetY]) {

                [$x, $y] = $positions[$id];

                $newX = $transform[0][0] * $x + $transform[0][1] * $y + $dx;

                $newY = $transform[1][0] * $x + $transform[1][1] * $y + $dy;

                if ($newX !== $targetX || $newY !== $targetY) {
                    $valid = false;
                    break;
                }
            }

            if ($valid) {
                $correctTransform = $transform;
                $offsetX = $dx;
                $offsetY = $dy;
                break;
            }
        }

        if ($correctTransform === null) {
            throw new RuntimeException(
                'Could not determine the correct grid orientation.'
            );
        }

        if (!isset($positions[2026])) {
            throw new RuntimeException('Light 2026 not found.');
        }

        [$x, $y] = $positions[2026];

        $finalX = $correctTransform[0][0] * $x + $correctTransform[0][1] * $y + $offsetX;

        $finalY = $correctTransform[1][0] * $x + $correctTransform[1][1] * $y + $offsetY;

        return "Part 2: $finalX,$finalY";
    }
}

$solver = new Day06();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;
