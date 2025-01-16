<?php

$filePath = "21/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$players = [];
foreach ($lines as $line) {
    preg_match('/Player (\d+) starting position: (\d+)/', $line, $matches);
    $players[(int)$matches[1]] = (int)$matches[2];
}

$player1Start = $players[1];
$player2Start = $players[2];

$result = simulateDiracDice($player1Start, $player2Start);

echo max($result['player1'], $result['player2']) . PHP_EOL;

function simulateDiracDice($pos1, $pos2)
{
    $cache = [];

    return play($pos1, 0, $pos2, 0, 1, $cache);
}

function play($pos1, $score1, $pos2, $score2, $turn, &$cache)
{
    $key = "{$pos1},{$score1},{$pos2},{$score2},{$turn}";
    if (isset($cache[$key])) {
        return $cache[$key];
    }

    if ($score1 >= 21) return ['player1' => 1, 'player2' => 0];
    if ($score2 >= 21) return ['player1' => 0, 'player2' => 1];

    $totalWins = ['player1' => 0, 'player2' => 0];

    $rolls = [
        3 => 1,  // (1+1+1)
        4 => 3,  // (1+1+2, 1+2+1, 2+1+1)
        5 => 6,  // (1+2+2, 2+1+2, 2+2+1, ...)
        6 => 7,  // (2+2+2, ...)
        7 => 6,
        8 => 3,
        9 => 1,
    ];

    foreach ($rolls as $rollSum => $universes) {
        if ($turn === 1) {
            $newPos1 = (($pos1 + $rollSum - 1) % 10) + 1;
            $newScore1 = $score1 + $newPos1;
            $result = play($newPos1, $newScore1, $pos2, $score2, 2, $cache);
        } else {
            $newPos2 = (($pos2 + $rollSum - 1) % 10) + 1;
            $newScore2 = $score2 + $newPos2;
            $result = play($pos1, $score1, $newPos2, $newScore2, 1, $cache);
        }

        $totalWins['player1'] += $result['player1'] * $universes;
        $totalWins['player2'] += $result['player2'] * $universes;
    }

    $cache[$key] = $totalWins;
    return $totalWins;
}
