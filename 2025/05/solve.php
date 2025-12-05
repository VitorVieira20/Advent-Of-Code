<?php


class Day05
{
    private string $input = __DIR__ . '/input.txt';

    private array $ranges;
    private array $ingredients;

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES);
        $this->ranges = [];
        $this->ingredients = [];

        $parseIngredients = false;

        foreach ($lines as $line) {
            if (empty($line) && !$parseIngredients)
                $parseIngredients = true;

            if (!$parseIngredients) {
                $ranges = explode("-", trim($line));

                $this->ranges[] = ['min' => (int) $ranges[0], 'max' => (int) $ranges[1]];
            } else {
                $this->ingredients[] = (int) $line;
            }
        }
    }


    public function solvePart1(): string
    {
        $this->parse($this->input);

        $count = 0;

        foreach ($this->ingredients as $ingredient) {
            foreach ($this->ranges as $range) {
                if ($ingredient >= $range['min'] && $ingredient <= $range['max']) {
                    $count++;
                    break;
                }
            }
        }

        return "Part 1: $count";
    }


    public function solvePart2(): string
    {
        $this->parse($this->input);

        usort($this->ranges, fn($a, $b) => $a['min'] <=> $b['min']);

        $merged = [];
        $current = $this->ranges[0];

        for ($i = 1; $i < count($this->ranges); $i++) {
            $next = $this->ranges[$i];

            if ($next['min'] <= $current['max'] + 1) {
                $current['max'] = max($current['max'], $next['max']);
            } else {
                $merged[] = $current;
                $current = $next;
            }
        }

        $merged[] = $current;

        $sum = 0;
        foreach ($merged as $range) {
            $sum += $range['max'] - $range['min'] + 1;
        }

        return "Part 2: $sum";
    }
}

$solver = new Day05();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;