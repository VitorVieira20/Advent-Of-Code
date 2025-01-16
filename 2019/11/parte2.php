<?php

function createProgramState(string $program): array {
    $memory = array_map('intval', explode(",", $program));
    return [
        "memory" => $memory,
        "done" => false,
        "eip" => 0,
        "rel_base" => 0,
    ];
}

function getParam(array &$state, string $mode, int $reg): int {
    $value = $state["memory"][$state["eip"] + $reg] ?? 0;

    if ($mode === "0") {
        return $state["memory"][$value] ?? 0;
    } elseif ($mode === "1") {
        return $value;
    } else {
        return $state["memory"][$state["rel_base"] + $value] ?? 0;
    }
}

function getAddress(array &$state, string $mode, int $reg): int {
    $value = $state["memory"][$state["eip"] + $reg] ?? 0;

    if ($mode === "0") {
        return $value;
    } else {
        return $state["rel_base"] + $value;
    }
}

function compute(array &$state, ?int $input = null): ?int {
    while (true) {
        $inst = str_pad((string) ($state["memory"][$state["eip"]] ?? 0), 5, "0", STR_PAD_LEFT);
        $op = intval(substr($inst, -2));
        $mode3 = $inst[0];
        $mode2 = $inst[1];
        $mode1 = $inst[2];

        switch ($op) {
            case 1:
                $addr = getAddress($state, $mode3, 3);
                $state["memory"][$addr] = getParam($state, $mode1, 1) + getParam($state, $mode2, 2);
                $state["eip"] += 4;
                break;
            case 2:
                $addr = getAddress($state, $mode3, 3);
                $state["memory"][$addr] = getParam($state, $mode1, 1) * getParam($state, $mode2, 2);
                $state["eip"] += 4;
                break;
            case 3:
                if ($input === null) {
                    return null;
                }
                $addr = getAddress($state, $mode1, 1);
                $state["memory"][$addr] = $input;
                $state["eip"] += 2;
                $input = null;
                break;
            case 4:
                $output = getParam($state, $mode1, 1);
                $state["eip"] += 2;
                return $output;
            case 5:
                if (getParam($state, $mode1, 1) !== 0) {
                    $state["eip"] = getParam($state, $mode2, 2);
                } else {
                    $state["eip"] += 3;
                }
                break;
            case 6:
                if (getParam($state, $mode1, 1) === 0) {
                    $state["eip"] = getParam($state, $mode2, 2);
                } else {
                    $state["eip"] += 3;
                }
                break;
            case 7:
                $addr = getAddress($state, $mode3, 3);
                $state["memory"][$addr] = (getParam($state, $mode1, 1) < getParam($state, $mode2, 2)) ? 1 : 0;
                $state["eip"] += 4;
                break;
            case 8:
                $addr = getAddress($state, $mode3, 3);
                $state["memory"][$addr] = (getParam($state, $mode1, 1) === getParam($state, $mode2, 2)) ? 1 : 0;
                $state["eip"] += 4;
                break;
            case 9:
                $state["rel_base"] += getParam($state, $mode1, 1);
                $state["eip"] += 2;
                break;
            case 99:
                $state["done"] = true;
                return null;
        }
    }
}

function turnRobot(array $velocity, int $direction): array {
    $turns = [
        0 => [
            "0,1" => [-1, 0],
            "-1,0" => [0, -1],
            "0,-1" => [1, 0],
            "1,0" => [0, 1],
        ],
        1 => [
            "0,1" => [1, 0],
            "1,0" => [0, -1],
            "0,-1" => [-1, 0],
            "-1,0" => [0, 1],
        ]
    ];

    $key = implode(",", $velocity);
    return $turns[$direction][$key];
}

function paintRobot(string $program, int $startColor = 0): array {
    $panels = [];
    $panels["0,0"] = $startColor;
    $position = [0, 0];
    $velocity = [0, 1];

    $state = createProgramState($program);

    while (!$state["done"]) {
        $key = implode(",", $position);
        $currentColor = $panels[$key] ?? 0;

        $newColor = compute($state, $currentColor);
        $direction = compute($state, null);

        if ($newColor === null || $direction === null) {
            break;
        }

        $panels[$key] = $newColor;
        $velocity = turnRobot($velocity, $direction);
        $position[0] += $velocity[0];
        $position[1] += $velocity[1];
    }

    return $panels;
}

function drawPanels(array $panels): void {
    $minX = $minY = PHP_INT_MAX;
    $maxX = $maxY = PHP_INT_MIN;

    foreach ($panels as $key => $color) {
        [$x, $y] = explode(",", $key);
        $x = (int) $x;
        $y = (int) $y;

        $minX = min($minX, $x);
        $maxX = max($maxX, $x);
        $minY = min($minY, $y);
        $maxY = max($maxY, $y);
    }

    for ($y = $maxY; $y >= $minY; $y--) {
        for ($x = $minX; $x <= $maxX; $x++) {
            echo ($panels["$x,$y"] ?? 0) === 1 ? "█" : " ";
        }
        echo PHP_EOL;
    }
}

$filePath = "11/input.txt";

$program = file($filePath, FILE_IGNORE_NEW_LINES)[0];

$panels = paintRobot($program, 1);

drawPanels($panels);