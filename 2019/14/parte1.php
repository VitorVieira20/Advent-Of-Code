<?php

$filePath = "14/input.txt";

$recipies = [];
$supply = ['ORE' => 0];

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    $rule = explode('=>', $line);

    preg_match_all('/(\d+) (\w+)/', trim($rule[0]), $ingredients_matches, PREG_SET_ORDER);
    preg_match('/(\d+) (\w+)/', trim($rule[1]), $chem_match);

    $ingredients = [];
    foreach ($ingredients_matches as $match) {
        $ingredients[] = [(int)$match[1], $match[2]];
    }

    $recipies[$chem_match[2]] = [(int)$chem_match[1], $ingredients];
    $supply[$chem_match[2]] = 0;
}

$orders = [[1, 'FUEL']];
produce($orders, $recipies, $supply);
echo $supply["ORE"] . PHP_EOL;

function produce(&$orders, $recipies, &$supply)
{
    $order = array_shift($orders);
    $amount = $order[0];
    $chem = $order[1];

    if ($chem === 'ORE') {
        $supply['ORE'] += $amount;
        return;
    }

    if ($amount <= $supply[$chem]) {
        $supply[$chem] -= $amount;
        return;
    }

    $amount_needed = $amount - $supply[$chem];
    $reactions_needed = ceil($amount_needed / $recipies[$chem][0]);

    foreach ($recipies[$chem][1] as $ingredient) {
        $orders[] = [$ingredient[0] * $reactions_needed, $ingredient[1]];
        produce($orders, $recipies, $supply);
    }

    $supply[$chem] += $reactions_needed * $recipies[$chem][0] - $amount;
}
