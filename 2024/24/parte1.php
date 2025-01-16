<?php

$filePath = "24/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$wires = [];
$connections = [];

foreach ($lines as $line) {
    if (preg_match('/(\w+) (AND|OR|XOR) (\w+) -> (\w+)/', $line, $matches)) {
        $connections[] = [$matches[2][0], $matches[1], $matches[3], $matches[4]];
    } elseif ($line !== "") {
        [$wire, $value] = explode(": ", $line);
        $wires[$wire] = $value;
    }
}

while (count($connections) > 0) {
    foreach ($connections as $key => [$type, $a, $b, $c]) {
        if (key_exists($a, $wires) && key_exists($b, $wires)) {
            $valueA = (int)$wires[$a];
            $valueB = (int)$wires[$b];
    
            if ($type == 'A') {
                $wires[$c] = $valueA & $valueB;
            } elseif ($type == 'O') {
                $wires[$c] = $valueA | $valueB;
            } elseif ($type == 'X') {
                $wires[$c] = $valueA ^ $valueB;
            }
    
            unset($connections[$key]);
        }
    }
}

$zValues = [];
foreach ($wires as $key => $value) {
    if (str_starts_with($key, 'z')) {
        $zValues[$key] = $value;
    }
}

krsort($zValues);

$result = bindec(implode('', array_values($zValues)));

echo $result . PHP_EOL;