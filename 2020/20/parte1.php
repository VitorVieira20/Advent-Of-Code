<?php

function parseInput($filePath) {
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $tiles = [];
    $currentTile = null;

    foreach ($lines as $line) {
        if (preg_match('/Tile (\d+):/', $line, $matches)) {
            $currentTile = $matches[1];
            $tiles[$currentTile] = [];
        } elseif ($line !== '') {
            $tiles[$currentTile][] = $line;
        }
    }

    return $tiles;
}

function getBorders($tile) {
    $top = $tile[0];
    $bottom = $tile[count($tile) - 1];
    $left = implode('', array_map(fn($line) => $line[0], $tile));
    $right = implode('', array_map(fn($line) => $line[strlen($line) - 1], $tile));
    return [$top, $right, $bottom, $left];
}

function findNeighbors($tiles) {
    $bordersMap = [];
    $neighbors = [];

    foreach ($tiles as $id => $tile) {
        $borders = getBorders($tile);
        foreach ($borders as $border) {
            $reversed = strrev($border);
            if (!isset($bordersMap[$border])) $bordersMap[$border] = [];
            if (!isset($bordersMap[$reversed])) $bordersMap[$reversed] = [];
            $bordersMap[$border][] = $id;
            $bordersMap[$reversed][] = $id;
        }
    }

    foreach ($tiles as $id => $tile) {
        $borders = getBorders($tile);
        $neighbors[$id] = 0;

        foreach ($borders as $border) {
            $reversed = strrev($border);
            if (count($bordersMap[$border]) > 1 || count($bordersMap[$reversed]) > 1) {
                $neighbors[$id]++;
            }
        }
    }

    return $neighbors;
}

function findCornerTiles($neighbors) {
    return array_keys(array_filter($neighbors, fn($count) => $count == 2));
}

function multiplyCornerIDs($cornerTiles) {
    return array_reduce($cornerTiles, fn($product, $id) => $product * $id, 1);
}

$filePath = "20/input.txt";
$tiles = parseInput($filePath);
$neighbors = findNeighbors($tiles);
$cornerTiles = findCornerTiles($neighbors);
$product = multiplyCornerIDs($cornerTiles);

echo $product . PHP_EOL;
