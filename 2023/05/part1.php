<?php

$filePath = '05/input.txt';

if (!file_exists($filePath)) {
    throw new Exception("Erro: Arquivo não encontrado.");
}

// Read all file and split it bem \n\n
$contents = file_get_contents($filePath);
$sections = preg_split('/\n\s*\n/', trim($contents));

// Get seeds
$seedLine = array_shift($sections);
preg_match('/:(.*)$/', $seedLine, $matches);
$seeds = array_map('intval', preg_split('/\s+/', trim($matches[1])));


// Blocks processing
foreach ($sections as $block) {
    $ranges = [];
    $lines = explode("\n", trim($block));

    // Block ranges
    foreach (array_slice($lines, 1) as $line) {
        $ranges[] = array_map('intval', preg_split('/\s+/', trim($line)));
    }

    $newSeeds = [];

    // Seed processing
    foreach ($seeds as $x) {
        $transformed = false;

        // Aplly ranges
        foreach ($ranges as $range) {
            [$a, $b, $c] = $range;
            if ($b <= $x && $x < $b + $c) {
                $newSeeds[] = $x - $b + $a;
                $transformed = true;
                break;
            }
        }

        // If no range applied remain original value
        if (!$transformed) {
            $newSeeds[] = $x;
        }
    }

    // Go to next block
    $seeds = $newSeeds;
}

echo min($seeds) . PHP_EOL;
