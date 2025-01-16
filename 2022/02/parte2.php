<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$rounds = [];
$index = 0;

foreach ($lines as $line) {
    [$opp, $end] = explode(" ", $line);
    $rounds[$index][] = $opp;
    $rounds[$index][] = $end;
    $index++;
}

$win = ["A" => "Y", "B" => "Z", "C" => "X"];
$lose = ["A" => "Z", "B" => "X", "C" => "Y"];
$draw = ["A" => "X", "B" => "Y", "C" => "Z"];
$points = ["X" => 1, "Y" => 2, "Z" => 3];

function evaluateGame($round, $points, $win, $lose, $draw)
{
    $score = 0;

    switch ($round[1]) {
        case "X":
            $score += $points[$lose[$round[0]]];
            break;
        case "Y":
            $score += 3;
            $score += $points[$draw[$round[0]]];
            break;
        case "Z":
            $score += 6;
            $score += $points[$win[$round[0]]];
            break;
    }

    return $score;
}

$score = 0;
foreach ($rounds as $round) {
    $score += evaluateGame($round, $points, $win, $lose, $draw);
}

echo $score . PHP_EOL;
