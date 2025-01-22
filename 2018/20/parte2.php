<?php

$filePath = "20/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

function solve($regex)
{
    $regex = trim($regex, '^$');
    $map = parseRegex($regex);
    $distances = findDistances($map);

    return count(array_filter($distances, fn($d) => $d >= 1000));
}

function parseRegex($regex)
{
    $stack = [];
    $map = [];
    $x = $y = 0;

    foreach (str_split($regex) as $char) {
        switch ($char) {
            case 'N':
                $map["$x,$y"]['N'] = true;
                $y--;
                $map["$x,$y"]['S'] = true;
                break;
            case 'S':
                $map["$x,$y"]['S'] = true;
                $y++;
                $map["$x,$y"]['N'] = true;
                break;
            case 'E':
                $map["$x,$y"]['E'] = true;
                $x++;
                $map["$x,$y"]['W'] = true;
                break;
            case 'W':
                $map["$x,$y"]['W'] = true;
                $x--;
                $map["$x,$y"]['E'] = true;
                break;
            case '(':
                array_push($stack, [$x, $y]);
                break;
            case '|':
                [$x, $y] = end($stack);
                break;
            case ')':
                [$x, $y] = array_pop($stack);
                break;
        }
    }

    return $map;
}

function findDistances($map)
{
    $distances = [];
    $queue = [[0, 0, 0]];

    while (!empty($queue)) {
        [$x, $y, $d] = array_shift($queue);

        if (isset($distances["$x,$y"])) {
            continue;
        }

        $distances["$x,$y"] = $d;

        foreach (['N' => [0, -1], 'S' => [0, 1], 'E' => [1, 0], 'W' => [-1, 0]] as $dir => [$dx, $dy]) {
            if (!empty($map["$x,$y"][$dir])) {
                $queue[] = [$x + $dx, $y + $dy, $d + 1];
            }
        }
    }

    return $distances;
}


echo solve($lines[0]) . PHP_EOL;
