<?php

$input = "awrkjxxr";

function openDoors($input, $path)
{
    $hash = md5("$input$path");
    $doors = [];

    $chars = str_split(substr($hash, 0, 4));

    foreach ($chars as $index => $char) {
        if (in_array($char, ["b", "c", "d", "e", "f"])) {
            if ($index == 0) {
                $doors[] = "U";
            } elseif ($index == 1) {
                $doors[] = "D";
            } elseif ($index == 2) {
                $doors[] = "L";
            } elseif ($index == 3) {
                $doors[] = "R";
            }
        }
    }

    return $doors;
}

$gridSize = 4;

function findLongestPath($input)
{
    $queue = [];
    array_push($queue, [0, 0, ""]);

    $longestPath = 0;

    while (!empty($queue)) {
        [$x, $y, $path] = array_shift($queue);

        if ($x == 3 && $y == 3) {
            $longestPath = max($longestPath, strlen($path));
            continue;
        }

        $doors = openDoors($input, $path);

        foreach ($doors as $door) {
            if ($door == "U" && $x > 0) {
                array_push($queue, [$x - 1, $y, $path . "U"]);
            } elseif ($door == "D" && $x < 3) {
                array_push($queue, [$x + 1, $y, $path . "D"]);
            } elseif ($door == "L" && $y > 0) {
                array_push($queue, [$x, $y - 1, $path . "L"]);
            } elseif ($door == "R" && $y < 3) {
                array_push($queue, [$x, $y + 1, $path . "R"]);
            }
        }
    }

    return $longestPath;
}

$longestPathLength = findLongestPath($input);

echo $longestPathLength . PHP_EOL;
