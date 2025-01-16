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

    $minRed = 0;
    $minGreen = 0;
    $minBlue = 0;

    foreach ($sets as $set) {

        // Split balls
        $balls = explode(",", $set);
        foreach ($balls as $ball) {
            $ballsInformation = explode(" ", trim($ball)); // Eg: ["3", "red"]

            if (count($ballsInformation) < 2) {
                continue;
            }

            $quantity = (int)$ballsInformation[0];
            $color = strtolower($ballsInformation[1]);

            // Get fewest ball
            if ($color === "green" && $quantity > $minGreen) {
                $minGreen = $quantity;
            } elseif ($color === "red" && $quantity > $minRed) {
                $minRed = $quantity;
            } elseif ($color === "blue" && $quantity > $minBlue) {
                $minBlue = $quantity;
            }
        }  
    }

    $power = $minGreen * $minRed * $minBlue;

    $sum += $power;
}

echo $sum . PHP_EOL;
