<?php

$filePath = '02/input.txt';

// Parse Games data from input file
function parseGames($filePath)
{
    if (!file_exists($filePath)) {
        throw new Exception("Error: File does not exist.");
    }
    
    $file = fopen($filePath, 'r');

    $games = [];

    while (($line = fgets($file)) !== false) {

        // Split game and sets
        $game = explode(':', $line);

        // Get game id
        $gameId = str_replace("Game ", "", trim($game[0]));

        // Store Game Id an it's sets
        $games[$gameId] = trim($game[1]);
    }

    fclose($file);

    return $games;
}

$games = parseGames($filePath);
$sum = 0;

foreach ($games as $id => $value) {

    // Split sets
    $sets = explode(";", $value);
    $possible = true;

    foreach ($sets as $set) {
        $reds = 0;
        $greens = 0;
        $blues = 0;

        // Split balls
        $balls = explode(",", $set);
        foreach ($balls as $ball) {
            $ballsInformation = explode(" ", trim($ball)); // Eg: ["3", "red"]

            if (count($ballsInformation) < 2) {
                continue;
            }

            $quantity = (int)$ballsInformation[0];
            $color = strtolower($ballsInformation[1]);

            if ($color === "green") {
                $greens += $quantity;
            } elseif ($color === "red") {
                $reds += $quantity;
            } elseif ($color === "blue") {
                $blues += $quantity;
            }

            // See if the set is possible
            if ($reds > 12 || $greens > 13 || $blues > 14) {
                $possible = false;
                break 2;
            }
        }
    }

    if ($possible) {
        $sum += (int)$id;
    }
}

echo $sum . PHP_EOL;
