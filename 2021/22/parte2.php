<?php

$file_path = "22/input.txt";

$lines = file($file_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$processed = [];
$total_volume = 0;

function parse_instruction($instruction)
{
    [$action, $ranges] = explode(" ", $instruction);
    $ranges = explode(",", $ranges);

    $x_range = explode("..", substr($ranges[0], 2));
    $y_range = explode("..", substr($ranges[1], 2));
    $z_range = explode("..", substr($ranges[2], 2));

    return [
        "action" => $action,
        "x_range" => [intval($x_range[0]), intval($x_range[1])],
        "y_range" => [intval($y_range[0]), intval($y_range[1])],
        "z_range" => [intval($z_range[0]), intval($z_range[1])]
    ];
}

foreach ($lines as $line) {
    $parsed = parse_instruction($line);
    $action = $parsed["action"];
    $current_cuboid = array_merge($parsed["x_range"], $parsed["y_range"], $parsed["z_range"]);

    $updates = [];

    foreach ($processed as [$existing_cuboid, $sign]) {
        $intersection = intersect($current_cuboid, $existing_cuboid);
        if ($intersection) {
            $updates[] = [$intersection, -$sign];
        }
    }

    if ($action === "on") {
        $updates[] = [$current_cuboid, 1];
    }

    foreach ($updates as [$cuboid, $sign]) {
        $total_volume += $sign * ($cuboid[1] - $cuboid[0] + 1) * ($cuboid[3] - $cuboid[2] + 1) * ($cuboid[5] - $cuboid[4] + 1);
        $processed[] = [$cuboid, $sign];
    }
}

function intersect($cuboid1, $cuboid2)
{
    $x_overlap = [max($cuboid1[0], $cuboid2[0]), min($cuboid1[1], $cuboid2[1])];
    $y_overlap = [max($cuboid1[2], $cuboid2[2]), min($cuboid1[3], $cuboid2[3])];
    $z_overlap = [max($cuboid1[4], $cuboid2[4]), min($cuboid1[5], $cuboid2[5])];

    if ($x_overlap[0] <= $x_overlap[1] && $y_overlap[0] <= $y_overlap[1] && $z_overlap[0] <= $z_overlap[1]) {
        return array_merge($x_overlap, $y_overlap, $z_overlap);
    }
    return null;
}

echo $total_volume . PHP_EOL;
