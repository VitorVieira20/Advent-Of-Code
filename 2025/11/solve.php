<?php

class Day10
{
    private string $input = __DIR__ . '/input.txt';
    private array $devices = [];
    private array $memo = [];

    private function parse(string $inputFile)
    {
        $lines = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $this->devices = [];

        foreach ($lines as $line) {
            [$node, $outputsStr] = explode(": ", $line);
            $this->devices[$node] = explode(" ", $outputsStr);
        }
    }


    private function countPathsBetween(string $start, string $end): int
    {
        $this->memo = [];
        return $this->dfs($start, $end);
    }

    
    private function dfs(string $current, string $target): int
    {
        if ($current === $target) {
            return 1;
        }

        if ($current === 'out') {
            return 0;
        }

        if (isset($this->memo[$current])) {
            return $this->memo[$current];
        }

        if (!isset($this->devices[$current])) {
            return 0;
        }

        $totalPaths = 0;
        foreach ($this->devices[$current] as $neighbor) {
            $totalPaths += $this->dfs($neighbor, $target);
        }

        return $this->memo[$current] = $totalPaths;
    }

    public function solvePart1(): string
    {
        $this->parse($this->input);

        $result = $this->countPathsBetween('you', 'out');

        return "Part 1: $result";
    }

    public function solvePart2(): string
    {
        $this->parse($this->input);

        $svrToDac = $this->countPathsBetween('svr', 'dac');
        $dacToFft = $this->countPathsBetween('dac', 'fft');
        $fftToOut = $this->countPathsBetween('fft', 'out');
        
        $totalScenario1 = $svrToDac * $dacToFft * $fftToOut;

        $svrToFft = $this->countPathsBetween('svr', 'fft');
        $fftToDac = $this->countPathsBetween('fft', 'dac');
        $dacToOut = $this->countPathsBetween('dac', 'out');

        $totalScenario2 = $svrToFft * $fftToDac * $dacToOut;

        $total = $totalScenario1 + $totalScenario2;

        return "Part 2: $total";
    }
}

$solver = new Day10();
echo $solver->solvePart1() . PHP_EOL;
echo $solver->solvePart2() . PHP_EOL;