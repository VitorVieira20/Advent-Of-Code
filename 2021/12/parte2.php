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

function findPaths($graph, $current, $visited, $path, $smallCaveVisitedTwice) {
    if ($current === 'end') {
        return [implode(',', $path)];
    }

    $paths = [];
    foreach ($graph[$current] as $neighbor) {
        if ($neighbor === 'start') {
            continue;
        }

        if (isSmallCave($neighbor)) {
            $visitCount = isset($visited[$neighbor]) ? $visited[$neighbor] : 0;

            if ($visitCount === 2 || ($visitCount === 1 && $smallCaveVisitedTwice)) {
                continue;
            }
        }

        $newVisited = $visited;
        $newVisited[$neighbor] = ($newVisited[$neighbor] ?? 0) + 1;

        $newSmallCaveVisitedTwice = $smallCaveVisitedTwice || (isSmallCave($neighbor) && ($newVisited[$neighbor] === 2));

        $newPath = $path;
        $newPath[] = $neighbor;

        $paths = array_merge($paths, findPaths($graph, $neighbor, $newVisited, $newPath, $newSmallCaveVisitedTwice));
    
    }

    return $paths;
}

$allPaths = findPaths($graph, 'start', ['start'], ['start'], false);
echo count($allPaths) . PHP_EOL;