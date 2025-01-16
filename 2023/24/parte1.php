<?php

$filePath = "24/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$hailstones = [];

$index = 0;
foreach ($lines as $line) {
    [$position, $velocity] = explode(" @ ", $line);
    [$px, $py, $pz] = array_map('intval', explode(", ", trim($position)));
    [$vx, $vy, $vz] = array_map('intval', explode(", ", trim($velocity)));

    $a = (int)$vy;
    $b = -(int)$vx;
    $c = (int)$vy * (int)$px - (int)$vx * (int)$py;
    
    $hailstones[$index] = [
        "a" => $a,
        "b" => $b,
        "c" => $c,
        "px" => (int)$px,
        "py" => (int)$py,
        "vx" => (int)$vx,
        "vy" => (int)$vy,
    ];
    
    $index++;
}

//print_r($hailstones);

$total = 0;
for ($i = 0; $i < count($hailstones) ; $i++) {
    for ($j = 0; $j < $i; $j++) {

        $hs1 = $hailstones[$i];
        $hs2 = $hailstones[$j]; 

        $a1 = $hs1["a"];
        $b1 = $hs1["b"];
        $c1 = $hs1["c"];

        $a2 = $hs2["a"];
        $b2 = $hs2["b"];
        $c2 = $hs2["c"];

        if ($a1 * $b2 === $b1 * $a2) {
            continue;
        }

        $x = ($c1 * $b2 - $c2 * $b1) / ($a1 * $b2 - $a2 * $b1);
        $y = ($c2 * $a1 - $c1 * $a2) / ($a1 * $b2 - $a2 * $b1);

        if ($x >= 200000000000000 && $x <= 400000000000000 && $y >= 200000000000000 && $y <= 400000000000000) {
            $valid = true;
            foreach ([$hs1, $hs2] as $hs) {
                if (($x - $hs["px"]) * $hs["vx"] < 0 || ($y - $hs["py"]) * $hs["vy"] < 0) {
                    $valid = false;
                    break;
                }
            }

            if ($valid) {
                $total++;
            }
        }
        
    }
}

echo $total . PHP_EOL;