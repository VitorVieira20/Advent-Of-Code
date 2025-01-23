<?php

$input = "amgozmfv";

$grid = [];

for ($i = 0; $i < 128; $i++) {
    $hash = knotHash("$input-$i");
    $bin = "";
    for ($j = 0; $j < strlen($hash); $j++) {
        $bin .= str_pad(base_convert($hash[$j], 16, 2), 4, '0', STR_PAD_LEFT);
    }
    $grid[] = str_split($bin);
}

echo countRegions($grid) . PHP_EOL;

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

function countRegions(&$grid)
{
    $rows = count($grid);
    $cols = count($grid[0]);
    $regions = 0;

    function exploreRegion(&$grid, $r, $c, $rows, $cols)
    {
        if ($r < 0 || $r >= $rows || $c < 0 || $c >= $cols || $grid[$r][$c] != '1') {
            return;
        }

        $grid[$r][$c] = '0';

        exploreRegion($grid, $r + 1, $c, $rows, $cols);
        exploreRegion($grid, $r - 1, $c, $rows, $cols);
        exploreRegion($grid, $r, $c + 1, $rows, $cols);
        exploreRegion($grid, $r, $c - 1, $rows, $cols);
    }

    for ($r = 0; $r < $rows; $r++) {
        for ($c = 0; $c < $cols; $c++) {
            if ($grid[$r][$c] == '1') {
                $regions++;
                exploreRegion($grid, $r, $c, $rows, $cols);
            }
        }
    }

    return $regions;
}
