<?php

$filePath = "16/input.txt";

$hexadecimal = file($filePath, FILE_IGNORE_NEW_LINES)[0];

function hexToBinary($hexadecimal)
{
    $binary = '';
    foreach (str_split($hexadecimal) as $char) {
        $binary .= str_pad(base_convert($char, 16, 2), 4, '0', STR_PAD_LEFT);
    }
    return $binary;
}

function parsePacket(&$pointer, $binary)
{
    $version = bindec(substr($binary, $pointer, 3));
    $pointer += 3;

    $id = bindec(substr($binary, $pointer, 3));
    $pointer += 3;

    if ($id === 4) {
        $value = '';
        while (true) {
            $group = substr($binary, $pointer, 5);
            $pointer += 5;

            $value .= substr($group, 1);
            if ($group[0] === '0') break;
        }
        return bindec($value);
    } else {
        $lengthTypeId = $binary[$pointer];
        $pointer++;

        $values = [];
        if ($lengthTypeId === '0') {
            $totalLength = bindec(substr($binary, $pointer, 15));
            $pointer += 15;

            $end = $pointer + $totalLength;
            while ($pointer < $end) {
                $values[] = parsePacket($pointer, $binary);
            }
        } else {
            $subPacketCount = bindec(substr($binary, $pointer, 11));
            $pointer += 11;

            for ($i = 0; $i < $subPacketCount; $i++) {
                $values[] = parsePacket($pointer, $binary);
            }
        }

        switch ($id) {
            case 0:
                return array_sum($values);
            case 1:
                return array_product($values);
            case 2:
                return min($values);
            case 3:
                return max($values);
            case 5:
                return $values[0] > $values[1] ? 1 : 0;
            case 6:
                return $values[0] < $values[1] ? 1 : 0;
            case 7:
                return $values[0] === $values[1] ? 1 : 0;
        }
    }

    return 0;
}

$binary = hexToBinary($hexadecimal);
$pointer = 0;

$result = parsePacket($pointer, $binary);

echo $result . PHP_EOL;
