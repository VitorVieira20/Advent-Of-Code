<?php

$filePath = "17/input.txt";

$program = array_map('intval', explode(',', trim(file_get_contents($filePath))));

function intcode($program, $input = [])
{
    $output = [];
    $i = 0;
    $relativeBase = 0;
    while (true) {
        $opcode = $program[$i] % 100;
        $modes = [
            (int)($program[$i] / 100) % 10,
            (int)($program[$i] / 1000) % 10,
            (int)($program[$i] / 10000) % 10,
        ];

        $getParam = function ($index) use ($program, $i, $modes, $relativeBase) {
            $mode = $modes[$index - 1];
            $value = $program[$i + $index] ?? 0;
            if ($mode === 0) return $program[$value] ?? 0;
            if ($mode === 1) return $value;
            if ($mode === 2) return $program[$relativeBase + $value] ?? 0;
            return 0;
        };

        $writeParam = function ($index, $value) use (&$program, $i, $modes, $relativeBase) {
            $mode = $modes[$index - 1];
            $position = $program[$i + $index] ?? 0;
            if ($mode === 2) $position += $relativeBase;
            $program[$position] = $value;
        };

        if ($opcode === 99) break;

        if ($opcode === 1) {
            $writeParam(3, $getParam(1) + $getParam(2));
            $i += 4;
        } elseif ($opcode === 2) {
            $writeParam(3, $getParam(1) * $getParam(2));
            $i += 4;
        } elseif ($opcode === 3) {
            $writeParam(1, array_shift($input));
            $i += 2;
        } elseif ($opcode === 4) {
            $output[] = $getParam(1);
            $i += 2;
        } elseif ($opcode === 5) {
            $i = $getParam(1) !== 0 ? $getParam(2) : $i + 3;
        } elseif ($opcode === 6) {
            $i = $getParam(1) === 0 ? $getParam(2) : $i + 3;
        } elseif ($opcode === 7) {
            $writeParam(3, $getParam(1) < $getParam(2) ? 1 : 0);
            $i += 4;
        } elseif ($opcode === 8) {
            $writeParam(3, $getParam(1) === $getParam(2) ? 1 : 0);
            $i += 4;
        } elseif ($opcode === 9) {
            $relativeBase += $getParam(1);
            $i += 2;
        }
    }

    return $output;
}

$programCopy = $program;
$output = intcode($programCopy);
$map = implode('', array_map('chr', $output));
$rows = explode("\n", trim($map));
$height = count($rows);
$width = strlen($rows[0]);

$alignmentSum = 0;

for ($y = 1; $y < $height - 1; $y++) {
    for ($x = 1; $x < $width - 1; $x++) {
        if (
            $rows[$y][$x] === '#' &&
            $rows[$y - 1][$x] === '#' &&
            $rows[$y + 1][$x] === '#' &&
            $rows[$y][$x - 1] === '#' &&
            $rows[$y][$x + 1] === '#'
        ) {
            $alignmentSum += $x * $y;
        }
    }
}

echo $alignmentSum . PHP_EOL;