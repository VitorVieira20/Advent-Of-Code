<?php

$filePath = '07/input.txt';

function parseInputFile($filePath)
{
    if (!file_exists($filePath)) {
        throw new Exception("Erro: Arquivo não encontrado.");
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES);

    return $lines;
}

// Evaluate hand and return the type (7 => "Five of a kind", ..., 1 => "High card")
function evaluateHand($hand)
{
    $cards = str_split($hand);
    $counts = array_count_values($cards);
    rsort($counts);

    if ($counts === [5]) {
        return 7;
    } elseif ($counts === [4, 1]) {
        return 6;
    } elseif ($counts === [3, 2]) {
        return 5;
    } elseif ($counts === [3, 1, 1]) {
        return 4;
    } elseif ($counts === [2, 2, 1]) {
        return 3;
    } elseif ($counts === [2, 1, 1, 1]) {
        return 2;
    } elseif ($counts === [1, 1, 1, 1, 1]) {
        return 1;
    } else {
        return 0;
    }
}

// Order array based on hand type
function orderArrayByType($lines)
{
    $orderedArray = [];

    foreach ($lines as $line) {
        $hand = explode(" ", $line)[0];
        $bid = explode(" ", $line)[1];
        $handType = evaluateHand($hand);

        $orderedArray[$handType][] = "$hand.$bid";
    }

    ksort($orderedArray);

    return $orderedArray;
}

// Order type array by hand
function orderArrayByHand($array)
{
    $order = ['2', '3', '4', '5', '6', '7', '8', '9', 'T', 'J', 'Q', 'K', 'A'];


    // Order array by hands
    foreach ($array as $key => &$hands) {
        usort($hands, function ($a, $b) use ($order) {

            // Max hand legnth
            $length = min(strlen($a), strlen($b));

            for ($i = 0; $i < $length; $i++) {

                $posA = array_search($a[$i], $order);
                $posB = array_search($b[$i], $order);

                if ($posA !== $posB) {
                    return $posA <=> $posB;
                }
            }

            return strlen($a) <=> strlen($b);
        });
    }
    unset($hands);

    return $array;
}

// Calculate total earning based on rank, and bid
function calculateTotalEarning($array)
{
    $rank = 1;
    $totalEarnings = 0;
    foreach ($array as $handType => $hands) {
        foreach ($hands as $hand) {
            $bid = explode(".", $hand)[1];
            $earnings = $rank * $bid;

            $totalEarnings += $earnings;
            $rank++;
        }
    }

    return $totalEarnings;
}


$lines = parseInputFile($filePath);

$typeArray = orderArrayByType($lines);

$orderedArray = orderArrayByHand($typeArray);

$totalEarnings = calculateTotalEarning($orderedArray);

echo $totalEarnings . PHP_EOL;