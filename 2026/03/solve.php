<?php


class Day03
{
    private string $input = __DIR__ . '/input.txt';

    private array $trees = [];
    private array $points = [];

    private function parse(string $inputFile): void
    {
        $this->trees = [];
        $this->points = [];

        $lines = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $y => $line) {
            for ($x = 0; $x < strlen($line); $x++) {
                if ($line[$x] === '#') {
                    $this->trees[$y][$x] = true;
                    $this->points[] = [$x, $y];
                }
            }
        }
    }

    
    public function solvePart1(): string
    {
        $this->parse($this->input);

        $total = 0;

        foreach ($this->trees as $y => $row) {

            $xs = array_keys($row);
            sort($xs);

            for ($i = 0; $i < count($xs); $i++) {

                for ($j = $i + 1; $j < count($xs); $j++) {

                    $left = $xs[$i];
                    $right = $xs[$j];

                    $side = $right - $left;

                    $bottom = $y + $side;

                    if (
                        isset($this->trees[$bottom][$left]) &&
                        isset($this->trees[$bottom][$right])
                    ) {
                        $total++;
                    }
                }
            }
        }

        return "Part 1: $total";
    }

   
    
    public function solvePart2(): string
    {
        $this->parse($this->input);

        $squares = [];

        $count = count($this->points);

        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {

                [$x1, $y1] = $this->points[$i];
                [$x2, $y2] = $this->points[$j];

                $dx = $x2 - $x1;
                $dy = $y2 - $y1;

                $rotations = [
                    [-$dy, $dx],
                    [$dy, -$dx]
                ];

                foreach ($rotations as [$rx, $ry]) {

                    $x3 = $x2 + $rx;
                    $y3 = $y2 + $ry;

                    $x4 = $x1 + $rx;
                    $y4 = $y1 + $ry;

                    if (
                        isset($this->trees[$y3][$x3]) &&
                        isset($this->trees[$y4][$x4])
                    ) {

                        $vertices = [
                            "$x1,$y1",
                            "$x2,$y2",
                            "$x3,$y3",
                            "$x4,$y4"
                        ];

                        sort($vertices);

                        $key = implode('|', $vertices);

                        $squares[$key] = true;
                    }
                }
            }
        }

        return "Part 2: " . count($squares);
    }

}

$solver = new Day03();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;