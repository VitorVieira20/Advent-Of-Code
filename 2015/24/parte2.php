<?php

$filePath = "24/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;
$packages = [];

foreach ($lines as $line) {
    $total += (int)$line;
    $packages[] = (int)$line;
}

$targetWeight = $total / 4;

sort($packages);
function getQuantumEntanglement($group) {
    return array_product($group);
}

function findGroup($packages, $targetWeight, $currentGroup = [], $startIndex = 0, &$bestSolution = null) {
    if (array_sum($currentGroup) === $targetWeight) {
        // Verifica se essa solução é melhor
        if (is_null($bestSolution) || 
            count($currentGroup) < count($bestSolution) || 
            (count($currentGroup) === count($bestSolution) && getQuantumEntanglement($currentGroup) < getQuantumEntanglement($bestSolution))) {
            $bestSolution = $currentGroup;
        }
        return true;
    }

    for ($i = $startIndex; $i < count($packages); $i++) {
        $newGroup = array_merge($currentGroup, [$packages[$i]]);
        if (array_sum($newGroup) <= $targetWeight) {
            findGroup($packages, $targetWeight, $newGroup, $i + 1, $bestSolution);
        }
    }

    return false;
}

$bestSolution = null;
findGroup($packages, $targetWeight, [], 0, $bestSolution);

$quantumEntanglement = getQuantumEntanglement($bestSolution);
echo $quantumEntanglement . PHP_EOL;

