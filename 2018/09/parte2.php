<?php

function playMarbleGame(int $players, int $lastMarble): int
{
    $scores = array_fill(0, $players, 0);

    $next = [];
    $prev = [];

    $currentMarble = 0;
    $next[0] = 0;
    $prev[0] = 0;

    for ($marble = 1; $marble <= $lastMarble; $marble++) {
        if ($marble % 23 === 0) {
            $currentPlayer = ($marble - 1) % $players;
            $scores[$currentPlayer] += $marble;

            for ($i = 0; $i < 7; $i++) {
                $currentMarble = $prev[$currentMarble];
            }

            $scores[$currentPlayer] += $currentMarble;

            $prevMarble = $prev[$currentMarble];
            $nextMarble = $next[$currentMarble];
            $next[$prevMarble] = $nextMarble;
            $prev[$nextMarble] = $prevMarble;

            $currentMarble = $nextMarble;
        } else {
            $insertAfter = $next[$currentMarble];
            $insertBefore = $next[$insertAfter];

            $next[$marble] = $insertBefore;
            $prev[$marble] = $insertAfter;
            $next[$insertAfter] = $marble;
            $prev[$insertBefore] = $marble;

            $currentMarble = $marble;
        }
    }

    return max($scores);
}

$filePath = "09/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

preg_match('/(\d+) players; last marble is worth (\d+) points/', $lines[0], $matches);

$players = $matches[1];
$lastMarble = $matches[2] * 100;

echo playMarbleGame($players, $lastMarble) . PHP_EOL;
