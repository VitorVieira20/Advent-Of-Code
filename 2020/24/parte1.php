<?php

$filePath = "24/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];
$tiles = [];

foreach ($lines as $index => $line) {
    $pointer = 0;

    while ($pointer < strlen($line)) {
        if ($line[$pointer] === 'n' || $line[$pointer] === 's') {
            $instructions[$index][] = $line[$pointer] . $line[$pointer + 1];
            $pointer += 2;
        } else {
            $instructions[$index][] = $line[$pointer];
            $pointer += 1;
        }
    }
}

foreach ($instructions as $instruction) {
    $start = [0, 0, 0];

    foreach ($instruction as $action) {
        switch ($action) {
            case 'e':
                $start[0] += 1;
                $start[1] -= 1;
                break;
            case 'w':
                $start[0] -= 1;
                $start[1] += 1;
                break;
            case 'se':
                $start[1] -= 1;
                $start[2] += 1;
                break;
            case 'sw':
                $start[0] -= 1;
                $start[2] += 1;
                break;
            case 'ne':
                $start[0] += 1;
                $start[2] -= 1;
                break;
            case 'nw':
                $start[1] += 1;
                $start[2] -= 1;
                break;
        }
    }

    $key = implode(',', $start);

    if (isset($tiles[$key])) {
        unset($tiles[$key]);
    } else {
        $tiles[$key] = true;
    }
}

echo count($tiles) . PHP_EOL;