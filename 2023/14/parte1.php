<?php

$grid = explode("\n", trim(file_get_contents("14/input.txt")));

$transposedGrid = [];
$rows = count($grid);
$cols = strlen($grid[0]);

for ($col = 0; $col < $cols; $col++) {
    $transposedRow = '';
    for ($row = 0; $row < $rows; $row++) {
        $transposedRow .= $grid[$row][$col];
    }
    $transposedGrid[] = $transposedRow;
}

foreach ($transposedGrid as &$row) {
    $groups = explode("#", $row);

    foreach ($groups as &$group) {
        $characters = str_split($group);
        rsort($characters);
        $group = implode("", $characters);
    }

    $row = implode("#", $groups);
}
unset($row);

$finalGrid = [];
for ($row = 0; $row < $rows; $row++) {
    $transposedRow = '';
    for ($col = 0; $col < $cols; $col++) {
        $transposedRow .= $transposedGrid[$col][$row];
    }
    $finalGrid[] = $transposedRow;
}

$result = 0;
foreach ($finalGrid as $r => $row) {
    $result += substr_count($row, "O") * ($rows - $r);
}

echo $result . PHP_EOL;
