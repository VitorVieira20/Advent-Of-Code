<?php

$filePath = "09/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$flights = [];
$locations = [];

foreach ($lines as $line) {
    preg_match('/(\w+) to (\w+) = (\d+)/', $line, $matches);

    $flights[$matches[1]][$matches[2]] = (int)$matches[3];
    $flights[$matches[2]][$matches[1]] = (int)$matches[3];

    if (!in_array($matches[1], $locations)) {
        $locations[] = $matches[1];
    }
    
    if (!in_array($matches[2], $locations)) {
        $locations[] = $matches[2];
    }
}

function permute($items, $perms = []) {
    if (empty($items)) {
        return [$perms];
    } else {
        $results = [];
        for ($i = 0; $i < count($items); $i++) {
            $newItems = $items;
            $item = array_splice($newItems, $i, 1);
            $results = array_merge($results, permute($newItems, array_merge($perms, $item)));
        }
        return $results;
    }
}

$routes = permute($locations);

$shortestDistance = PHP_INT_MAX;
$shortestRoute = null;

foreach ($routes as $route) {
    $distance = 0;
    for ($i = 0; $i < count($route) - 1; $i++) {
        $from = $route[$i];
        $to = $route[$i + 1];
        $distance += $flights[$from][$to];
    }

    if ($distance < $shortestDistance) {
        $shortestDistance = $distance;
        $shortestRoute = $route;
    }
}

echo $shortestDistance . " => " . implode(" -> ", $shortestRoute) . PHP_EOL;