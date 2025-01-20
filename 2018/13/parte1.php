<?php

$filePath = "13/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];
$carts = [];

$rows = count($lines);
$cols = strlen($lines[0]);

for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        if (in_array($lines[$r][$c], ['<', '>', 'v', '^'])) {
            $carts["$r,$c"] = ["face" => $lines[$r][$c], "turn" => 0, "moved" => false];

            if ($lines[$r][$c] === '<' || $lines[$r][$c] === '>') {
                $grid[$r][$c] = '-';
            } elseif ($lines[$r][$c] === 'v' || $lines[$r][$c] === '^') {
                $grid[$r][$c] = '|';
            }
        } else {
            $grid[$r][$c] = $lines[$r][$c];
        }
    }
}

$turns = [
    '>' => ['^', '>', 'v'],
    '<' => ['v', '<', '^'],
    'v' => ['>', 'v', '<'],
    '^' => ['<', '^', '>']
];

while (true) {
    for ($r = 0; $r < $rows; $r++) {
        for ($c = 0; $c < $cols; $c++) {
            if (isset($carts["$r,$c"]) && $carts["$r,$c"]["moved"] === false) {
                $face = $carts["$r,$c"]["face"];
                $turn = $carts["$r,$c"]["turn"];

                if ($face === '>') {
                    $nc = $c + 1;
                    if (isset($carts["$r,$nc"])) {
                        echo "$nc,$r" . PHP_EOL;
                        exit;
                    }

                    if ($grid[$r][$nc] === '-') {
                        unset($carts["$r,$c"]);
                        $carts["$r,$nc"] = ["face" => '>', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$r][$nc] === '/') {
                        unset($carts["$r,$c"]);
                        $carts["$r,$nc"] = ["face" => '^', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$r][$nc] === '\\') {
                        unset($carts["$r,$c"]);
                        $carts["$r,$nc"] = ["face" => 'v', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$r][$nc] === '+') {
                        unset($carts["$r,$c"]);
                        $face = $turns[$face][$turn];
                        $carts["$r,$nc"] = ["face" => $face, "turn" => ($turn + 1) % 3, "moved" => true];
                    }
                } elseif ($face === '<') {
                    $nc = $c - 1;
                    if (isset($carts["$r,$nc"])) {
                        echo "$nc,$r" . PHP_EOL;
                        exit;
                    }

                    if ($grid[$r][$nc] === '-') {
                        unset($carts["$r,$c"]);
                        $carts["$r,$nc"] = ["face" => '<', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$r][$nc] === '/') {
                        unset($carts["$r,$c"]);
                        $carts["$r,$nc"] = ["face" => 'v', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$r][$nc] === '\\') {
                        unset($carts["$r,$c"]);
                        $carts["$r,$nc"] = ["face" => '^', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$r][$nc] === '+') {
                        unset($carts["$r,$c"]);
                        $face = $turns[$face][$turn];
                        $carts["$r,$nc"] = ["face" => $face, "turn" => ($turn + 1) % 3, "moved" => true];
                    }
                } elseif ($face === '^') {
                    $nr = $r - 1;
                    if (isset($carts["$nr,$c"])) {
                        echo "$c,$nr" . PHP_EOL;
                        exit;
                    }

                    if ($grid[$nr][$c] === '|') {
                        unset($carts["$r,$c"]);
                        $carts["$nr,$c"] = ["face" => '^', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$nr][$c] === '/') {
                        unset($carts["$r,$c"]);
                        $carts["$nr,$c"] = ["face" => '>', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$nr][$c] === '\\') {
                        unset($carts["$r,$c"]);
                        $carts["$nr,$c"] = ["face" => '<', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$nr][$c] === '+') {
                        unset($carts["$r,$c"]);
                        $face = $turns[$face][$turn];
                        $carts["$nr,$c"] = ["face" => $face, "turn" => ($turn + 1) % 3, "moved" => true];
                    }
                } elseif ($face === 'v') {
                    $nr = $r + 1;
                    if (isset($carts["$nr,$c"])) {
                        echo "$c,$nr" . PHP_EOL;
                        exit;
                    }

                    if ($grid[$nr][$c] === '|') {                        
                        unset($carts["$r,$c"]);
                        $carts["$nr,$c"] = ["face" => 'v', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$nr][$c] === '/') {
                        unset($carts["$r,$c"]);
                        $carts["$nr,$c"] = ["face" => '<', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$nr][$c] === '\\') {
                        unset($carts["$r,$c"]);
                        $carts["$nr,$c"] = ["face" => '>', "turn" => $turn, "moved" => true];
                    } elseif ($grid[$nr][$c] === '+') {
                        unset($carts["$r,$c"]);
                        $face = $turns[$face][$turn];
                        $carts["$nr,$c"] = ["face" => $face, "turn" => ($turn + 1) % 3, "moved" => true];
                    }
                }
            }
        }
    }

    foreach ($carts as $key => $cart) {
        $carts[$key]["moved"] = false;
    }

}
