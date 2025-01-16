<?php

$filePath = "09/input.txt";

$line = file($filePath, FILE_IGNORE_NEW_LINES)[0];

function decompressedLength($data)
{
    $pointer = 0;
    $length = 0;

    while ($pointer < strlen($data)) {
        if ($data[$pointer] === '(') {
            $endMarker = strpos($data, ')', $pointer);
            $marker = substr($data, $pointer + 1, $endMarker - $pointer - 1);

            [$numChars, $repeat] = explode('x', $marker);

            $numChars = (int)$numChars;
            $repeat = (int)$repeat;

            $startSequence = $endMarker + 1;
            $sequence = substr($data, $startSequence, $numChars);

            $decompressedSubLength = decompressedLength($sequence);

            $length += $decompressedSubLength * $repeat;

            $pointer = $startSequence + $numChars;
        } else {
            $length++;
            $pointer++;
        }
    }

    return $length;
}

$result = decompressedLength($line);

echo $result . PHP_EOL;