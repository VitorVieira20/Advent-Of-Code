<?php

$filePath = "22/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$index = 0;

$cards = [];

foreach ($lines as $line) {
    if ($line === '') {
        $index++;
    } elseif (!str_starts_with($line, 'P')) {
        $cards[$index][] = $line;
    }
}

$winner = simulate($cards);

echo score($cards[$winner]) . PHP_EOL;

function simulate(&$cards)
{
    while (true) {
        if (count($cards[0]) === 0) return 1;
        if (count($cards[1]) === 0) return 0;

        $card1 = array_shift($cards[0]);
        $card2 = array_shift($cards[1]);

        if ($card2 > $card1) {
            $cards[1][] = $card2;
            $cards[1][] = $card1;
        } else {
            $cards[0][] = $card1;
            $cards[0][] = $card2;
        }
    }
}

function score($cards) 
{
    $total = 0;
    $score = count($cards);

    for ($i = 0; $i < count($cards); $i++) {
        $total += $cards[$i] * $score;
        $score--;
    }

    return $total;
}
