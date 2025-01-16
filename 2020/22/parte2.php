<?php

$filePath = "22/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$index = 0;

$cards = [];

foreach ($lines as $line) {
    if ($line === '') {
        $index++;
    } elseif (!str_starts_with($line, 'P')) {
        $cards[$index][] = (int) $line;
    }
}

$winner = playRecursiveCombat($cards);

echo calculateScore($cards[$winner]) . PHP_EOL;

function playRecursiveCombat(&$cards)
{
    $previousRounds = [];

    while (true) {
        $currentState = serialize($cards);
        if (in_array($currentState, $previousRounds)) {
            return 0;
        }
        $previousRounds[] = $currentState;

        if (count($cards[0]) === 0) return 1;
        if (count($cards[1]) === 0) return 0;

        $card1 = array_shift($cards[0]);
        $card2 = array_shift($cards[1]);

        if (count($cards[0]) >= $card1 && count($cards[1]) >= $card2) {
            $subGameCards = [
                array_slice($cards[0], 0, $card1),
                array_slice($cards[1], 0, $card2),
            ];
            $winner = playRecursiveCombat($subGameCards);
        } else {
            $winner = ($card1 > $card2) ? 0 : 1;
        }

        if ($winner === 0) {
            $cards[0][] = $card1;
            $cards[0][] = $card2;
        } else {
            $cards[1][] = $card2;
            $cards[1][] = $card1;
        }
    }
}

function calculateScore($cards)
{
    $total = 0;
    $score = count($cards);

    for ($i = 0; $i < $score; $i++) {
        $total += $cards[$i] * ($score - $i);
    }

    return $total;
}
