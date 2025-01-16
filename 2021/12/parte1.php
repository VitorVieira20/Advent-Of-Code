<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$graph = [];
foreach ($lines as $line) {
    [$a, $b] = explode('-', $line);
    $graph[$a][] = $b;
    $graph[$b][] = $a;
}

function isSmallCave($cave) {
    return ctype_lower($cave);
}

function findPaths($graph, $current, $visited, $path) {
    if ($current === 'end') {
        return [implode(',', $path)];
    }

    $paths = [];
    foreach ($graph[$current] as $neighbor) {
        if ($neighbor === 'start') {
            continue;
        }

        if (isSmallCave($neighbor) && in_array($neighbor, $visited)) {
            continue;
        }

        $newVisited = $visited;
        if (isSmallCave($neighbor)) {
            $newVisited[] = $neighbor;
        }
        $newPath = $path;
        $newPath[] = $neighbor;

        $paths = array_merge($paths, findPaths($graph, $neighbor, $newVisited, $newPath));
    }

    return $paths;
}

$allPaths = findPaths($graph, 'start', ['start'], ['start']);

echo count($allPaths) . PHP_EOL;