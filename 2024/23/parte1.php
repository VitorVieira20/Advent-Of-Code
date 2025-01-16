<?php

$filePath = "23/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$connections = [];

foreach ($lines as $line) {
    [$from, $to] = explode("-", $line);
    $connections[$from][] = $to;
    $connections[$to][] = $from;
}

$triplets = [];
$tripletsSet = [];

foreach ($connections as $node1 => $neighbors) {
    foreach ($neighbors as $node2) {
        if (array_key_exists($node2, $connections)) {
            foreach ($connections[$node2] as $node3) {
                if ($node3 !== $node1 && in_array($node1, $connections[$node3])) {
                    $triplet = [$node1, $node2, $node3];
                    sort($triplet);
                    $serialized = implode("-", $triplet);

                    if (!isset($tripletsSet[$serialized])) {
                        $tripletsSet[$serialized] = true;
                        $triplets[] = $triplet;
                    }
                }
            }
        }
    }
}

$tripletsWithT = array_filter($triplets, function ($triplet) {
    foreach ($triplet as $node) {
        if (str_starts_with($node, "t")) {
            return true;
        }
    }
    return false;
});

echo count($tripletsWithT) . PHP_EOL;