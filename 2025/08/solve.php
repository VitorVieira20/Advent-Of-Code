<?php

class Day08
{
    private string $input = __DIR__ . '/input.txt';
    private array $points = [];

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $this->points = [];

        foreach ($lines as $line) {
            $coords = explode(',', trim($line));
            if (count($coords) === 3) {
                $this->points[] = array_map('intval', $coords);
            }
        }
    }


    public function solvePart1(): string
    {
        $this->parse($this->input);
        
        $pointsCount = count($this->points);
        $closestEdges = [];
        $maxBufferSize = 10000;
        $currentMaxDist = PHP_FLOAT_MAX;
        
        for ($i = 0; $i < $pointsCount; $i++) {
            for ($j = $i + 1; $j < $pointsCount; $j++) {
                
                $p1 = $this->points[$i];
                $p2 = $this->points[$j];
                
                $distSq = ($p1[0] - $p2[0]) ** 2 + 
                          ($p1[1] - $p2[1]) ** 2 + 
                          ($p1[2] - $p2[2]) ** 2;

                if (count($closestEdges) >= 1000 && $distSq >= $currentMaxDist) {
                    continue;
                }

                $closestEdges[] = ['a' => $i, 'b' => $j, 'dist' => $distSq];

                if (count($closestEdges) > $maxBufferSize) {
                    usort($closestEdges, fn($a, $b) => $a['dist'] <=> $b['dist']);
                    $closestEdges = array_slice($closestEdges, 0, 1000);
                    $currentMaxDist = $closestEdges[999]['dist'];
                }
            }
        }

        usort($closestEdges, fn($a, $b) => $a['dist'] <=> $b['dist']);
        $closestEdges = array_slice($closestEdges, 0, 1000);

        $parent = range(0, $pointsCount - 1);
        $size = array_fill(0, $pointsCount, 1);

        $find = function($i) use (&$parent) {
            $path = [];
            while ($i !== $parent[$i]) {
                $path[] = $i;
                $i = $parent[$i];
            }
            foreach ($path as $node) $parent[$node] = $i;
            return $i;
        };

        foreach ($closestEdges as $edge) {
            $rootA = $find($edge['a']);
            $rootB = $find($edge['b']);

            if ($rootA !== $rootB) {
                $parent[$rootB] = $rootA;
                $size[$rootA] += $size[$rootB];
            }
        }

        $finalSizes = [];
        for ($i = 0; $i < $pointsCount; $i++) {
            if ($parent[$i] === $i) {
                $finalSizes[] = $size[$i];
            }
        }

        rsort($finalSizes);

        $result = 1;
        $limit = min(3, count($finalSizes));
        for ($k = 0; $k < $limit; $k++) {
            $result *= $finalSizes[$k];
        }

        return "Part 1: $result";
    }

    public function solvePart2(): string
    {
        ini_set('memory_limit', '1024M'); 
        
        $this->parse($this->input);
        $pointsCount = count($this->points);
        $edges = [];

        for ($i = 0; $i < $pointsCount; $i++) {
            for ($j = $i + 1; $j < $pointsCount; $j++) {
                $p1 = $this->points[$i];
                $p2 = $this->points[$j];
                
                $distSq = ($p1[0] - $p2[0]) ** 2 + 
                          ($p1[1] - $p2[1]) ** 2 + 
                          ($p1[2] - $p2[2]) ** 2;
                
                $edges[] = [$distSq, $i, $j];
            }
        }

        usort($edges, fn($a, $b) => $a[0] <=> $b[0]);

        $parent = range(0, $pointsCount - 1);
        $numComponents = $pointsCount;

        $find = function($i) use (&$parent) {
            $path = [];
            while ($i !== $parent[$i]) {
                $path[] = $i;
                $i = $parent[$i];
            }
            foreach ($path as $node) $parent[$node] = $i;
            return $i;
        };

        foreach ($edges as $edge) {
            $u = $edge[1];
            $v = $edge[2];

            $rootU = $find($u);
            $rootV = $find($v);

            if ($rootU !== $rootV) {
                $parent[$rootU] = $rootV;
                $numComponents--;

                if ($numComponents === 1) {
                    $x1 = $this->points[$u][0];
                    $x2 = $this->points[$v][0];
                    $result = $x1 * $x2;
                    
                    return "Part 2: $result";
                }
            }
        }

        return "Part 2: Erro - não foi possível conectar tudo.";
    }
}

$solver = new Day08();
echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;