<?php

function intcodeProgram($program, $inputs = []) {
    $output = [];
    $relativeBase = 0;
    $pointer = 0;

    while (true) {
        $instruction = str_pad($program[$pointer], 5, '0', STR_PAD_LEFT);
        $opcode = (int)substr($instruction, -2);
        $modes = [ (int)$instruction[2], (int)$instruction[1], (int)$instruction[0] ];

        $getParam = function ($offset) use ($program, $pointer, $modes, $relativeBase) {
            $mode = $modes[$offset - 1];
            $value = $program[$pointer + $offset] ?? 0;

            if ($mode === 0) return $program[$value] ?? 0;
            if ($mode === 1) return $value;
            if ($mode === 2) return $program[$relativeBase + $value] ?? 0;
        };

        $writeParam = function ($offset, $value) use (&$program, $pointer, $modes, $relativeBase) {
            $mode = $modes[$offset - 1];
            $address = $program[$pointer + $offset] ?? 0;

            if ($mode === 0) $program[$address] = $value;
            if ($mode === 2) $program[$relativeBase + $address] = $value;
        };

        if ($opcode === 99) break;

        switch ($opcode) {
            case 1:
                $writeParam(3, $getParam(1) + $getParam(2));
                $pointer += 4;
                break;

            case 2:
                $writeParam(3, $getParam(1) * $getParam(2));
                $pointer += 4;
                break;

            case 3:
                if (empty($inputs)) return $output;
                $writeParam(1, array_shift($inputs));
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
                $writeParam(3, $getParam(1) < $getParam(2) ? 1 : 0);
                $pointer += 4;
                break;

            case 8:
                $writeParam(3, $getParam(1) === $getParam(2) ? 1 : 0);
                $pointer += 4;
                break;

            case 9:
                $relativeBase += $getParam(1);
                $pointer += 2;
                break;
        }
    }

    return $output;
}

function parseSpringScript($script) {
    return array_map('ord', str_split($script . "\n"));
}

function executeSpringScript($program, $script) {
    $inputs = parseSpringScript($script);
    $output = intcodeProgram($program, $inputs);

    $result = '';
    foreach ($output as $value) {
        if ($value > 255) {
            echo $value . PHP_EOL;
            return $value;
        }
        $result .= chr($value);
    }

    return -1;
}

$program = array_map('intval', explode(',', file_get_contents('21/input.txt')));

$script = <<<SCRIPT
NOT C J
AND D J
AND H J
NOT B T
AND D T
OR T J
NOT A T
OR T J
RUN
SCRIPT;

executeSpringScript($program, $script);