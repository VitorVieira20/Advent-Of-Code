<?php

$filePath = "09/input.txt";
$stream = trim(file_get_contents($filePath));

function processStream($stream)
{
    $score = 0;
    $garbageCount = 0;
    $depth = 0;
    $inGarbage = false;
    $skipNext = false;

    for ($i = 0; $i < strlen($stream); $i++) {
        $char = $stream[$i];

        if ($skipNext) {
            $skipNext = false;
            continue;
        }

        if ($char === '!') {
            $skipNext = true;
            continue;
        }

        if ($inGarbage) {
            if ($char === '>') {
                $inGarbage = false;
            } else {
                $garbageCount++;
            }
            continue;
        }

        switch ($char) {
            case '<':
                $inGarbage = true;
                break;
            case '{':
                $depth++;
                break;
            case '}':
                $score += $depth;
                $depth--;
                break;
        }
    }

    return $garbageCount;
}

$garbageCount = processStream($stream);

echo $garbageCount . PHP_EOL;
