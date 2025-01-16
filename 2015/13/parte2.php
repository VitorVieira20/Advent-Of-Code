<?php

function readInput($filePath) {
    $lines = file($filePath, FILE_IGNORE_NEW_LINES);
    $happiness = [];

    $unique = [];
    foreach($lines as $line) {
        preg_match('/(\w+) would (\w+) (\d+) happiness units by sitting next to (\w+)/', $line, $matches);

        if (!in_array($matches[1], $unique)) {
            $unique[] = $matches[1];
        }

        if (!in_array($matches[4], $unique)) {
            $unique[] = $matches[4];
        }
    }

    $myLines = [];

    foreach ($unique as $person) {
        $myLines[] = "Vitor would gain 0 happiness units by sitting next to $person";
        $myLines[] = "$person would gain 0 happiness units by sitting next to Vitor";
    }
    
    foreach ($lines as $line) {
        preg_match('/(\w+) would (\w+) (\d+) happiness units by sitting next to (\w+)/', $line, $matches);
        
        $person1 = $matches[1];
        $change = ($matches[2] == 'gain') ? 1 : -1;
        $units = (int)$matches[3];
        $person2 = $matches[4];
        
        $happiness[$person1][$person2] = $change * $units;
    }

    foreach ($myLines as $line) {
        preg_match('/(\w+) would (\w+) (\d+) happiness units by sitting next to (\w+)/', $line, $matches);
        
        $person1 = $matches[1];
        $change = ($matches[2] == 'gain') ? 1 : -1;
        $units = (int)$matches[3];
        $person2 = $matches[4];
        
        $happiness[$person1][$person2] = $change * $units;
    }

    return $happiness;
}

function calculateHappiness($arrangement, $happiness) {
    $totalHappiness = 0;
    $numGuests = count($arrangement);
    
    for ($i = 0; $i < $numGuests; $i++) {
        $person1 = $arrangement[$i];
        $person2 = $arrangement[($i + 1) % $numGuests];
        $person3 = $arrangement[($i - 1 + $numGuests) % $numGuests];
        
        $totalHappiness += $happiness[$person1][$person2];
        $totalHappiness += $happiness[$person1][$person3];
    }

    return $totalHappiness;
}

function findOptimalSeating($happiness) {
    $guests = array_keys($happiness);
    $maxHappiness = PHP_INT_MIN;

    $arrangements = getPermutations($guests);

    foreach ($arrangements as $arrangement) {
        $totalHappiness = calculateHappiness($arrangement, $happiness);
        $maxHappiness = max($maxHappiness, $totalHappiness);
    }

    return $maxHappiness;
}

function getPermutations($array) {
    if (count($array) == 1) {
        return [$array];
    }

    $permutations = [];
    for ($i = 0; $i < count($array); $i++) {
        $remaining = $array;
        unset($remaining[$i]);
        $remaining = array_values($remaining);
        $subPermutations = getPermutations($remaining);
        
        foreach ($subPermutations as $subPermutation) {
            $permutations[] = array_merge([$array[$i]], $subPermutation);
        }
    }

    return $permutations;
}

$filePath = "13/input.txt";

$happiness = readInput($filePath);

$optimalHappiness = findOptimalSeating($happiness);

echo $optimalHappiness . PHP_EOL;