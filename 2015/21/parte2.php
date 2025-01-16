<?php

$filePath = "21/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$boss = [
    "points" => (int)explode(": ", $lines[0])[1],
    "damage" => (int)explode(": ", $lines[1])[1],
    "armor" => (int)explode(": ", $lines[2])[1]
];


$weapons = [
    ['cost' => 8, 'damage' => 4, 'armor' => 0],
    ['cost' => 10, 'damage' => 5, 'armor' => 0],
    ['cost' => 25, 'damage' => 6, 'armor' => 0],
    ['cost' => 40, 'damage' => 7, 'armor' => 0],
    ['cost' => 74, 'damage' => 8, 'armor' => 0]
];

$armors = [
    ['cost' => 13, 'damage' => 0, 'armor' => 1],
    ['cost' => 31, 'damage' => 0, 'armor' => 2],
    ['cost' => 53, 'damage' => 0, 'armor' => 3],
    ['cost' => 75, 'damage' => 0, 'armor' => 4],
    ['cost' => 102, 'damage' => 0, 'armor' => 5]
];

$rings = [
    ['cost' => 25, 'damage' => 1, 'armor' => 0],
    ['cost' => 50, 'damage' => 2, 'armor' => 0],
    ['cost' => 100, 'damage' => 3, 'armor' => 0],
    ['cost' => 20, 'damage' => 0, 'armor' => 1],
    ['cost' => 40, 'damage' => 0, 'armor' => 2],
    ['cost' => 80, 'damage' => 0, 'armor' => 3]
];

function simulateBattle($player, $boss) {
    $playerHealth = 100;
    $bossHealth = $boss['points'];

    while ($playerHealth > 0 && $bossHealth > 0) {
        // Jogador ataca
        $damageDealt = max(1, $player['damage'] - $boss['armor']);
        $bossHealth -= $damageDealt;

        if ($bossHealth <= 0) {
            return true;
        }

        $damageDealt = max(1, $boss['damage'] - $player['armor']);
        $playerHealth -= $damageDealt;
    }

    return false;
}

function generateCombinations($weapons, $armors, $rings) {
    $combinations = [];

    foreach ($weapons as $weaponName => $weapon) {
        foreach (array_merge(["None" => ["cost" => 0, "damage" => 0, "armor" => 0]], $armors) as $armorName => $armor) {
            for ($i = 0; $i <= 2; $i++) {
                $ringCombinations = getRingCombinations($rings, $i);

                foreach ($ringCombinations as $ringCombination) {
                    $totalCost = $weapon["cost"] + $armor["cost"] + array_sum(array_column($ringCombination, "cost"));
                    $totalDamage = $weapon["damage"] + $armor["damage"] + array_sum(array_column($ringCombination, "damage"));
                    $totalArmor = $weapon["armor"] + $armor["armor"] + array_sum(array_column($ringCombination, "armor"));

                    $combinations[] = [
                        "cost" => $totalCost,
                        "damage" => $totalDamage,
                        "armor" => $totalArmor
                    ];
                }
            }
        }
    }

    return $combinations;
}

function getRingCombinations($rings, $count) {
    $result = [];
    $ringNames = array_keys($rings);
    $ringCount = count($ringNames);

    if ($count == 0) {
        return [[]];  // Nenhum anel
    }

    $combinations = comb($ringNames, $count);
    foreach ($combinations as $combination) {
        $combinationRings = [];
        foreach ($combination as $ringName) {
            $combinationRings[] = $rings[$ringName];
        }
        $result[] = $combinationRings;
    }

    return $result;
}

function comb($array, $n) {
    $results = [];

    if ($n == 1) {
        foreach ($array as $item) {
            $results[] = [$item];
        }
        return $results;
    }

    for ($i = 0; $i < count($array) - $n + 1; $i++) {
        $head = $array[$i];
        $tail = array_slice($array, $i + 1);
        $combinations = comb($tail, $n - 1);
        foreach ($combinations as $combination) {
            $results[] = array_merge([$head], $combination);
        }
    }

    return $results;
}

$combinations = generateCombinations($weapons, $armors, $rings);

$maxCost = PHP_INT_MIN;
foreach ($combinations as $combination) {
    $player = [
        "damage" => $combination['damage'],
        "armor" => $combination['armor']
    ];

    if (!simulateBattle($player, $boss)) {
        $maxCost = max($maxCost, $combination['cost']);
    }
}

echo $maxCost . PHP_EOL;