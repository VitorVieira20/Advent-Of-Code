<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$directions = str_split($lines[0]);

$currR = $currC = 0;

$visited = [];
$visited["$currR,$currC"] = true;

foreach ($directions as $direction) {
    switch ($direction) {
        case '>':
            $currC++;
            $visited["$currR,$currC"] = true;
            break;
        case '<':
            $currC--;
            $visited["$currR,$currC"] = true;
            break;
        case '^':
            $currR--;
            $visited["$currR,$currC"] = true;
            break;
        case 'v':
            $currR++;
            $visited["$currR,$currC"] = true;
            break;
    }
}

echo count($visited) . PHP_EOL;