<?php

function parseInput($filePath) {
    $graph = [];
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        list($node, $neighbors) = explode(":", $line);
        $node = trim($node);
        $neighbors = explode(" ", trim($neighbors));

        foreach ($neighbors as $neighbor) {
            $graph[$node][] = $neighbor;
            $graph[$neighbor][] = $node; // Conexão bidirecional
        }
    }

    return $graph;
}

function findConnectedComponents($graph) {
    $visited = [];
    $components = [];

    foreach (array_keys($graph) as $node) {
        if (!isset($visited[$node])) {
            $queue = [$node];
            $component = [];

            while (!empty($queue)) {
                $current = array_shift($queue);
                if (!isset($visited[$current])) {
                    $visited[$current] = true;
                    $component[] = $current;

                    foreach ($graph[$current] as $neighbor) {
                        if (!isset($visited[$neighbor])) {
                            $queue[] = $neighbor;
                        }
                    }
                }
            }

            $components[] = $component;
        }
    }

    return $components;
}

function removeEdges($graph, $edgesToRemove) {
    $newGraph = $graph;

    foreach ($edgesToRemove as $edge) {
        list($a, $b) = $edge;
        $newGraph[$a] = array_filter($newGraph[$a], fn($n) => $n !== $b);
        $newGraph[$b] = array_filter($newGraph[$b], fn($n) => $n !== $a);
    }

    return $newGraph;
}

function maxProductOfGroups($filePath) {
    $graph = parseInput($filePath);

    // Lista de todas as arestas
    $edges = [];
    foreach ($graph as $node => $neighbors) {
        foreach ($neighbors as $neighbor) {
            if (!in_array([$neighbor, $node], $edges)) {
                $edges[] = [$node, $neighbor];
            }
        }
    }

    // Limite de combinações testadas (random sampling)
    $maxCombinations = 10000;
    $maxProduct = 0;

    for ($i = 0; $i < $maxCombinations; $i++) {
        $edgesToRemove = [];
        while (count($edgesToRemove) < 3) {
            $randomEdge = $edges[array_rand($edges)];
            if (!in_array($randomEdge, $edgesToRemove)) {
                $edgesToRemove[] = $randomEdge;
            }
        }

        // Remove as arestas e calcula componentes
        $newGraph = removeEdges($graph, $edgesToRemove);
        $components = findConnectedComponents($newGraph);

        if (count($components) === 2) {
            $size1 = count($components[0]);
            $size2 = count($components[1]);
            $maxProduct = max($maxProduct, $size1 * $size2);
        }
    }

    return $maxProduct;
}

// Arquivo de input
$filePath = "25/input.txt";
echo maxProductOfGroups($filePath) . PHP_EOL;
