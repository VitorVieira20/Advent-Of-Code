<?php

$filePath = "07/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$nodes = [];
$weights = [];

foreach ($lines as $line) {
    preg_match('/(\w+) \((\d+)\)/', $line, $matches);
    $node = $matches[1];
    $weight = (int)$matches[2];
    $weights[$node] = $weight;

    if (str_contains($line, '->')) {
        $childs = explode(', ', explode(' -> ', $line)[1]);
        $nodes[$node] = $childs;
    } else {
        $nodes[$node] = [];
    }
}

$all = [];
$fathers = array_keys($nodes);

foreach ($nodes as $father => $childs) {
    $all[] = $father;
    foreach ($childs as $child) {
        $all[] = $child;
    }
}

$counts = array_count_values($all);

foreach ($counts as $value => $count) {
    if ($count === 1) {
        $root = $value;
        break;
    }
}

function calculateTowerWeight($node, $nodes, $weights, &$imbalancedNode)
{
    $childWeights = [];

    foreach ($nodes[$node] as $child) {
        $childWeights[$child] = calculateTowerWeight($child, $nodes, $weights, $imbalancedNode);
    }

    if (count(array_unique($childWeights)) > 1 && !$imbalancedNode) {
        $imbalancedNode = findImbalance($childWeights, $weights);
    }

    return array_sum($childWeights) + $weights[$node];
}

function findImbalance($childWeights, $weights)
{
    $counts = array_count_values($childWeights);
    $wrongWeight = array_search(1, $counts);
    $correctWeight = array_search(max($counts), $counts);

    $wrongNode = array_search($wrongWeight, $childWeights);

    $difference = $correctWeight - $wrongWeight;
    $correctedWeight = $weights[$wrongNode] + $difference;

    echo $correctedWeight . PHP_EOL;

    return $wrongNode;
}

$imbalancedNode = null;
calculateTowerWeight($root, $nodes, $weights, $imbalancedNode);
