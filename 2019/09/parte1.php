<?php

function intcode(&$program, $inputs)
{
    $pointer = 0;
    $relativeBase = 0;
    $output = [];

    $memory = &$program;

    while (true) {
        $instruction = str_pad($memory[$pointer] ?? 0, 5, '0', STR_PAD_LEFT);
        $opcode = (int) substr($instruction, -2);
        $modes = array_reverse(array_map('intval', str_split(substr($instruction, 0, 3))));

        if ($opcode === 99) {
            break;
        }

        $param = function ($offset) use ($memory, $pointer, $modes, $relativeBase) {
            $mode = $modes[$offset - 1] ?? 0;
            $value = $memory[$pointer + $offset] ?? 0;

            if ($mode === 0) {
                return $memory[$value] ?? 0;
            } elseif ($mode === 1) {
                return $value;
            } elseif ($mode === 2) {
                return $memory[$value + $relativeBase] ?? 0;
            }
            return 0;
        };

        $address = function ($offset) use ($memory, $pointer, $modes, $relativeBase) {
            $mode = $modes[$offset - 1] ?? 0;
            $value = $memory[$pointer + $offset] ?? 0;

            if ($mode === 0) {
                return $value;
            } elseif ($mode === 2) {
                return $value + $relativeBase;
            }
            return 0;
        };

        switch ($opcode) {
            case 1:
                $memory[$address(3)] = $param(1) + $param(2);
                $pointer += 4;
                break;

            case 2:
                $memory[$address(3)] = $param(1) * $param(2);
                $pointer += 4;
                break;

            case 3:
                $memory[$address(1)] = array_shift($inputs);
                $pointer += 2;
                break;

            case 4:
                $output[] = $param(1);
                $pointer += 2;
                break;

            case 5:
                $pointer = $param(1) !== 0 ? $param(2) : $pointer + 3;
                break;

            case 6:
                $pointer = $param(1) === 0 ? $param(2) : $pointer + 3;
                break;

            case 7:
                $memory[$address(3)] = $param(1) < $param(2) ? 1 : 0;
                $pointer += 4;
                break;

            case 8:
                $memory[$address(3)] = $param(1) === $param(2) ? 1 : 0;
                $pointer += 4;
                break;

            case 9:
                $relativeBase += $param(1);
                $pointer += 2;
                break;

        }
    }

    return $output;
}

$program = explode(',', trim(file_get_contents('09/input.txt')));
$program = array_map('intval', $program);

$output = intcode($program, [1]);

echo implode(',', $output) . PHP_EOL;