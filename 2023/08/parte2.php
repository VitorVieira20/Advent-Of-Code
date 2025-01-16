<?php

// Read the input file
$filePath = "08/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

// Get the sequence of steps (e.g., "LR")
$steps = $lines[0];

// Create the network of nodes
$network = [];
for ($i = 2; $i < count($lines); $i++) {
    [$pos, $targets] = explode(" = ", $lines[$i]);
    $targets = substr($targets, 1, -1); // Remove parentheses
    $network[$pos] = explode(", ", $targets);
}

// Filter nodes that end with "A"
$positions = array_filter(array_keys($network), fn($key) => str_ends_with($key, "A"));

// Function to calculate the GCD (greatest common divisor)
function gcd($a, $b) {
    while ($b != 0) {
        [$a, $b] = [$b, $a % $b];
    }
    return $a;
}

// Function to calculate the LCM (least common multiple)
function lcm($a, $b) {
    return ($a * $b) / gcd($a, $b);
}

// Process each starting node
$cycles = [];
foreach ($positions as $start) {
    $cycle = [];
    $current = $start;
    $currentSteps = $steps;
    $stepCount = 0;
    $firstZ = null;

    while (true) {
        // Walk to the next node that ends with "Z"
        while ($stepCount == 0 || !str_ends_with($current, "Z")) {
            $stepCount++;
            $direction = $currentSteps[0] === "L" ? 0 : 1;
            $current = $network[$current][$direction];
            $currentSteps = substr($currentSteps, 1) . $currentSteps[0]; // Rotate the sequence
        }

        $cycle[] = $stepCount;

        if ($firstZ === null) {
            $firstZ = $current; // Define the first node that ends with "Z"
            $stepCount = 0;
        } elseif ($current === $firstZ) {
            break; // Exit the loop if the cycle returns to the start
        }
    }

    $cycles[] = $cycle;
}

// Calculate the LCM of all cycles
$nums = array_map(fn($cycle) => $cycle[0], $cycles);
$lcmValue = array_reduce($nums, fn($carry, $num) => $carry === null ? $num : lcm($carry, $num));

echo $lcmValue . PHP_EOL;
