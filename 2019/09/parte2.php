<?php

function intcode($program, $inputs)
{
    $pointer = 0;
    $relativeBase = 0;
    $output = [];

    $program = array_pad($program, 10000, 0);

    while (true) {
        $instruction = str_pad($program[$pointer], 5, '0', STR_PAD_LEFT);
        $opcode = (int) substr($instruction, -2);
        $modes = array_map('intval', str_split(substr($instruction, 0, 3)));
        $modes = array_reverse($modes);

        if ($opcode === 99) {
            break;
        }

        $getParam = function ($offset) use ($program, $pointer, $modes, $relativeBase) {
            $value = $program[$pointer + $offset];
            if ($modes[$offset - 1] === 0) {
                return $program[$value] ?? 0;
            } elseif ($modes[$offset - 1] === 1) {
                return $value;
            } elseif ($modes[$offset - 1] === 2) {
                return $program[$relativeBase + $value] ?? 0;
            }
        };

        $getAddress = function ($offset) use ($program, $pointer, $modes, $relativeBase) {
            $value = $program[$pointer + $offset];
            if ($modes[$offset - 1] === 0) {
                return $value;
            } elseif ($modes[$offset - 1] === 2) {
                return $relativeBase + $value;
            }
        };

        switch ($opcode) {
            case 1:
                $program[$getAddress(3)] = $getParam(1) + $getParam(2);
                $pointer += 4;
                break;

            case 2:
                $program[$getAddress(3)] = $getParam(1) * $getParam(2);
                $pointer += 4;
                break;

            case 3:
                $program[$getAddress(1)] = array_shift($inputs);
                $pointer += 2;
                break;

            case 4:
                $output[] = $getParam(1);
                $pointer += 2;
                break;

            case 5:
                $pointer = $getParam(1) !== 0 ? $getParam(2) : $pointer + 3;
                break;

            case 6:
                $pointer = $getParam(1) === 0 ? $getParam(2) : $pointer + 3;
                break;

            case 7:
                $program[$getAddress(3)] = $getParam(1) < $getParam(2) ? 1 : 0;
                $pointer += 4;
                break;

            case 8:
                $program[$getAddress(3)] = $getParam(1) === $getParam(2) ? 1 : 0;
                $pointer += 4;
                break;

            case 9:
                $relativeBase += $getParam(1);
                $pointer += 2;
                break;

        }
    }

    return [$program, $output];
}

$program = explode(',', trim(file_get_contents('09/input.txt')));
$program = array_map('intval', $program);

[, $output] = intcode($program, [2]);

echo implode(',', $output) . PHP_EOL;