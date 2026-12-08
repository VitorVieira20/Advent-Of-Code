
<?php

class Day08
{
    private string $input = __DIR__ . '/input.txt';

    private string $seed = '';
    private int $start = 0;
    private int $length = 0;

    private function parse(): void
    {
        $lines = file($this->input, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if ($lines === false || count($lines) < 3) {
            throw new RuntimeException('Input inválido.');
        }

        $this->seed = explode(': ', $lines[0], 2)[1];
        $this->start = (int) explode(': ', $lines[1], 2)[1];
        $this->length = (int) explode(': ', $lines[2], 2)[1];
    }

    private function charAt(int $index): string
    {
        $seedLength = strlen($this->seed);

        if ($index < $seedLength) {
            return $this->seed[$index];
        }

        $position = $index - $seedLength;

        $low = 0;
        $high = 1;

        while (intdiv($high * ($high + 1), 2) <= $position) {
            $high *= 2;
        }

        while ($low + 1 < $high) {
            $mid = intdiv($low + $high, 2);
            $blockStart = intdiv($mid * ($mid + 1), 2);

            if ($blockStart <= $position) {
                $low = $mid;
            } else {
                $high = $mid;
            }
        }

        $k = $low;

        $blockStart = intdiv($k * ($k + 1), 2);
        $offset = $position - $blockStart;

        $sourceIndex = 2 * $k - $offset;

        return $this->charAt($sourceIndex);
    }

    private function getPassword(int $extraOffset = 0): string
    {
        $password = '';

        $firstIndex = $this->start + $extraOffset - 1;

        for ($i = 0; $i < $this->length; $i++) {
            $password .= $this->charAt($firstIndex + $i);
        }

        return $password;
    }

    public function solvePart1(): string
    {
        $this->parse();

        return 'Part 1: ' . $this->getPassword() . PHP_EOL;
    }

    public function solvePart2(): string
    {
        $this->parse();

        return 'Part 2: ' . $this->getPassword(100000000000000) . PHP_EOL;
    }
}

$solver = new Day08();

echo $solver->solvePart1();
echo $solver->solvePart2();