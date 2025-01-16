<?php

$filePath = "15/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$ingredients = [];

foreach ($lines as $index => $line) {
    [$ingredient, $properties] = explode(": ", $line);

    preg_match_all('/(-?\d+)/', $properties, $matches);

    $ingredients[$index] = [
        "name" => $ingredient,
        "capacity" => (int)$matches[0][0],
        "durability" => (int)$matches[0][1],
        "flavor" => (int)$matches[0][2],
        "texture" => (int)$matches[0][3],
        "calories" => (int)$matches[0][4]
    ];
}

$bestScore = PHP_INT_MIN;
$quantities = [];

function calculateBestScore($ingredients, $quantities, $remaining, &$bestScore, &$bestQuantities) {
    if (count($quantities) === count($ingredients) - 1) {
        $quantities[] = $remaining;
        $capacity = $durability = $flavor = $texture = $calories = 0;

        foreach ($ingredients as $index => $ingredient) {
            $capacity += $quantities[$index] * $ingredient["capacity"];
            $durability += $quantities[$index] * $ingredient["durability"];
            $flavor += $quantities[$index] * $ingredient["flavor"];
            $texture += $quantities[$index] * $ingredient["texture"];
            $calories += $quantities[$index] * $ingredient["calories"];
        }

        if ($capacity <= 0 || $durability <= 0 || $flavor <= 0 || $texture <= 0 || $calories <= 0) {
            $score = 0;
        } else {
            $score = $capacity * $durability * $flavor * $texture;
        }

        if ($score > $bestScore && ($calories == 500)) {
            $bestScore = $score;
            $bestQuantities = $quantities;
        }

        return;
    }

    for ($i = 0; $i <= $remaining; $i++) {
        $newQuantities = $quantities;
        $newQuantities[] = $i;
        calculateBestScore($ingredients, $newQuantities, $remaining - $i, $bestScore, $bestQuantities);
    }
}

calculateBestScore($ingredients, [], 100, $bestScore, $quantities);

echo $bestScore . PHP_EOL;
