<?php

$input = "amgozmfv";

$total = 0;
for ($i = 0; $i < 128; $i++) {
    $sum = 0;
    $hash = knotHash("$input-$i") . PHP_EOL;
    for ($j = 0; $j < strlen($hash); $j++) {
        $bin = str_pad(base_convert($hash[$j], 16, 2), 4, '0', STR_PAD_LEFT);
        $sum += substr_count($bin, '1');
    }
    $total += $sum;
}

echo $total . PHP_EOL;

function knotHash($input)
{
    $list = range(0, 255);
    $lengths = array_merge(array_map('ord', str_split($input)), [17, 31, 73, 47, 23]);

    $currentPosition = 0;
    $skipSize = 0;

    for ($round = 0; $round < 64; $round++) {
        foreach ($lengths as $length) {
            $endPosition = $currentPosition + $length;
            $sublist = [];
            for ($i = $currentPosition; $i < $endPosition; $i++) {
                $sublist[] = $list[$i % count($list)];
            }
            $sublist = array_reverse($sublist);

            for ($i = $currentPosition; $i < $endPosition; $i++) {
                $list[$i % count($list)] = array_shift($sublist);
            }

            $currentPosition = ($currentPosition + $length + $skipSize) % count($list);
            $skipSize++;
        }
    }

    $denseHash = [];
    for ($i = 0; $i < 256; $i += 16) {
        $block = array_slice($list, $i, 16);
        $denseHash[] = array_reduce($block, function ($carry, $num) {
            return $carry ^ $num;
        }, 0);
    }

    return implode('', array_map(function ($num) {
        return str_pad(dechex($num), 2, '0', STR_PAD_LEFT);
    }, $denseHash));
}
