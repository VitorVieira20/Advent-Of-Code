<?php

function intcode($program, $inputs)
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
                $program[$program[$pointer + 1]] = array_shift($inputs);
                $pointer += 2;
                break;

            case 4:
                $output[] = $param(1);
                $pointer += 2;
                return [$program, $output, $pointer];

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

    return [$program, $output, $pointer];
}

function generatePermutations($items)
{
    if (count($items) <= 1) {
        return [$items];
    }

    $permutations = [];
    foreach ($items as $key => $item) {
        $remainingItems = $items;
        unset($remainingItems[$key]);
        foreach (generatePermutations($remainingItems) as $permutation) {
            $permutations[] = array_merge([$item], $permutation);
        }
    }
    return $permutations;
}

function findMaxThrusterSignal($program)
{
    $maxSignal = 0;
    $phaseSettings = generatePermutations([0, 1, 2, 3, 4]);

    foreach ($phaseSettings as $setting) {
        $inputSignal = 0;

        foreach ($setting as $phase) {
            [, $output] = intcode($program, [$phase, $inputSignal]);
            $inputSignal = $output[0];
        }

        $maxSignal = max($maxSignal, $inputSignal);
    }

    return $maxSignal;
}

$program = explode(',', trim(file_get_contents('07/input.txt')));
$program = array_map('intval', $program);

$maxSignal = findMaxThrusterSignal($program);
echo $maxSignal . PHP_EOL;