<?php

$filePath = "16/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$valves = [];
$tunnels = [];

foreach ($lines as $line) {
    [$info, $connections] = explode("; ", $line);
    
    preg_match('/Valve (\w+) has flow rate=(-?\d+)/', $info, $matches);
    preg_match('/valves? (.+)/', $connections, $connectionMatches);
    $connectedValves = array_map('trim', explode(", ", $connectionMatches[1]));
    
    $valves[$matches[1]] = [
        'rate' => (int)$matches[2],
        'connections' => $connectedValves
    ];
    $tunnels[$matches[1]] = $connectedValves;
}

$dists = [];
$nonempty = [];

foreach ($valves as $valve => $data) {
    if ($valve != "AA" && !$data['rate']) {
        continue;
    }

    if ($valve != "AA") {
        $nonempty[] = $valve;
    }
    
    $dists[$valve] = ["AA" => 0];
    $visited = [$valve];
    $queue = [[$valve, 0]];
    
    while ($queue) {
        [$position, $distance] = array_shift($queue);
        foreach ($tunnels[$position] as $neighbor) {
            if (!in_array($neighbor, $visited)) {
                $visited[] = $neighbor;
                if ($valves[$neighbor]['rate']) {
                    $dists[$valve][$neighbor] = $distance + 1;
                }
                $queue[] = [$neighbor, $distance + 1];
            }
        }
    }
    unset($dists[$valve][$valve]);
    unset($dists[$valve]["AA"]);
}

$indices = [];
foreach ($nonempty as $index => $valve) {
    $indices[$valve] = $index;
}

$cache = [];

function dfs($time, $valve, $bitmask) {
    global $dists, $valves, $indices, $cache;
    
    if (isset($cache[$time][$valve][$bitmask])) {
        return $cache[$time][$valve][$bitmask];
    }
    
    $maxval = 0;
    
    foreach ($dists[$valve] as $neighbor => $dist) {
        $bit = 1 << $indices[$neighbor];
        
        if ($bitmask & $bit) {
            continue;
        }
        
        $remtime = $time - $dist - 1;
        if ($remtime <= 0) {
            continue;
        }
        
        $maxval = max($maxval, dfs($remtime, $neighbor, $bitmask | $bit) + $valves[$neighbor]['rate'] * $remtime);
    }
    
    $cache[$time][$valve][$bitmask] = $maxval;
    
    return $maxval;
}

$b = (1 << count($nonempty)) - 1;

$m = 0;

for ($i = 0; $i <= ($b + 1) / 2; $i++) {
    $m = max($m, dfs(26, "AA", $i) + dfs(26, "AA", $b ^ $i));
}

echo $m . PHP_EOL;