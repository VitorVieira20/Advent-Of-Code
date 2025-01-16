<?php

$filePath = "14/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$mem = [];
$mask = "";

function generateAddresses($baseAddress, $floatingBits) {
    if (empty($floatingBits)) {
        return [$baseAddress];
    }

    $bit = array_shift($floatingBits);
    $addresses = generateAddresses($baseAddress, $floatingBits);
    $addressesWithBitSet = generateAddresses($baseAddress | (1 << $bit), $floatingBits);

    return array_merge($addresses, $addressesWithBitSet);
}

foreach ($lines as $line) {
    if (str_starts_with($line, 'mask')) {
        $mask = explode(' = ', $line)[1];
    } else {
        preg_match('/mem\[(\d+)\] = (\d+)/', $line, $matches);
        $address = (int) $matches[1];
        $value = (int) $matches[2];

        $floatingBits = [];
        $maskedAddress = 0;
        for ($i = 0; $i < 36; $i++) {
            $bit = 35 - $i;
            if ($mask[$i] === '0') {
                $maskedAddress |= ($address & (1 << $bit));
            } elseif ($mask[$i] === '1') {
                $maskedAddress |= (1 << $bit);
            } elseif ($mask[$i] === 'X') {
                $floatingBits[] = $bit;
            }
        }

        $addresses = generateAddresses($maskedAddress, $floatingBits);
        foreach ($addresses as $addr) {
            $mem[$addr] = $value;
        }
    }
}

$total = array_sum($mem);

echo $total . PHP_EOL;