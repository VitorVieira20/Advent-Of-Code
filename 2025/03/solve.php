<?php


class Day03
{
    private string $input = __DIR__ . '/input.txt';

    private array $banks;

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES);
        $this->banks = [];

        foreach ($lines as $line) {
            $this->banks[] = str_split($line);
        }
    }


    private function maxJoltage(int $lights)
    {
        $totalSum = 0;
        foreach ($this->banks as $bank) {
            $stack = [];

            $remaining = count($bank);

            foreach ($bank as $digit) {
                $digit = (int) $digit;

                while (!empty($stack) && end($stack) < $digit && (count($stack) - 1 + $remaining) >= $lights) {
                    array_pop($stack);
                }

                if (count($stack) < $lights) {
                    $stack[] = $digit;
                }

                $remaining--;
            }

            $num = implode('', $stack);
            $totalSum += (int) $num;
        }

        return $totalSum;
    }


    public function solvePart1(): string
    {
        $this->parse($this->input);

        $sum = $this->maxJoltage(2);

        return "Part 1: $sum";
    }

    
    public function solvePart2(): string
    {
        $this->parse($this->input);

        $sum = $this->maxJoltage(12);

        return "Part 2: $sum";
    }

}

$solver = new Day03();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;