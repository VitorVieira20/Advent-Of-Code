<?php

$filePath = "25/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$rules = [];
$initial_state = '';
$steps = 0;

for ($i = 0; $i < count($lines); $i++) {
    $line = $lines[$i];

    if (preg_match('/^Begin in state ([A-Z])\.$/', $line, $matches)) {
        $initial_state = $matches[1];
    } elseif (preg_match('/^Perform a diagnostic checksum after (\d+) steps\.$/', $line, $matches)) {
        $steps = (int)$matches[1];
    } elseif (preg_match('/^In state ([A-Z]):$/', $line, $matches)) {
        $current_state = $matches[1];
        $rules[$current_state] = [];

        for ($j = 0; $j < 2; $j++) {
            $i++;
            preg_match('/^  If the current value is (\d):$/', $lines[$i], $value_match);
            $current_value = (int)$value_match[1];

            $i++;
            preg_match('/^    - Write the value (\d)\.$/', $lines[$i], $write_match);
            $write = (int)$write_match[1];

            $i++;
            preg_match('/^    - Move one slot to the (left|right)\.$/', $lines[$i], $move_match);
            $move = $move_match[1] === 'right' ? 'right' : 'left';

            $i++;
            preg_match('/^    - Continue with state ([A-Z])\.$/', $lines[$i], $next_match);
            $next_state = $next_match[1];

            $rules[$current_state][$current_value] = [
                'write' => $write,
                'move' => $move,
                'next' => $next_state,
            ];
        }
    }
}

function run_turing_machine($initial_state, $steps, $rules)
{
    $tape = [];
    $cursor = 0;
    $state = $initial_state;

    for ($i = 0; $i < $steps; $i++) {
        $current_value = $tape[$cursor] ?? 0;

        $rule = $rules[$state][$current_value];

        $tape[$cursor] = $rule['write'];
        $cursor += $rule['move'] === 'right' ? 1 : -1;
        $state = $rule['next'];
    }

    return array_sum($tape);
}

$checksum = run_turing_machine($initial_state, $steps, $rules);

echo $checksum . PHP_EOL;
