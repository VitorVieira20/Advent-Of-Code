<?php

function createProgramState(string $program): array
{
    $memory = array_map('intval', explode(",", $program));
    $memory[0] = 2;
    return [
        "memory" => $memory,
        "done" => false,
        "eip" => 0,
        "rel_base" => 0,
        "score" => 0,
        "ball_pos" => 0,
        "paddle_pos" => 0
    ];
}

function getParam(array &$state, string $mode, int $reg): int
{
    $value = $state["memory"][$state["eip"] + $reg] ?? 0;

    if ($mode === "0") {
        return $state["memory"][$value] ?? 0;
    } elseif ($mode === "1") {
        return $value;
    } else {
        return $state["memory"][$state["rel_base"] + $value] ?? 0;
    }
}

function getAddress(array &$state, string $mode, int $reg): int
{
    $value = $state["memory"][$state["eip"] + $reg] ?? 0;

    if ($mode === "0") {
        return $value;
    } else {
        return $state["rel_base"] + $value;
    }
}

function compute(array &$state, ?int $input = null): ?int
{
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

                if ($output === -1) {
                    $output2 = getParam($state, $mode2, 2);
                    if ($output2 === 0) {
                        $state["score"] = getParam($state, $mode3, 3);
                    }
                }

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

function getJoystickInput(array &$state): int
{
    if ($state["ball_pos"] > $state["paddle_pos"]) {
        return 1;
    } elseif ($state["ball_pos"] < $state["paddle_pos"]) {
        return -1;
    } else {
        return 0;
    }
}

function playGame(string $program): int
{
    $state = createProgramState($program);
    $tiles = [];

    while (!$state["done"]) {
        $x = compute($state, getJoystickInput($state));
        $y = compute($state, null);
        $tileId = compute($state, null);

        if ($x === null || $y === null || $tileId === null) {
            break;
        }

        if ($x === -1 && $y === 0) {
            $state["score"] = $tileId;
        } else {
            $tiles["$x,$y"] = $tileId;
        }

        if ($tileId === 4) {
            $state["ball_pos"] = $x;
        } elseif ($tileId === 3) {
            $state["paddle_pos"] = $x;
        }
    }

    return $state["score"];
}

$filePath = "13/input.txt";

$program = file($filePath, FILE_IGNORE_NEW_LINES)[0];

$score = playGame($program);

echo $score . PHP_EOL;
