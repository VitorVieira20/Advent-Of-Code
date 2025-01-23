<?php

$filePath = "13/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$firewall = [];

foreach ($lines as $line) {
    [$depth, $range] = explode(': ', $line);
    $firewall[$depth] = [
        "range" => (int)$range,
        "scanner" => 0,
        "direction" => 1
    ];
}

$last = max(array_keys($firewall));

for ($i = 0; $i <= $last; $i++) {
    if (!isset($firewall[$i])) {
        $firewall[$i] = null;
    }
}

$total = 0;

for ($i = 0; $i <= $last; $i++) {
    if ($firewall[$i] && $firewall[$i]["scanner"] == 0) {
        $total += $i * $firewall[$i]["range"];
    }

    moveScanners($firewall);
}

echo $total . PHP_EOL;

function moveScanners(&$firewall)
{
    foreach ($firewall as $depth => &$layer) {
        if ($layer) {
            $layer["scanner"] += $layer["direction"];

            if ($layer["scanner"] == 0 || $layer["scanner"] == $layer["range"] - 1) {
                $layer["direction"] *= -1;
            }
        }
    }
}
