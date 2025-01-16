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


$min_fuel = 0;
$max_fuel = 1e8;

while (($max_fuel - $min_fuel) > 1) {
    $m = floor(($max_fuel + $min_fuel) / 2);

    $orders = [[$m, 'FUEL']];
    $supply = array_fill_keys(array_keys($supply), 0);
    produce($orders, $recipies, $supply);

    $ore = $supply['ORE'];
    if ($ore > 1e12) {
        $max_fuel = $m;
    } else {
        $min_fuel = $m;
    }
}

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

echo $min_fuel . PHP_EOL;