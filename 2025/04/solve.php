<?php


class Day04
{
    private string $input = __DIR__ . '/input.txt';

    private array $grid;
    private const DIRS = [[-1, -1], [-1, 0], [-1, 1], [0, -1], [0, 1], [1, -1], [1, 0], [1, 1]];

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES);
        $this->grid = [];

        for ($r = 0; $r < count($lines); $r++) {
            $this->grid[] = str_split($lines[$r]);
        }
    }

    private function canAccess(int $r, int $c)
    {
        if ($this->grid[$r][$c] !== "@") return false;

        $count = 0;

        foreach (self::DIRS as [$dr, $dc]) {
            $nr = $r + $dr;
            $nc = $c + $dc;

            if (isset($this->grid[$nr][$nc]) && $this->grid[$nr][$nc] === "@")
                $count++;
        }

        return $count < 4;
    }


    private function removeRolls()
    {
        $count = 0;
        $newGrid = [];

        for ($r = 0; $r < count($this->grid); $r++) {
            for ($c = 0; $c < count($this->grid[$r]); $c++) {
                if ($this->canAccess($r, $c)) {
                    $newGrid[$r][$c] = '.';
                    $count++;
                    continue;
                } else {
                    $newGrid[$r][$c] = $this->grid[$r][$c];
                }
            }
        }

        $this->grid = $newGrid;

        return $count;
    }

    public function solvePart1(): string
    {
        $this->parse($this->input);

        $count = $this->removeRolls();

        return "Part 1: $count";
    }


    public function solvePart2(): string
    {
        $this->parse($this->input);

        $sum = 0;

        while (($removed = $this->removeRolls()) > 0) {
            $sum += $removed;
        }

        return "Part 2: $sum";
    }

}

$solver = new Day04();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;