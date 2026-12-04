<?php


class Day02
{
    private string $input = __DIR__ . '/input.txt';

    private array $program;

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $this->program = str_split($line);
        }
    }

    public function solvePart1(): string
    {
        $this->parse($this->input);

        $values = [
            'r' => 0, 
            'o' => 1, 
            'y' => 2, 
            'g' => 3, 
            'b' => 4, 
            'v' => 5, 
        ];

        $currentColor = 'r';
        $total = 0;

        foreach($this->program as $color) {
            $originColorValue = $values[$currentColor];
            $destinationColorValue = $values[$color];

            $sum = ($destinationColorValue - $originColorValue + 6) % 6;

            if ($sum === 0) {
                $sum = 6;
            }

            $total += $sum;

            $currentColor = $color;
        }

        return "Part 1: $total";
    }

   
    public function solvePart2(): string
    {
        $this->parse($this->input);

        $values = [
            'r' => 0,
            'o' => 1,
            'y' => 2,
            'g' => 3,
            'b' => 4,
            'v' => 5,
        ];

        $available = array_count_values($this->program);

        $currentColor = 'r';
        $total = 0;

        while (!empty($available)) {

            $bestColor = null;
            $bestDistance = -1;

            foreach ($available as $color => $count) {

                $distance = ($values[$color] - $values[$currentColor] + 6) % 6;

                if ($distance === 0) {
                    $distance = 6;
                }

                if ($distance > $bestDistance) {
                    $bestDistance = $distance;
                    $bestColor = $color;
                }
            }

            $total += $bestDistance;
            $currentColor = $bestColor;

            $available[$bestColor]--;

            if ($available[$bestColor] === 0) {
                unset($available[$bestColor]);
            }
        }

        return "Part 2: $total";
    }
}

$solver = new Day02();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;