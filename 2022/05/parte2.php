<?php

$filePath = "05/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$stacks = [];
$instructions = [];
$isInstruction = false;
$index = 0;

foreach ($lines as $line) {
    if (trim($line) === "") {
        $isInstruction = true;
        continue;
    }

    if ($isInstruction) {
        preg_match('/move (\d+) from (\d+) to (\d+)/', $line, $matches);
        $instructions[$index][] = (int)$matches[1];
        $instructions[$index][] = (int)$matches[2];
        $instructions[$index][] = (int)$matches[3];
        $index++;
    } else {
        for ($i = 0; $i < strlen($line); $i += 4) {
            $char = trim($line[$i + 1] ?? '');
            if (!empty($char)) {
                $stackIndex = intval($i / 4) + 1;
                $stacks[$stackIndex][] = $char;
            }
        }
    }
}

foreach ($stacks as &$stack) {
    $stack = array_reverse($stack);
}


foreach ($instructions as $intruction) {
    [$n, $from, $to] = $intruction;

    $toInsert = [];

    for ($i = 0; $i < $n; $i++) {
        $crate = array_pop($stacks[$from]);
        $toInsert[] = $crate;
    }

    $toInsert = array_reverse($toInsert);

    for ($i = 0; $i < $n; $i++) {
        array_push($stacks[$to], $toInsert[$i]);
    }
}

$final = "";


for ($i = 1; $i <= count($stacks); $i++) {
    $final .= array_pop($stacks[$i]);
}

echo $final . PHP_EOL;