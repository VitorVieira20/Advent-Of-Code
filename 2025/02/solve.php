<?php


class Day02
{
    private string $input = __DIR__ . '/input.txt';

    private array $ranges;

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES);
        $this->ranges = [];

        $ranges = explode(",", $lines[0]);

        foreach ($ranges as $range) {
            [$start, $end] = explode("-", $range);
            $this->ranges[] = ['start' => (int) $start, 'end' => (int) $end];
        }
    }

    private function is_repeated($n)
    {
        $s = strval($n);
        $len = strlen($s);

        if ($len % 2 != 0) {
            return false;
        }

        $mid = $len / 2;
        $first = substr($s, 0, $mid);
        $second = substr($s, $mid);

        return $first === $second;
    }


    private function is_repeated_multiple($n)
    {
        $s = strval($n);
        $len = strlen($s);

        for ($i = 1; $i <= $len / 2; $i++) {
            if ($len % $i != 0)
                continue;
            $seq = substr($s, 0, $i);
            $times = $len / $i;
            if (str_repeat($seq, $times) === $s) {
                return true;
            }
        }
        return false;
    }

    public function solvePart1(): string
    {
        $this->parse($this->input);

        $sum = 0;

        foreach ($this->ranges as $range) {
            for ($i = $range['start']; $i <= $range['end']; $i++) {
                if ($this->is_repeated($i))
                    $sum += $i;
            }
        }

        return "Part 1: $sum";
    }

    public function solvePart2(): string
    {
        $this->parse($this->input);

        $sum = 0;

        foreach ($this->ranges as $range) {
            for ($i = $range['start']; $i <= $range['end']; $i++) {
                if ($this->is_repeated_multiple($i))
                    $sum += $i;
            }
        }

        return "Part 2: $sum";
    }
}

$solver = new Day02();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;