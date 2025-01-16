<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$moons = [];

foreach ($lines as $line) {
    preg_match('/<x=(-?\d+), y=(-?\d+), z=(-?\d+)>/', $line, $matches);
    $position = ["x" => (int)$matches[1], "y" => (int)$matches[2], "z" => (int)$matches[3]];
    $velocity = ["x" => 0, "y" => 0, "z" => 0];
    $moons[] = ["position" => $position, "velocity" => $velocity];
}

function lcm($a, $b)
{
    return ($a * $b) / gcd($a, $b);
}

function gcd($a, $b)
{
    while ($b != 0) {
        $temp = $b;
        $b = $a % $b;
        $a = $temp;
    }
    return $a;
}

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

$xi = $yi = $zi = [];

foreach ($moons as $moon) {
    $xi[] = $moon["position"]["x"];
    $yi[] = $moon["position"]["y"];
    $zi[] = $moon["position"]["z"];
}

$x_rep = $y_rep = $z_rep = -1;

for ($i = 1; $i <= 10000000; $i++) {
    updateVelocity($moons);
    updatePosition($moons);

    $x_rep = checkX($moons, $xi, $x_rep, $i);
    $y_rep = checkY($moons, $yi, $y_rep, $i);
    $z_rep = checkZ($moons, $zi, $z_rep, $i);

    if ($x_rep != -1 && $y_rep != -1 && $z_rep != -1) {
        break;
    }
}

echo lcm(lcm($x_rep + 1, $y_rep + 1), $z_rep + 1) . PHP_EOL;

function checkX($moons, $xi, $x_rep, $i)
{
    $x = [];
    foreach ($moons as $moon) {
        $x[] = $moon["position"]["x"];
    }

    if ($x_rep === -1 && $x === $xi) {
        return $i;
    }
    return $x_rep;
}

function checkY($moons, $yi, $y_rep, $i)
{
    $y = [];
    foreach ($moons as $moon) {
        $y[] = $moon["position"]["y"];
    }

    if ($y_rep === -1 && $y === $yi) {
        return $i;
    }
    return $y_rep;
}

function checkZ($moons, $zi, $z_rep, $i)
{
    $z = [];
    foreach ($moons as $moon) {
        $z[] = $moon["position"]["z"];
    }

    if ($z_rep === -1 && $z === $zi) {
        return $i;
    }
    return $z_rep;
}
