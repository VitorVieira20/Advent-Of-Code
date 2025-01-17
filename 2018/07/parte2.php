<?php

$filePath = '07/input.txt';

$E = [];
$D = [];

$lines = file($filePath, FILE_IGNORE_NEW_LINES);
foreach ($lines as $line) {
    $words = explode(' ', $line);
    $x = $words[1];
    $y = $words[7];

    if (!isset($E[$x])) {
        $E[$x] = [];
    }
    $E[$x][] = $y;

    if (!isset($D[$y])) {
        $D[$y] = 0;
    }
    $D[$y]++;
}

function addTask(&$Q, $task)
{
    $Q[] = $task;
}

function startWork(&$Q, &$EV, &$t)
{
    while (count($EV) < 5 && !empty($Q)) {
        sort($Q);
        $task = array_shift($Q);
        $time = $t + 61 + ord($task) - ord('A');
        $EV[] = [$time, $task];
    }
}


foreach ($E as $key => $value) {
    sort($E[$key]);
}

$t = 0;
$EV = [];
$Q = [];

foreach ($E as $key => $value) {
    if (!isset($D[$key])) {
        $D[$key] = 0;
    }
    if ($D[$key] === 0) {
        addTask($Q, $key);
    }
}

startWork($Q, $EV, $t);

while (!empty($EV) || !empty($Q)) {
    usort($EV, fn($a, $b) => $a[0] <=> $b[0]);
    [$t, $x] = array_shift($EV);

    if (isset($E[$x])) {
        foreach ($E[$x] as $y) {
            $D[$y]--;
            if ($D[$y] === 0) {
                addTask($Q, $y);
            }
        }
    }

    startWork($Q, $EV, $t);
}

echo $t . PHP_EOL;