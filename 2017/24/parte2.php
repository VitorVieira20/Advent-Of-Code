<?php

$filePath = '24/input.txt';

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$components = [];
foreach ($lines as $line) {
    [$x, $y] = explode('/', $line);
    $components[] = [(int)$x, (int)$y];
}

$bridges = find_bridges($components);

function find_bridges($components, $current_port = 0, $used = [])
{
    $bridges = [];

    foreach ($components as $index => $component) {
        if (in_array($index, $used)) {
            continue;
        }

        [$x, $y] = $component;

        if ($x === $current_port || $y === $current_port) {
            $next_port = ($x === $current_port) ? $y : $x;
            $new_used = array_merge($used, [$index]);

            $sub_bridges = find_bridges($components, $next_port, $new_used);

            foreach ($sub_bridges as $bridge) {
                $bridges[] = array_merge([$component], $bridge);
            }

            $bridges[] = [$component];
        }
    }

    return $bridges;
}

function bridge_strength($bridge)
{
    $strength = 0;
    foreach ($bridge as [$x, $y]) {
        $strength += $x + $y;
    }
    return $strength;
}

function longest_bridge($bridges)
{
    $max_length = 0;
    $max_strength = 0;

    foreach ($bridges as $bridge) {
        $length = count($bridge);
        $strength = bridge_strength($bridge);

        if ($length > $max_length || ($length === $max_length && $strength > $max_strength)) {
            $max_length = $length;
            $max_strength = $strength;
        }
    }

    return $max_strength;
}

echo longest_bridge($bridges) . PHP_EOL;
