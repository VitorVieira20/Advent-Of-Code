<?php

$filePath = "07/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$steps = [];
$unique = [];

foreach ($lines as $line) {
    preg_match('/Step (\w) must be finished before step (\w) can begin./', $line, $matches);

    $steps[$matches[2]][] = $matches[1];
    $unique[] = $matches[1];
    $unique[] = $matches[2];
}

$unique = array_unique($unique);

$firsts = [];

foreach ($unique as $step) {
    if (!key_exists($step, $steps)) {
        $firsts[] = $step;
    }
}

foreach ($firsts as $char) {
    $steps[$char] = [];
}

$path = [];

while (true) {
    updateSteps($steps, $path);

    if (count($steps) == 0) {
        break;
    }
}

function updateSteps(&$steps, &$path)
{
    if (count($path) > 0) {
        $step = end($path);
        $remove = [];

        foreach ($steps as $key => $value) {
            if (in_array($step, $value)) {
                unset($steps[$key][array_search($step, $value)]);
            }
        }

        foreach ($steps as $key => $value) {
            if (count($value) === 0) {
                $remove[] = $key;
            }
        }

        if (!empty($remove)) {
            sort($remove);
            $nextStep = array_shift($remove);
            $path[] = $nextStep;
            unset($steps[$nextStep]);
        }
    } else {
        $remove = [];

        foreach ($steps as $key => $value) {
            if (count($value) === 0) {
                $remove[] = $key;
            }
        }

        if (!empty($remove)) {
            sort($remove);
            $nextStep = array_shift($remove);
            $path[] = $nextStep;
            unset($steps[$nextStep]);
        }
    }
}


echo implode('', $path) . PHP_EOL;
