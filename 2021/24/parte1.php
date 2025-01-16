<?php

$filePath = "24/input.txt";

$lines = array_map('trim', file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
$ops = array_map(fn($line) => explode(" ", $line), $lines);

function search($opIndex, $wValue, $xValue, $yValue, $zValue, $ops, &$cache)
{
    if ($zValue > pow(10, 7)) {
        return [false, ''];
    }

    if ($opIndex >= count($ops)) {
        return [$zValue === 0, ''];
    }

    $cacheKey = implode(",", [$opIndex, $wValue, $xValue, $yValue, $zValue]);
    if (isset($cache[$cacheKey])) {
        return $cache[$cacheKey];
    }

    $values = ['w' => $wValue, 'x' => $xValue, 'y' => $yValue, 'z' => $zValue];

    $op = $ops[$opIndex];

    if ($op[0] === 'inp') {
        for ($d = 9; $d >= 1; $d--) {
            $values[$op[1]] = $d;
            $result = search($opIndex + 1, $values['w'], $values['x'], $values['y'], $values['z'], $ops, $cache);

            if ($result[0]) {
                $cache[$cacheKey] = [true, strval($d) . $result[1]];
                return $cache[$cacheKey];
            }
        }
        $cache[$cacheKey] = [false, ''];
        return $cache[$cacheKey];
    }

    $second = evaluate($op[2], $values);

    if ($op[0] === 'add') {
        $values[$op[1]] += $second;
    } elseif ($op[0] === 'mul') {
        $values[$op[1]] *= $second;
    } elseif ($op[0] === 'div') {
        if ($second == 0) {
            return [false, ''];
        }
        $values[$op[1]] = intval($values[$op[1]] / $second);
    } elseif ($op[0] === 'mod') {
        if ($values[$op[1]] < 0 || $second <= 0) {
            return [false, ''];
        }
        $values[$op[1]] %= $second;
    } elseif ($op[0] === 'eql') {
        $values[$op[1]] = $values[$op[1]] === $second ? 1 : 0;
    }

    $result = search($opIndex + 1, $values['w'], $values['x'], $values['y'], $values['z'], $ops, $cache);
    $cache[$cacheKey] = $result;
    return $result;
}

function evaluate($var, $values)
{
    return isset($values[$var]) ? $values[$var] : intval($var);
}

$cache = [];
$result = search(0, 0, 0, 0, 0, $ops, $cache);
echo $result[1] . PHP_EOL;
