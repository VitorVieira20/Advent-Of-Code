<?php


class Day06
{
    private string $input = __DIR__ . '/input.txt';

    private array $problems;

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES);
        $this->problems = [];

        $operations = array_pop($lines);

        foreach ($lines as $line) {
            preg_match_all('/\d+/', $line, $matches);

            for ($i = 0; $i < count($matches[0]); $i++) {
                $this->problems[$i]['numbers'][] = (int) $matches[0][$i];
            }
        }

        preg_match_all('/[\+\-\*\/]/', $operations, $ops);

        foreach ($ops[0] as $col => $op) {
            $this->problems[$col]['operation'] = $op;
        }
    }


    private function performOperation(array $numbers, string $operation)
    {
        $total = 0;

        if ($operation === "+") {
            for ($i = 0; $i < count($numbers); $i++) {
                $total += $numbers[$i];
            }
        } else {
            $total = $numbers[0];
            for ($i = 1; $i < count($numbers); $i++) {
                $total *= $numbers[$i];
            }
        }

        return $total;
    }


    public function solvePart1(): string
    {
        $this->parse($this->input);

        $sum = 0;

        foreach ($this->problems as $problem) {
            $numbers = $problem['numbers'];
            $operation = $problem['operation'];

            $sum += $this->performOperation($numbers, $operation);
        }

        return "Part 1: $sum";
    }


    public function solvePart2(): string
    {
        $lines = file($this->input, FILE_IGNORE_NEW_LINES);

        $maxLength = max(array_map('strlen', $lines));
        foreach ($lines as &$line) {
            $line = str_pad($line, $maxLength, " ");
        }
        unset($line);

        $cols = [];
        $rowCount = count($lines);
        
        for ($x = 0; $x < $maxLength; $x++) {
            $colString = "";
            for ($y = 0; $y < $rowCount; $y++) {
                $colString .= $lines[$y][$x];
            }
            $cols[] = $colString;
        }

        $groups = [];
        $currentGroup = [];

        foreach ($cols as $col) {
            if (trim($col) === '') {
                if (!empty($currentGroup)) {
                    $groups[] = $currentGroup;
                    $currentGroup = [];
                }
            } else {
                $currentGroup[] = $col;
            }
        }
        if (!empty($currentGroup)) {
            $groups[] = $currentGroup;
        }

        $total = 0;

        foreach ($groups as $group) {
            $numbers = [];
            $operator = '+';

            foreach ($group as $colStr) {                
                $digitPart = substr($colStr, 0, -1);
                $opChar = substr($colStr, -1);

                $number = (int)str_replace(' ', '', $digitPart);
                $numbers[] = $number;

                if (trim($opChar) !== '') {
                    $operator = $opChar;
                }
            }

            $total += $this->performOperation($numbers, $operator);
        }

        return "Part 2: $total";
    }
}

$solver = new Day06();

echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;