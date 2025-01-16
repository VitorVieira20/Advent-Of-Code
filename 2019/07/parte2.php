<?php

function intcode($program, &$inputs, &$pointer)
{
    $output = [];

    while (true) {
        $instruction = str_pad($program[$pointer], 5, '0', STR_PAD_LEFT);
        $opcode = (int)substr($instruction, -2);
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
                if (empty($inputs)) {
                    return $output; // Pausa até receber mais inputs
                }
                $program[$program[$pointer + 1]] = array_shift($inputs);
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

function amplifyWithFeedback($program, $phases)
{
    $amplifiers = [];
    $pointers = [];
    $inputs = [];

    foreach ($phases as $phase) {
        $amplifiers[] = $program;
        $pointers[] = 0;
        $inputs[] = [$phase];
    }

    $inputs[0][] = 0;
    $lastOutput = 0;

    while (true) {
        $halted = true;

        for ($i = 0; $i < count($amplifiers); $i++) {
            $output = intcode($amplifiers[$i], $inputs[$i], $pointers[$i]);

            if (!empty($output)) {
                $halted = false;
                $lastOutput = end($output);
                $inputs[($i + 1) % count($amplifiers)] = array_merge(
                    $inputs[($i + 1) % count($amplifiers)],
                    $output
                );
            }
        }

        if ($halted) {
            break;
        }
    }

    return $lastOutput;
}

function maxThrusterSignal($program, $phaseRange)
{
    $maxSignal = 0;

    foreach (permute($phaseRange) as $phases) {
        $signal = amplifyWithFeedback($program, $phases);
        $maxSignal = max($maxSignal, $signal);
    }

    return $maxSignal;
}

function permute($items, $perms = [])
{
    if (empty($items)) {
        return [$perms];
    }

    $result = [];
    for ($i = 0; $i < count($items); $i++) {
        $newItems = $items;
        $newPerms = $perms;
        [$item] = array_splice($newItems, $i, 1);
        $result = array_merge($result, permute($newItems, array_merge($newPerms, [$item])));
    }
    return $result;
}

$program = explode(',', trim(file_get_contents('07/input.txt')));
$program = array_map('intval', $program);

$maxSignal = maxThrusterSignal($program, range(5, 9));
echo $maxSignal . PHP_EOL;