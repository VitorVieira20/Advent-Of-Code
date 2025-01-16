<?php

$filePath = "14/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$robots = [];

foreach ($lines as $line) {
    [$position, $velocity] = explode(" ", $line);

    [$pCol, $pRow] = explode(",", substr($position, 2));
    [$vCol, $vRow] = explode(",", substr($velocity, 2));

    $robots[] = [[$pRow, $pCol], [$vRow, $vCol]];
}


$map = [];
$mapWidth = 101;
$mapHeight = 103;


for ($i = 0; $i < $mapHeight; $i++) {
    for ($j = 0; $j < $mapWidth; $j++) {
        $map[$i][$j] = '.';
    }
}

for ($t = 0; $t <= 100; $t++) {
    for ($i = 0; $i < $mapHeight; $i++) {
        for ($j = 0; $j < $mapWidth; $j++) {
            $map[$i][$j] = '.';
        }
    }

    foreach ($robots as [[$pr, $pc], [$vr, $vc]]) {
        $dr = (($pr + $t * $vr) % $mapHeight + $mapHeight) % $mapHeight;
        $dc = (($pc + $t * $vc) % $mapWidth + $mapWidth) % $mapWidth;

        if (isset($map[$dr][$dc])) {
            if ($map[$dr][$dc] == '.') {
                $map[$dr][$dc] = 1;
            } else {
                $map[$dr][$dc]++;
            }
        }
    }
}

$Q1 = $Q2 = $Q3 = $Q4 = 0;

for ($i = 0; $i < $mapHeight; $i++) {
    for ($j = 0; $j < $mapWidth; $j++) {
        //echo $map[$i][$j] . ' ';

        if ($i == floor($mapHeight / 2) || $j == floor($mapWidth / 2)) {
            continue;
        }

        if ($i < floor($mapHeight / 2) && $j > floor($mapWidth / 2) && $map[$i][$j] !== '.') {
            $Q1 += (int)$map[$i][$j];
        }

        if ($i < floor($mapHeight / 2) && $j < floor($mapWidth / 2) && $map[$i][$j] !== '.') {
            $Q2 += (int)$map[$i][$j];
        }

        if ($i > floor($mapHeight / 2) && $j < floor($mapWidth / 2) && $map[$i][$j] !== '.') {
            $Q3 += (int)$map[$i][$j];
        }

        if ($i > floor($mapHeight / 2) && $j > floor($mapWidth / 2) && $map[$i][$j] !== '.') {
            $Q4 += (int)$map[$i][$j];
        }
    }

    //echo PHP_EOL;
}

echo $Q1 * $Q2 * $Q3 * $Q4 . PHP_EOL;