<?php


class Day07
{
    private string $input = __DIR__ . '/input.txt';

    private array $grid;
    private array $beams;

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES);
        $this->grid = [];
        $this->beams = [];

        for ($i = 0; $i < count($lines); $i++) {
            $this->grid[] = str_split($lines[$i]);
            for ($j = 0; $j < strlen($lines[$i]); $j++) {
                if ($lines[$i][$j] === 'S')
                    $this->beams["$i,$j"] = true;
            }
        }
    }


    public function solvePart1(): string
    {
        $this->parse($this->input);

        $splits = [];

        $count = 0;

        while (!empty($this->beams)) {
            $newBeams = [];

            foreach ($this->beams as $index => $_) {

                [$r, $c] = array_map('intval', explode(",", $index));

                while (isset($this->grid[$r + 1][$c]) && $this->grid[$r + 1][$c] !== '^') {
                    $r++;
                }

                if (!isset($this->grid[$r + 1][$c])) {
                    continue;
                }                

                $nr = $r + 1;

                $splits["$nr,$c"] = true;;

                if (isset($this->grid[$nr][$c - 1])) {
                    $newBeams["$nr," . ($c - 1)] = true;
                }

                if (isset($this->grid[$nr][$c + 1])) {
                    $newBeams["$nr," . ($c + 1)] = true;
                }
            }

            $this->beams = $newBeams;
            $count++;
        }

        $splits = count($splits);

        return "Part 1: $splits";
    }


    public function solvePart2(): string
    {
        $this->parse($this->input);

        $currentBeams = [];
        foreach ($this->beams as $key => $_) {
            $currentBeams[$key] = 1;
        }

        $totalTimelines = 0;

        while (!empty($currentBeams)) {
            $nextBeams = [];

            foreach ($currentBeams as $index => $count) {
                [$r, $c] = array_map('intval', explode(",", $index));

                while (isset($this->grid[$r + 1][$c]) && $this->grid[$r + 1][$c] !== '^') {
                    $r++;
                }

                if (!isset($this->grid[$r + 1][$c])) {
                    $totalTimelines += $count;
                    continue;
                }                

                $nr = $r + 1;

                if (isset($this->grid[$nr][$c - 1])) {
                    $key = "$nr," . ($c - 1);
                    if (!isset($nextBeams[$key])) {
                        $nextBeams[$key] = 0;
                    }
                    $nextBeams[$key] += $count;
                }

                if (isset($this->grid[$nr][$c + 1])) {
                    $key = "$nr," . ($c + 1);
                    if (!isset($nextBeams[$key])) {
                        $nextBeams[$key] = 0;
                    }
                    $nextBeams[$key] += $count;
                }
            }

            $currentBeams = $nextBeams;
        }

        return "Part 2: $totalTimelines";
    }
}

$solver = new Day07();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;