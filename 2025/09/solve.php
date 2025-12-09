<?php

class Day09
{
    private string $input = __DIR__ . '/input.txt';
    private array $tiles = [];

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $this->tiles = [];

        foreach ($lines as $line) {
            [$x, $y] = explode(",", $line);
            $this->tiles[] = ['x' => (int) $x, 'y' => (int) $y];
        }
    }


    public function solvePart1(): string
    {
        $this->parse($this->input);
        $max = PHP_INT_MIN;
        $count = count($this->tiles);
        
        for ($i = 0; $i < $count - 1; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $area = (abs($this->tiles[$j]['x'] - $this->tiles[$i]['x']) + 1) * 
                        (abs($this->tiles[$j]['y'] - $this->tiles[$i]['y']) + 1);
                $max = max($max, $area);
            }
        }
        return "Part 1: $max";
    }

    
    public function solvePart2(): string
    {
        $this->parse($this->input);

        $uniqueX = array_values(array_unique(array_column($this->tiles, 'x')));
        $uniqueY = array_values(array_unique(array_column($this->tiles, 'y')));
        sort($uniqueX);
        sort($uniqueY);

        $mapX = array_flip($uniqueX);
        $mapY = array_flip($uniqueY);

        $width = count($uniqueX) * 2 + 3;
        $height = count($uniqueY) * 2 + 3;

        $grid = array_fill(0, $height, array_fill(0, $width, 0));

        $count = count($this->tiles);
        for ($i = 0; $i < $count; $i++) {
            $p1 = $this->tiles[$i];
            $p2 = $this->tiles[($i + 1) % $count];

            $x1 = $mapX[$p1['x']] * 2 + 1;
            $y1 = $mapY[$p1['y']] * 2 + 1;
            $x2 = $mapX[$p2['x']] * 2 + 1;
            $y2 = $mapY[$p2['y']] * 2 + 1;

            if ($x1 === $x2) {
                for ($y = min($y1, $y2); $y <= max($y1, $y2); $y++) $grid[$y][$x1] = 1;
            } else {
                for ($x = min($x1, $x2); $x <= max($x1, $x2); $x++) $grid[$y1][$x] = 1;
            }
        }

        $queue = [[0, 0]];
        $grid[0][0] = -1;

        while (!empty($queue)) {
            [$cx, $cy] = array_pop($queue);
            foreach ([[0,1], [0,-1], [1,0], [-1,0]] as $dir) {
                $nx = $cx + $dir[0];
                $ny = $cy + $dir[1];
                if ($nx >= 0 && $nx < $width && $ny >= 0 && $ny < $height) {
                    if ($grid[$ny][$nx] === 0) {
                        $grid[$ny][$nx] = -1;
                        $queue[] = [$nx, $ny];
                    }
                }
            }
        }

        $prefixSum = array_fill(0, $height + 1, array_fill(0, $width + 1, 0));
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $val = ($grid[$y][$x] !== -1) ? 1 : 0;
                $prefixSum[$y+1][$x+1] = $val 
                                       + $prefixSum[$y][$x+1] 
                                       + $prefixSum[$y+1][$x] 
                                       - $prefixSum[$y][$x];
            }
        }

        $maxValidArea = 0;

        for ($i = 0; $i < $count - 1; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                
                $cx1 = $mapX[$this->tiles[$i]['x']] * 2 + 1;
                $cy1 = $mapY[$this->tiles[$i]['y']] * 2 + 1;
                $cx2 = $mapX[$this->tiles[$j]['x']] * 2 + 1;
                $cy2 = $mapY[$this->tiles[$j]['y']] * 2 + 1;

                $minCX = min($cx1, $cx2);
                $maxCX = max($cx1, $cx2);
                $minCY = min($cy1, $cy2);
                $maxCY = max($cy1, $cy2);

                $blocksWidth = $maxCX - $minCX + 1;
                $blocksHeight = $maxCY - $minCY + 1;
                $expectedBlocks = $blocksWidth * $blocksHeight;

                $actualBlocks = $prefixSum[$maxCY + 1][$maxCX + 1]
                              - $prefixSum[$minCY][$maxCX + 1]
                              - $prefixSum[$maxCY + 1][$minCX]
                              + $prefixSum[$minCY][$minCX];

                if ($actualBlocks === $expectedBlocks) {
                    $realArea = (abs($this->tiles[$i]['x'] - $this->tiles[$j]['x']) + 1) * 
                                (abs($this->tiles[$i]['y'] - $this->tiles[$j]['y']) + 1);
                    
                    if ($realArea > $maxValidArea) {
                        $maxValidArea = $realArea;
                    }
                }
            }
        }

        return "Part 2: $maxValidArea";
    }
}

$solver = new Day09();
echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;