<?php

$input = "6,13,1,15,2,0";

$input = explode(',', $input);

$turns = 30000000;

$lastSpoken = [];
$currentTurn = 1;
$lastNumber = null;

foreach ($input as $num) {
    $lastSpoken[$lastNumber] = $currentTurn - 1;
    $lastNumber = $num;
    $currentTurn++;
}

while ($currentTurn <= $turns) {
    if (isset($lastSpoken[$lastNumber])) {
        $nextNumber = $currentTurn - 1 - $lastSpoken[$lastNumber];
    } else {
        $nextNumber = 0;
    }

    $lastSpoken[$lastNumber] = $currentTurn - 1;
    $lastNumber = $nextNumber;
    $currentTurn++;
}

echo $lastNumber . PHP_EOL;