<?php

$filePath = "04/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$sequence = explode(',', array_shift($lines));

$boards = [];
foreach ($lines as $index => $line) {
    $boardIndex = floor($index / 5);

    preg_match_all('/\d+/', $line, $matches);
    $boards[$boardIndex][] = array_map('intval', $matches[0]);
}

function markNumber(&$board, $number)
{
    foreach ($board as &$row) {
        foreach ($row as &$value) {
            if ($value === $number) {
                $value = -1;
            }
        }
    }
}

function isWinner($board)
{
    foreach ($board as $row) {
        if (array_sum($row) === -5) {
            return true;
        }
    }

    for ($col = 0; $col < count($board[0]); $col++) {
        $sum = 0;
        for ($row = 0; $row < 5; $row++) {
            $sum += $board[$row][$col];
        }
        if ($sum === -5) {
            return true;
        }
    }

    return false;
}

function calculateScore($board, $lastNumber)
{
    $unmarkedSum = 0;
    foreach ($board as $row) {
        foreach ($row as $value) {
            if ($value !== -1) {
                $unmarkedSum += $value;
            }
        }
    }
    return $unmarkedSum * $lastNumber;
}

$firstWinnerScore = null;
$lastWinnerScore = null;
$winningBoards = [];

foreach ($sequence as $number) {
    foreach ($boards as $index => &$board) {
        if (in_array($index, $winningBoards)) {
            continue;
        }

        markNumber($board, (int)$number);

        if (isWinner($board)) {
            $winningBoards[] = $index;
            $score = calculateScore($board, $number);

            if ($firstWinnerScore === null) {
                $firstWinnerScore = $score;
            }

            $lastWinnerScore = $score;
        }
    }
}

echo $lastWinnerScore . PHP_EOL;