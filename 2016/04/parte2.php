<?php

$filePath = "04/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$rooms = [];

foreach ($lines as $line) {
    preg_match('/([a-z-]+)-(\d+)\[([a-z]+)\]/', $line, $matches);

    $word = str_split(str_replace('-', '', $matches[1]));

    $chars = [];

    for ($i = 0; $i < count($word); $i++) {
        if (isset($chars[$word[$i]])) {
            $chars[$word[$i]]++;
        } else {
            $chars[$word[$i]] = 1;
        }
    }

    uksort($chars, function ($a, $b) use ($chars) {
        if ($chars[$a] === $chars[$b]) {
            return strcmp($a, $b);
        }
        return $chars[$b] - $chars[$a];
    });

    $rooms[] = [$matches[1], $matches[2], $matches[3], $chars];
}

function decryptRoomName($name, $sectorId) {
    $decrypted = '';
    $shift = (int) $sectorId % 26;

    for ($i = 0; $i < strlen($name); $i++) {
        $char = $name[$i];
        if ($char === '-') {
            $decrypted .= ' ';
        } else {
            $decrypted .= chr(((ord($char) - 97 + $shift) % 26) + 97);
        }
    }

    return $decrypted;
}

foreach ($rooms as $room) {
    $encryptedName = $room[0];
    $sectorId = $room[1];

    $decryptedName = decryptRoomName($encryptedName, $sectorId);

    if (str_starts_with($decryptedName, 'northpole')) {
        break;
    }
}

echo $sectorId . PHP_EOL;
