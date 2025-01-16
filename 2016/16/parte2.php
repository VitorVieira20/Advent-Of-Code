<?php

$input = "01111010110010011";
$size = 35651584;

$result = $input;

while (strlen($result) < $size) {
    $b = "";

    for ($i = strlen($result) - 1; $i >= 0; $i--) {
        $b .= $result[$i] == 1 ? 0 : 1;
    }

    $result = $result . "0" . $b;
}

$cut = strlen($result) - $size;

$checksum = substr($result, 0, -$cut);

while (true) {
    $newChecksum = "";

    for ($i = 0; $i < strlen($checksum); $i += 2) {
        $a = $checksum[$i];
        $b = $checksum[$i + 1];
        $newChecksum .= ($a == $b) ? "1" : "0";
    }

    $checksum = $newChecksum;

    if (strlen($checksum) % 2 !== 0) {
        break;
    }
}

echo $checksum . PHP_EOL;
