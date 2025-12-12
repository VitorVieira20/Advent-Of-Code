<?php

class Day12
{
    private string $input = __DIR__ . '/input.txt';
    private array $presentSizes = [];
    private array $regions = [];

    private function parse(string $inputFile)
    {
        $content = file_get_contents($inputFile);
        
        $content = str_replace(["\r\n", "\r"], "\n", $content);
        
        $parts = explode("\n\n", trim($content));

        $regionsBlock = array_pop($parts);
        $presentsBlocks = $parts;

        $this->presentSizes = [];
        foreach ($presentsBlocks as $block) {
            $lines = explode("\n", $block);
            
            $idLine = array_shift($lines);
            $id = (int) rtrim($idLine, ":");

            $size = 0;
            foreach ($lines as $line) {
                $size += substr_count($line, '#');
            }
            $this->presentSizes[$id] = $size;
        }

        $this->regions = [];
        $regionLines = explode("\n", trim($regionsBlock));

        foreach ($regionLines as $line) {
            if (empty(trim($line))) continue;

            [$dims, $countsStr] = explode(": ", $line);

            [$r, $c] = array_map('intval', explode("x", $dims));
            
            $counts = array_map('intval', explode(" ", $countsStr));

            $this->regions[] = [
                'gridSize' => $r * $c,
                'counts' => $counts
            ];
        }
    }


    public function solvePart1(): string
    {
        $this->parse($this->input);

        $ans = 0;

        foreach ($this->regions as $region) {
            $totalGridSize = $region['gridSize'];
            $counts = $region['counts'];
            
            $totalPresentSize = 0;
            foreach ($counts as $idx => $count) {
                if (isset($this->presentSizes[$idx])) {
                    $totalPresentSize += $count * $this->presentSizes[$idx];
                }
            }

            if ($totalPresentSize * 1.3 < $totalGridSize) {
                $ans++;
            }
        }

        return "Part 1: $ans";
    }
}

$solver = new Day12();
echo $solver->solvePart1() . PHP_EOL;