<?php

function intcode($program, $input)
{
    $pointer = 0;
    $output = [];

    while (true) {
        $instruction = str_pad($program[$pointer], 5, '0', STR_PAD_LEFT);
        $opcode = (int) substr($instruction, -2);
        $modes = array_map('intval', str_split(substr($instruction, 0, 3)));
        $modes = array_reverse($modes);

        if ($opcode === 99) {
            break;
        }

        $param = function ($offset) use ($program, $pointer, $modes) {
            $value = $program[$pointer + $offset];
            return $modes[$offset - 1] === 0 ? $program[$value] : $value;
        };

        switch ($opcode) {
            case 1:
                $program[$program[$pointer + 3]] = $param(1) + $param(2);
                $pointer += 4;
                break;

            case 2:
                $program[$program[$pointer + 3]] = $param(1) * $param(2);
                $pointer += 4;
                break;

            case 3:
                $program[$program[$pointer + 1]] = $input;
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
                $program[$program[$pointer + 3]] = $param(1) < $param(2) ? 1 : 0;
                $pointer += 4;
                break;

            case 8:
                $program[$program[$pointer + 3]] = $param(1) === $param(2) ? 1 : 0;
                $pointer += 4;
                break;
        }
    }

    return $output;
}

$input = 5;

$program = explode(',', trim(file_get_contents('05/input.txt')));
$program = array_map('intval', $program);

$output = intcode($program, $input);
$len = count($output) - 1;

echo $output[$len] . PHP_EOL;