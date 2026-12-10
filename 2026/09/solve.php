
<?php

class Day09
{
    private string $input = __DIR__ . '/input.txt';

    private array $grid = [];

    private array $shapes = [
        '|' => ['N', 'S'],
        '-' => ['E', 'W'],
        'F' => ['S', 'E'],
        '7' => ['S', 'W'],
        'L' => ['N', 'E'],
        'J' => ['N', 'W'],
    ];

    private array $directions = [
        'N' => [-1, 0, 'S'],
        'S' => [1, 0, 'N'],
        'E' => [0, 1, 'W'],
        'W' => [0, -1, 'E'],
    ];

    private function parse(): void
    {
        $lines = file($this->input, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if ($lines === false || count($lines) < 3) {
            throw new RuntimeException('Input inválido.');
        }

        $this->grid = [];

        $width = strlen($lines[0]);

        foreach ($lines as $i => $line) {

            if (strlen($line) !== $width) {
                throw new RuntimeException('Grelha irregular.');
            }

            for ($j = 0; $j < $width; $j++) {

                $value = $line[$j];

                if ($value !== '#' && $value !== '.' && !isset($this->shapes[$value])) {
                    throw new RuntimeException("Carácter inválido: $value");
                }

                $this->grid[$i][$j] = [
                    'value' => $value,
                    'mul' => 1 + $i + ($j * 1000),
                ];
            }
        }
    }

    private function getPossibleShapes(int $i, int $j): array
    {
        $possible = [];

        foreach ($this->shapes as $shape => $connections) {

            $valid = true;

            foreach ($this->directions as $direction => [$di, $dj, $opposite]) {
                $ni = $i + $di;
                $nj = $j + $dj;

                $connects = in_array($direction, $connections, true);

                if (!isset($this->grid[$ni]) || !isset($this->grid[$ni][$nj])) {
                    if ($connects) {
                        $valid = false;
                        break;
                    }

                    continue;
                }

                $neighbor = $this->grid[$ni][$nj]['value'];

                if ($neighbor === '#') {
                    if ($connects) {
                        $valid = false;
                        break;
                    }

                    continue;
                }

                if ($neighbor === '.') {
                    continue;
                }

                $neighborConnects = in_array($opposite, $this->shapes[$neighbor],  true);

                if ($connects !== $neighborConnects) {
                    $valid = false;
                    break;
                }
            }

            if ($valid) {
                $possible[] = $shape;
            }
        }

        return $possible;
    }


    private function deduce(): void
    {
        do {
            $changes = 0;

            for ($i = 0; $i < count($this->grid); $i++) {
                for ($j = 0; $j < count($this->grid[$i]); $j++) {

                    if ($this->grid[$i][$j]['value'] !== '.') {
                        continue;
                    }

                    $possible = $this->getPossibleShapes($i, $j);

                    if (count($possible) === 0) {
                        throw new RuntimeException("Nenhuma forma possível em $i,$j");
                    }

                    if (count($possible) === 1) {
                        $this->grid[$i][$j]['value'] = $possible[0];
                        $changes++;
                    }
                }
            }

        } while ($changes > 0);
    }


    private function createDomains(): array
    {
        $domains = [];

        foreach ($this->grid as $i => $row) {
            foreach ($row as $j => $cell) {

                if ($cell['value'] === '#') {
                    continue;
                }

                if ($cell['value'] === '.') {
                    $domains[$i][$j] = array_keys($this->shapes);
                } else {
                    $domains[$i][$j] = [$cell['value']];
                }
            }
        }

        return $domains;
    }


    private function propagate(array &$domains): bool
    {
        $height = count($this->grid);
        $width = count($this->grid[0]);

        do {
            $changed = false;

            for ($i = 0; $i < $height; $i++) {
                for ($j = 0; $j < $width; $j++) {

                    if (!isset($domains[$i][$j])) {
                        continue;
                    }

                    $filtered = [];

                    foreach ($domains[$i][$j] as $shape) {

                        $valid = true;

                        foreach ($this->directions as $direction => [$di, $dj, $opposite]) {
                            $ni = $i + $di;
                            $nj = $j + $dj;

                            $connects = in_array($direction, $this->shapes[$shape], true);

                            if (!isset($domains[$ni]) || !isset($domains[$ni][$nj])) {
                                if ($connects) {
                                    $valid = false;
                                    break;
                                }

                                continue;
                            }

                            $hasSupport = false;

                            foreach ($domains[$ni][$nj] as $neighborShape) {

                                $neighborConnects = in_array($opposite, $this->shapes[$neighborShape], true);

                                if ($connects === $neighborConnects) {
                                    $hasSupport = true;
                                    break;
                                }
                            }

                            if (!$hasSupport) {
                                $valid = false;
                                break;
                            }
                        }

                        if ($valid) {
                            $filtered[] = $shape;
                        }
                    }

                    if (count($filtered) === 0) {
                        return false;
                    }

                    if (count($filtered) !== count($domains[$i][$j])) {
                        $domains[$i][$j] = $filtered;
                        $changed = true;
                    }
                }
            }

        } while ($changed);

        return $this->checkConnectivity($domains);
    }


    private function checkConnectivity(array $domains): bool
    {
        $possible = [];
        $forced = [];

        $totalCells = 0;

        foreach ($domains as $i => $row) {
            foreach ($row as $j => $shapes) {

                $id = "$i,$j";

                $possible[$id] = [];
                $forced[$id] = [];

                $totalCells++;
            }
        }

        foreach ($domains as $i => $row) {
            foreach ($row as $j => $shapes) {

                $id = "$i,$j";

                foreach (['E', 'S'] as $direction) {

                    [$di, $dj, $opposite] = $this->directions[$direction];

                    $ni = $i + $di;
                    $nj = $j + $dj;

                    if (!isset($domains[$ni][$nj])) {
                        continue;
                    }

                    $neighborId = "$ni,$nj";

                    $currentCanConnect = false;
                    $neighborCanConnect = false;

                    $currentMustConnect = true;
                    $neighborMustConnect = true;

                    foreach ($shapes as $shape) {

                        $connects = in_array($direction, $this->shapes[$shape], true);

                        if ($connects) {
                            $currentCanConnect = true;
                        } else {
                            $currentMustConnect = false;
                        }
                    }

                    foreach ($domains[$ni][$nj] as $shape) {

                        $connects = in_array($opposite, $this->shapes[$shape], true);

                        if ($connects) {
                            $neighborCanConnect = true;
                        } else {
                            $neighborMustConnect = false;
                        }
                    }

                    if ($currentCanConnect && $neighborCanConnect) {
                        $possible[$id][] = $neighborId;
                        $possible[$neighborId][] = $id;
                    }

                    if ($currentMustConnect || $neighborMustConnect) {
                        $forced[$id][] = $neighborId;
                        $forced[$neighborId][] = $id;
                    }
                }
            }
        }

        foreach ($possible as $id => $neighbors) {

            if (count($neighbors) < 2) {
                return false;
            }

            if (count($forced[$id]) > 2) {
                return false;
            }
        }

        $start = array_key_first($possible);

        if ($start === null) {
            return false;
        }

        $visited = [$start => true];
        $queue = [$start];

        while (!empty($queue)) {

            $current = array_pop($queue);

            foreach ($possible[$current] as $neighbor) {

                if (!isset($visited[$neighbor])) {
                    $visited[$neighbor] = true;
                    $queue[] = $neighbor;
                }
            }
        }

        if (count($visited) !== $totalCells) {
            return false;
        }

        $visited = [];

        foreach ($forced as $start => $neighbors) {

            if (isset($visited[$start])) {
                continue;
            }

            $component = [];
            $queue = [$start];

            $visited[$start] = true;

            while (!empty($queue)) {

                $current = array_pop($queue);

                $component[] = $current;

                foreach ($forced[$current] as $neighbor) {

                    if (!isset($visited[$neighbor])) {
                        $visited[$neighbor] = true;
                        $queue[] = $neighbor;
                    }
                }
            }

            $closed = true;

            foreach ($component as $cell) {

                if (count($forced[$cell]) !== 2) {
                    $closed = false;
                    break;
                }
            }

            if ($closed && count($component) < $totalCells) {
                return false;
            }
        }

        return true;
    }


    private function backtrack(array $domains): ?array
    {
        if (!$this->propagate($domains)) {
            return null;
        }

        $best = null;
        $bestCount = PHP_INT_MAX;

        foreach ($domains as $i => $row) {
            foreach ($row as $j => $shapes) {

                $count = count($shapes);

                if ($count > 1 && $count < $bestCount) {

                    $bestCount = $count;

                    $best = [$i, $j];
                }
            }
        }

        if ($best === null) {
            return $domains;
        }

        [$i, $j] = $best;

        foreach ($domains[$i][$j] as $shape) {

            $branch = $domains;

            $branch[$i][$j] = [$shape];

            $result = $this->backtrack($branch);

            if ($result !== null) {
                return $result;
            }
        }

        return null;
    }

    private function solveLoop(): void
    {
        $domains = $this->createDomains();

        $solution = $this->backtrack($domains);

        if ($solution === null) {
            throw new RuntimeException('Não foi possível encontrar um circuito válido.');
        }

        foreach ($solution as $i => $row) {
            foreach ($row as $j => $shapes) {

                if (count($shapes) !== 1) {
                    throw new RuntimeException("Solução incompleta em $i,$j");
                }

                $this->grid[$i][$j]['value'] = $shapes[0];
            }
        }
    }


    private function calculate(): int
    {
        $costs = [
            '|' => 2,
            '-' => 3,
            'F' => 5,
            '7' => 7,
            'L' => 11,
            'J' => 13,
        ];

        $total = 0;

        foreach ($this->grid as $row) {
            foreach ($row as $cell) {

                $value = $cell['value'];

                if ($value === '.' || $value === '#') {
                    continue;
                }

                $total += $costs[$value] * $cell['mul'];
            }
        }

        return $total;
    }


    public function solvePart1(): string
    {
        $this->parse();

        $this->deduce();

        return 'Part 1: ' . $this->calculate() . PHP_EOL;
    }


    public function solvePart2(): string
    {
        $this->parse();

        $this->solveLoop();

        return 'Part 2: ' . $this->calculate() . PHP_EOL;
    }
}

$solver = new Day09();

echo $solver->solvePart1();
echo $solver->solvePart2();