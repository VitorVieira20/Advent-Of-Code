<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$moons = [];

foreach ($lines as $line) {
    preg_match('/<x=(-?\d+), y=(-?\d+), z=(-?\d+)>/', $line, $matches);

    $position = ["x" => $matches[1], "y" => $matches[2], "z" => $matches[3]];
    $velocity = ["x" => 0, "y" => 0, "z" => 0];

    $moons[] = ["position" => $position, "velocity" => $velocity];
}

$steps = 1000;

for ($i = 0; $i < $steps; $i++) {
    updateVelocity($moons);
    updatePosition($moons);
}

echo totalEnergy($moons) . PHP_EOL;


function updateVelocity(&$moons)
{
    for ($i = 0; $i < count($moons) - 1; $i++) {
        for ($j = $i + 1; $j < count($moons); $j++) {
            foreach (["x", "y", "z"] as $axis) {
                if ($moons[$i]["position"][$axis] > $moons[$j]["position"][$axis]) {
                    $moons[$i]["velocity"][$axis] -= 1;
                    $moons[$j]["velocity"][$axis] += 1;
                } elseif ($moons[$i]["position"][$axis] < $moons[$j]["position"][$axis]) {
                    $moons[$i]["velocity"][$axis] += 1;
                    $moons[$j]["velocity"][$axis] -= 1;
                }
            }
        }
    }
}

function updatePosition(&$moons)
{
    foreach ($moons as $index => $moon) {
        foreach (["x", "y", "z"] as $axis) {
            $moons[$index]["position"][$axis] += $moons[$index]["velocity"][$axis];
        }
    }
}

function totalEnergy($moons)
{
    $total = 0;

    foreach ($moons as $moon) {
        $position = abs($moon["position"]["x"]) + abs($moon["position"]["y"]) + abs($moon["position"]["z"]);
        $velocity = abs($moon["velocity"]["x"]) + abs($moon["velocity"]["y"]) + abs($moon["velocity"]["z"]);
        $total += $position * $velocity;
    }

    return $total;
}
