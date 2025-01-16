<?php

$input = 33100000;
$limit = $input / 10;

$houses = array_fill(0, $limit, 0);

for ($elf = 1; $elf < $limit; $elf++) {
    for ($house = $elf; $house < $limit; $house += $elf) {
        $houses[$house] += $elf * 10;
    }
}


for ($house = 1; $house < $limit; $house++) {
    if ($houses[$house] >= $input) {
        break;
    }
}

echo $house . PHP_EOL;