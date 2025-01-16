<?php

$filePath = "21/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$players = [];

foreach ($lines as $line) {
    preg_match('/Player (\d+) starting position: (\d+)/', $line, $matches);
    $players[$matches[1]] = ['start' => (int)$matches[2], 'score' => 0];
}

echo simulate($players) . PHP_EOL;

function simulate(&$players)
{
    $round = 0;
    $dice = 1;

    while (true) {
        $player = ($round % 2) === 0 ? 1 : 2;

        $score = 0;
        for ($i = 0; $i < 3; $i++) {
            $score += $dice;
            $dice++;
            $round++;
            if ($dice > 100) {
                $dice = 1;
            }
        }

        $players[$player]['start'] = (($players[$player]['start'] + $score - 1) % 10) + 1;
        $players[$player]['score'] += $players[$player]['start'];

        if ($players[$player]['score'] >= 1000) {
            $loser = $player === 1 ? 2 : 1;
            return $players[$loser]['score'] * $round;
        }
    }
}
