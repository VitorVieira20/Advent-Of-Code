<?php

$input = 33100000;
$limit = $input / 10;

$houses = array_fill(0, $limit, 0);

for ($elf = 1; $elf < $limit; $elf++) {
    for ($house = $elf, $count = 0; $house < $limit && $count < 50; $house += $elf, $count++) {
        $houses[$house] += $elf * 11;
    }
}

for ($house = 1; $house < $limit; $house++) {
    if ($houses[$house] >= $input) {
        break;
    }
}

echo $house . PHP_EOL;