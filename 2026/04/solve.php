<?php

class Day04
{
    private string $input = __DIR__ . '/input.txt';

    private function getMinimumInstructions(string $barcode): int
    {
        $length = strlen($barcode);

        for ($size = 1; $size <= $length; $size++) {

            $pattern = [];

            $valid = true;

            for ($i = 0; $i < $length; $i++) {

                $color = $barcode[$i];

                if ($color === '?') {
                    continue;
                }

                $index = $i % $size;

                if (
                    isset($pattern[$index]) &&
                    $pattern[$index] !== $color
                ) {
                    $valid = false;
                    break;
                }

                $pattern[$index] = $color;
            }

            if ($valid) {
                return $size;
            }
        }

        return $length;
    }

    public function solvePart1(): string
    {
        $lines = file(
            $this->input,
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        $total = 0;

        foreach ($lines as $barcode) {
            $total += $this->getMinimumInstructions($barcode);
        }

        return "Part 1: $total";
    }

    
    public function solvePart2(): string
    {
        $barcode = file_get_contents($this->input);

        $barcode = str_replace(["\r", "\n"], '', $barcode);

        $total = $this->getMinimumInstructions($barcode);

        return "Part 2: $total";
    }

}

$solver = new Day04();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;