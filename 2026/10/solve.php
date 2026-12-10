
<?php

class Day10
{
    private string $input = __DIR__ . '/input.txt';

    private const INF = 1000000000;

    private function parse(): array
    {
        $content = file_get_contents($this->input);

        if ($content === false) {
            throw new RuntimeException('Não foi possível ler o input.');
        }

        $blocks = preg_split('/(?:\r?\n)[ \t]*(?:\r?\n)+/',  trim($content));

        $regions = [];

        foreach ($blocks as $block) {

            $lines = preg_split('/\R/', trim($block));

            if (empty($lines)) {
                continue;
            }

            $height = count($lines);
            $width = strlen($lines[0]);

            $grid = [];
            $robots = [];
            $shelters = [];

            foreach ($lines as $row => $line) {

                if (strlen($line) !== $width) {
                    throw new RuntimeException('Grelha irregular na linha ' . $row);
                }

                for ($col = 0; $col < $width; $col++) {

                    $value = $line[$col];
                    $position = $row * $width + $col;

                    if ($value === '@') {
                        $robots[] = $position;
                        $grid[] = '.';
                    } elseif ($value === 'S') {
                        $shelters[] = $position;
                        $grid[] = 'S';
                    } elseif ($value === '#' || $value === '.') {
                        $grid[] = $value;
                    } else {
                        throw new RuntimeException("Carácter inválido: $value");
                    }
                }
            }

            if (count($robots) === 0) {
                throw new RuntimeException('Região sem robots.');
            }

            if (count($robots) !== count($shelters)) {
                throw new RuntimeException('Número de robots e shelters diferente.');
            }

            sort($robots, SORT_NUMERIC);
            sort($shelters, SORT_NUMERIC);

            $regions[] = [
                'grid' => $grid,
                'robots' => $robots,
                'shelters' => $shelters,
                'width' => $width,
                'height' => $height,
            ];
        }

        return $regions;
    }


    private function getNeighbours(int $position, int $width, int $height): array {

        $row = intdiv($position, $width);
        $col = $position % $width;

        $neighbours = [];

        if ($row > 0) {
            $neighbours[] = $position - $width;
        }

        if ($row < $height - 1) {
            $neighbours[] = $position + $width;
        }

        if ($col > 0) {
            $neighbours[] = $position - 1;
        }

        if ($col < $width - 1) {
            $neighbours[] = $position + 1;
        }

        return $neighbours;
    }

    private function bfs(array $region, int $start): array
    {
        $grid = $region['grid'];
        $width = $region['width'];
        $height = $region['height'];

        $distances = array_fill(0, count($grid), -1);

        $queue = new SplQueue();

        $distances[$start] = 0;
        $queue->enqueue($start);

        while (!$queue->isEmpty()) {

            $position = $queue->dequeue();

            foreach ($this->getNeighbours($position, $width, $height) as $next) {

                if ($grid[$next] === '#') {
                    continue;
                }

                if ($distances[$next] !== -1) {
                    continue;
                }

                $distances[$next] = $distances[$position] + 1;

                $queue->enqueue($next);
            }
        }

        return $distances;
    }

     
    private function buildCostMatrix(array $region): array
    {
        $costs = [];

        foreach ($region['robots'] as $robot) {

            $distances = $this->bfs($region, $robot);

            $row = [];

            foreach ($region['shelters'] as $shelter) {

                $distance = $distances[$shelter];

                $row[] = $distance === -1
                    ? self::INF
                    : $distance;
            }

            $costs[] = $row;
        }

        return $costs;
    }


    private function hungarian(array $costs): int
    {
        if (empty($costs)) {
            throw new RuntimeException('Matriz de custos vazia.');
        }

        $n = count($costs);
        $m = count($costs[0]);

        if ($m === 0 || $n > $m) {
            throw new RuntimeException('Matriz de custos inválida.');
        }

        foreach ($costs as $row) {
            if (count($row) !== $m) {
                throw new RuntimeException('Matriz irregular.');
            }
        }

        $inf = self::INF;

        $u = array_fill(0, $n + 1, 0);
        $v = array_fill(0, $m + 1, 0);
        $p = array_fill(0, $m + 1, 0);
        $way = array_fill(0, $m + 1, 0);

        for ($i = 1; $i <= $n; $i++) {

            $p[0] = $i;

            $j0 = 0;

            $minv = array_fill(0, $m + 1, $inf);
            $used = array_fill(0, $m + 1, false);

            do {

                $used[$j0] = true;

                $i0 = $p[$j0];

                $delta = $inf;
                $j1 = 0;

                for ($j = 1; $j <= $m; $j++) {

                    if ($used[$j]) {
                        continue;
                    }

                    $cur =
                        $costs[$i0 - 1][$j - 1]
                        - $u[$i0]
                        - $v[$j];

                    if ($cur < $minv[$j]) {
                        $minv[$j] = $cur;
                        $way[$j] = $j0;
                    }

                    if ($minv[$j] < $delta) {
                        $delta = $minv[$j];
                        $j1 = $j;
                    }
                }

                if ($delta >= $inf) {
                    throw new RuntimeException('Não existe atribuição possível.');
                }

                for ($j = 0; $j <= $m; $j++) {

                    if ($used[$j]) {
                        $u[$p[$j]] += $delta;
                        $v[$j] -= $delta;
                    } else {
                        $minv[$j] -= $delta;
                    }
                }

                $j0 = $j1;

            } while ($p[$j0] !== 0);

            do {

                $j1 = $way[$j0];

                $p[$j0] = $p[$j1];

                $j0 = $j1;

            } while ($j0 !== 0);
        }

        $total = 0;

        for ($j = 1; $j <= $m; $j++) {

            if ($p[$j] === 0) {
                continue;
            }

            $cost = $costs[$p[$j] - 1][$j - 1];

            if ($cost >= $inf) {
                throw new RuntimeException('Robot sem caminho para shelter.');
            }

            $total += $cost;
        }

        return $total;
    }

    private function solveRegionPart1(array $region): int
    {
        return $this->hungarian(
            $this->buildCostMatrix($region)
        );
    }


    private function moveRobots(array $positions, array $moves, int $direction): array {

        $count = count($positions);

        $next = [];

        for ($i = 0; $i < $count; $i++) {
            $next[$i] = $moves[$positions[$i]][$direction];
        }

        do {

            $changed = false;

            for ($i = 0; $i < $count; $i++) {

                if ($next[$i] === $positions[$i]) {
                    continue;
                }

                for ($j = 0; $j < $count; $j++) {

                    if ($i === $j) {
                        continue;
                    }

                    if ($next[$j] === $positions[$j] && $next[$i] === $positions[$j]) {
                        $next[$i] = $positions[$i];
                        $changed = true;
                        break;
                    }
                }
            }

        } while ($changed);

        sort($next, SORT_NUMERIC);

        return $next;
    }

    private function stateKey(array $positions): string
    {
        return pack('V*', ...$positions);
    }

    private function canMatchWithin(array $positions, array $shelterDistances, int $maxDistance): bool {

        $robotCount = count($positions);
        $shelterCount = count($shelterDistances);

        $matched = array_fill(0, $shelterCount, -1);

        $augment = function (int $robot, array &$seen) use (
            &$augment,
            &$matched,
            $positions,
            $shelterDistances,
            $maxDistance,
            $shelterCount
        ): bool {

            for ($s = 0; $s < $shelterCount; $s++) {

                $distance = $shelterDistances[$s][$positions[$robot]];

                if ($distance < 0 || $distance > $maxDistance || $seen[$s]) {
                    continue;
                }

                $seen[$s] = true;

                if ($matched[$s] === -1 || $augment($matched[$s], $seen)) {
                    $matched[$s] = $robot;
                    return true;
                }
            }

            return false;
        };

        for ($robot = 0; $robot < $robotCount; $robot++) {

            $seen = array_fill(0, $shelterCount, false);

            if (!$augment($robot, $seen)) {
                return false;
            }
        }

        return true;
    }

    
    private function distancesFrom(int $start, array $grid, int $width, int $height): array {
        $dist = [$start => 0];
        $queue = new SplQueue();
        $queue->enqueue($start);

        $directions = [
            [1, 0],
            [-1, 0],
            [0, -1],
            [0, 1],
        ];

        while (!$queue->isEmpty()) {
            $p = $queue->dequeue();

            $x = $p % $width;
            $y = intdiv($p, $width);

            foreach ($directions as [$dx, $dy]) {
                $nx = $x + $dx;
                $ny = $y + $dy;

                if ($nx < 0 || $nx >= $width || $ny < 0 || $ny >= $height) {
                    continue;
                }

                $next = $ny * $width + $nx;

                if ($grid[$next] === '#' || isset($dist[$next])) {
                    continue;
                }

                $dist[$next] = $dist[$p] + 1;
                $queue->enqueue($next);
            }
        }

        return $dist;
    }


    private function solveRegionPart2(array $grid, int $width, int $height, array $robots, array $shelters): int {
        $shelterDistances = [];

        foreach ($shelters as $shelter) {
            $shelterDistances[] = $this->distancesFrom(
                $shelter,
                $grid,
                $width,
                $height
            );
        }

        $goals = [];
        $robotDistances = [];

        foreach ($robots as $robot) {
            $reachable = [];

            foreach ($shelterDistances as $i => $distances) {
                if (isset($distances[$robot])) {
                    $reachable[] = $i;
                }
            }

            if (count($reachable) !== 1) {
                throw new RuntimeException("Robot não tem exatamente um abrigo alcançável.");
            }

            $shelterIndex = $reachable[0];

            $goals[] = $shelters[$shelterIndex];
            $robotDistances[] = $shelterDistances[$shelterIndex];
        }

        $start = array_values($robots);
        $goals = array_values($goals);

        $heuristic = function (array $positions) use ($robotDistances): int {
            $h = 0;

            foreach ($positions as $i => $position) {
                if (!isset($robotDistances[$i][$position])) {
                    return PHP_INT_MAX;
                }

                $h = max($h, $robotDistances[$i][$position]);
            }

            return $h;
        };

        $directions = [
            [1, 0],
            [-1, 0],
            [0, -1],
            [0, 1],
        ];

        $queue = new SplPriorityQueue();
        $queue->setExtractFlags(SplPriorityQueue::EXTR_DATA);

        $startKey = implode(',', $start);
        $gScore = [$startKey => 0];

        $queue->insert(
            ['positions' => $start, 'g' => 0],
            -$heuristic($start)
        );

        while (!$queue->isEmpty()) {
            $current = $queue->extract();

            $positions = $current['positions'];
            $g = $current['g'];

            $key = implode(',', $positions);

            if (!isset($gScore[$key]) || $g > $gScore[$key]) {
                continue;
            }

            if ($positions === $goals) {
                return $g;
            }

            foreach ($directions as [$dx, $dy]) {
                $nextPositions = [];
                $moved = false;

                foreach ($positions as $position) {
                    $x = $position % $width;
                    $y = intdiv($position, $width);

                    $nx = $x + $dx;
                    $ny = $y + $dy;

                    if (
                        $nx >= 0 &&
                        $nx < $width &&
                        $ny >= 0 &&
                        $ny < $height
                    ) {
                        $next = $ny * $width + $nx;

                        if ($grid[$next] !== '#') {
                            $nextPositions[] = $next;
                            $moved = true;
                            continue;
                        }
                    }

                    $nextPositions[] = $position;
                }

                if (!$moved) {
                    continue;
                }

                $nextKey = implode(',', $nextPositions);
                $nextG = $g + 1;

                if (
                    isset($gScore[$nextKey]) &&
                    $gScore[$nextKey] <= $nextG
                ) {
                    continue;
                }

                $h = $heuristic($nextPositions);

                if ($h === PHP_INT_MAX) {
                    continue;
                }

                $gScore[$nextKey] = $nextG;

                $queue->insert(
                    [
                        'positions' => $nextPositions,
                        'g' => $nextG,
                    ],
                    -($nextG + $h)
                );
            }
        }

        throw new RuntimeException("Não foi encontrada uma solução.");
    }


    public function solvePart1(): string
    {
        $regions = $this->parse();

        $product = 1;

        foreach ($regions as $index => $region) {

            $result = $this->solveRegionPart1($region);

            $product *= $result;
        }

        return 'Part 1: ' . $product . PHP_EOL;
    }

    public function solvePart2(): string
    {
        $regions = $this->parse();

        $product = 1;

        foreach ($regions as $region) {

            $result = $this->solveRegionPart2(
                $region['grid'],
                $region['width'],
                $region['height'],
                $region['robots'],
                $region['shelters']
            );

            $product *= $result;
        }

        return 'Part 2: ' . $product . PHP_EOL;
    }
}

$solver = new Day10();

echo $solver->solvePart1();
echo $solver->solvePart2();