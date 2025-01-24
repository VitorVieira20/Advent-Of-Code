<?php

$filePath = "20/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$particles = [];

foreach ($lines as $line) {
    [$p, $v, $a] = explode(', ', $line);

    $p = str_replace('p=<', '', $p);
    $p = str_replace('>', '', $p);
    $p = explode(',', $p);

    $v = str_replace('v=<', '', $v);
    $v = str_replace('>', '', $v);
    $v = explode(',', $v);

    $a = str_replace('a=<', '', $a);
    $a = str_replace('>', '', $a);
    $a = explode(',', $a);

    $particles[] = [
        "position" => [
            "x" => (int)$p[0],
            "y" => (int)$p[1],
            "z" => (int)$p[2],
        ],
        "velocity" => [
            "x" => (int)$v[0],
            "y" => (int)$v[1],
            "z" => (int)$v[2],
        ],
        "acceleration" => [
            "x" => (int)$a[0],
            "y" => (int)$a[1],
            "z" => (int)$a[2],
        ],
    ];
}

function distance($particle) {
    return abs($particle["position"]["x"]) + abs($particle["position"]["y"]) + abs($particle["position"]["z"]);
}

for ($step = 0; $step < 1000; $step++) {
    foreach ($particles as &$particle) {
        $particle["velocity"]["x"] += $particle["acceleration"]["x"];
        $particle["velocity"]["y"] += $particle["acceleration"]["y"];
        $particle["velocity"]["z"] += $particle["acceleration"]["z"];

        $particle["position"]["x"] += $particle["velocity"]["x"];
        $particle["position"]["y"] += $particle["velocity"]["y"];
        $particle["position"]["z"] += $particle["velocity"]["z"];
    }
}

$minDistance = PHP_INT_MAX;
$closest = null;

foreach ($particles as $index => $particle) {
    $dist = distance($particle);
    if ($dist < $minDistance) {
        $minDistance = $dist;
        $closest = $index;
    }
}

echo $closest . PHP_EOL;
