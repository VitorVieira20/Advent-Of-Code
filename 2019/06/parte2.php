<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$map = [];

foreach ($lines as $line) {
    [$left, $right] = explode(')', $line);

    $map[$right] = $left;
}

$keys = array_keys($map);
$values = array_values($map);
$orbits = array_unique(array_merge($keys, $values));

$connections = [];

foreach ($orbits as $orbit) {
    $curr = $orbit;
    while (true) {
        if (!isset($map[$curr])) {
            break;
        }

        $connections[$orbit][] = $map[$curr];
        $curr = $map[$curr];
    }
}

$intersect = array_intersect($connections['YOU'], $connections['SAN']);
$index = array_key_first($intersect);

$total = 0;
foreach ($connections['YOU'] as $orbit) {
    if ($orbit === $intersect[$index]) {
        break;
    }

    $total++;
}

foreach ($connections['SAN'] as $orbit) {
    if ($orbit === $intersect[$index]) {
        break;
    }

    $total++;
}

echo $total . PHP_EOL;