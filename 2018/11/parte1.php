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
    "Y" => 0
];

for ($c = 1; $c <= 297; $c++) {
    for ($r = 1; $r <= 297; $r++) {
        totalPower($c, $r, $grid, $power);
    }
}

function totalPower($c, $r, $grid, &$power)
{
    $sum = 0;
    for ($i = $c; $i < $c + 3; $i++) {
        for ($j = $r; $j < $r + 3; $j++) {
            $sum += $grid[$i][$j];
        }
    }

    if ($sum > $power["value"]) {
        $power = [
            "value" => $sum,
            "X" => $c,
            "Y" => $r
        ];
    }
}

echo $power["X"] . "," . $power["Y"] . PHP_EOL;