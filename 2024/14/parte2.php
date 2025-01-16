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

$mapWidth = 101;
$mapHeight = 103;

$minSf = PHP_INT_MAX;
$bestIteration = null;

for ($t = 0; $t < $mapWidth * $mapHeight; $t++) {

    $positions = [];
    foreach ($robots as [[$pr, $pc], [$vr, $vc]]) {
        $dr = (($pr + $t * $vr) % $mapHeight + $mapHeight) % $mapHeight;
        $dc = (($pc + $t * $vc) % $mapWidth + $mapWidth) % $mapWidth;
        $positions[] = [$dr, $dc];
    }


    $Q1 = $Q2 = $Q3 = $Q4 = 0;

    $verticalMiddle = floor($mapHeight / 2);
    $horizontalMiddle = floor($mapWidth / 2);

    foreach ($positions as [$dr, $dc]) {
        if ($dr == $verticalMiddle || $dc == $horizontalMiddle) {
            continue;
        }

        if ($dc < $horizontalMiddle) {
            if ($dr < $verticalMiddle) {
                $Q2++;
            } else {
                $Q3++;
            }
        } else {
            if ($dr < $verticalMiddle) {
                $Q1++;
            } else {
                $Q4++;
            }
        }
    }

    $sf = $Q1 * $Q2 * $Q3 * $Q4;

    if ($sf < $minSf) {
        $minSf = $sf;
        $bestIteration = $t;
    }
}

echo $bestIteration . PHP_EOL;
