<?php

$serialNumer = 1309;

$grid = [];

for ($r = 1; $r <= 300; $r++) {
    for ($c = 1; $c <= 300; $c++) {
        $grid[$c][$r] = power($c, $r, $serialNumer);
    }
}

function power($x, $y, $serialNumer)
{
    $rackID = $x + 10;
    $power = $rackID * $y;
    $power += $serialNumer;
    $power *= $rackID;
    $digit = 0;
    if ($power >= 100) {
        $digit = ((int)($power / 100)) % 10;
    }
    return $digit - 5;
}

$power = [
    "value" => PHP_INT_MIN,
    "X" => 0,
    "Y" => 0,
    "size" => 0
];

for ($i = 1; $i <= 30; $i++) {
    for ($c = 1; $c <= 300 - $i; $c++) {
        for ($r = 1; $r <= 300 - $i; $r++) {
            totalPower($c, $r, $grid, $power, $i);
        }
    }
}


function totalPower($c, $r, $grid, &$power, $size)
{
    $sum = 0;
    for ($i = $c; $i < $c + $size; $i++) {
        for ($j = $r; $j < $r + $size; $j++) {
            $sum += $grid[$i][$j];
        }
    }

    if ($sum > $power["value"]) {
        $power = [
            "value" => $sum,
            "X" => $c,
            "Y" => $r,
            "size" => $size
        ];
    }
}

echo $power["X"] . "," . $power["Y"] . "," . $power["size"] . PHP_EOL;