<?php


class Day01
{
    private string $input = __DIR__ . '/input.txt';

    private array $instructions;

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES);

        $this->instructions = [];

        foreach ($lines as $line) {
            if (preg_match('/^([LR])(\d+)$/', $line, $matches)) {
                $this->instructions[] = [
                    'direction' => $matches[1],
                    'amount' => (int) $matches[2]
                ];
            }
        }
    }

    public function solvePart1(): string
    {
        $this->parse($this->input);

        $current = 50;
        $size = 100;
        $times = 0;

        foreach ($this->instructions as $instruction) {
            $amount = $instruction['amount'];

            if ($current === 0)
                $times++;

            if ($instruction['direction'] === 'L') {
                $current = ($current - $amount) % $size;

                if ($current < 0) {
                    $current += $size;
                }
            } else {
                $current = ($current + $amount) % $size;
            }
        }

        return "Part 1: $times";
    }

    public function solvePart2(): string
    {
        $this->parse($this->input);

        $current = 50;
        $size = 100;
        $times = 0;

        foreach ($this->instructions as $instruction) {
            $amount = $instruction['amount'];

            if ($instruction['direction'] === 'R') {
                $times += intdiv($current + $amount, $size);

                $current = ($current + $amount) % $size;
            } else { // Direção 'L'
                $distToZero = ($current === 0) ? $size : $current;

                if ($amount >= $distToZero) {
                    $times++;

                    $remaining = $amount - $distToZero;

                    $times += intdiv($remaining, $size);
                }

                $current = ($current - $amount) % $size;
                if ($current < 0) {
                    $current += $size;
                }
            }
        }

        return "Part 2: $times";
    }
}

$solver = new Day01();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;