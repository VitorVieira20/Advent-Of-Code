<?php


class Day01
{
    private string $input = __DIR__ . '/input.txt';

    private array $counts;

    private function parse(string $inputFile, bool $isPart1)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $array = [];

        foreach ($lines as $id) {
            if (!isset($array[$id])) $array[$id] = 1;
            else $array[$id] += 1;
        }

        $isPart1 ? arsort($array) : asort($array);

        $this->counts = $array;
    }

    public function solvePart1(): string
    {
        $this->parse($this->input, true);

        $ids = array_slice(array_keys($this->counts), 0, 3);

        $total = array_product($ids);

        return "Part 1: $total";
    }

    public function solvePart2(): string
    {
        $this->parse($this->input, false);

        $ids = array_slice(array_keys($this->counts), 0, 3);
        
        $total = array_product($ids);

        return "Part 2: $total";
    }
}

$solver = new Day01();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;