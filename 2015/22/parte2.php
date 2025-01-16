<?php

$spells = [
    'missile' => ['cost' => 53, 'damage' => 4, 'heal' => 0, 'armor' => 0, 'mana' => 0, 'duration' => 0],
    'drain' => ['cost' => 73, 'damage' => 2, 'heal' => 2, 'armor' => 0, 'mana' => 0, 'duration' => 0],
    'shield' => ['cost' => 113, 'damage' => 0, 'heal' => 0, 'armor' => 7, 'mana' => 0, 'duration' => 6],
    'poison' => ['cost' => 173, 'damage' => 3, 'heal' => 0, 'armor' => 0, 'mana' => 0, 'duration' => 6],
    'recharge' => ['cost' => 229, 'damage' => 0, 'heal' => 0, 'armor' => 0, 'mana' => 101, 'duration' => 5]
];

$lines = file("22/input.txt", FILE_IGNORE_NEW_LINES);
$dmg = (int)explode(": ", $lines[1])[1];

define('BOSS_DMG', $dmg);

function applyEffects(&$state, $bossTurn = false)
{
    foreach ($state['active_spells'] as $spell => $duration) {
        $state['boss_hp'] -= $GLOBALS['spells'][$spell]['damage'];
        $state['mana'] += $GLOBALS['spells'][$spell]['mana'];
        $state['hp'] += $GLOBALS['spells'][$spell]['heal'];
        if ($GLOBALS['spells'][$spell]['armor'] > 0 && $bossTurn) {
            $state['hp'] += $GLOBALS['spells'][$spell]['armor'];
        }
        if ($duration > 1) {
            $state['active_spells'][$spell] = $duration - 1;
        } else {
            unset($state['active_spells'][$spell]);
        }
    }
}

function battle()
{
    $lines = file("22/input.txt", FILE_IGNORE_NEW_LINES);
    $hp = (int)explode(": ", $lines[0])[1];

    $states = [
        ['mana' => 500, 'hp' => 50, 'boss_hp' => $hp, 'active_spells' => [], 'spent_mana' => 0]
    ];

    $result = PHP_INT_MAX;

    while (!empty($states)) {
        $state = array_pop($states);
        $state['hp'] -= 1;

        if ($state['hp'] <= 0) {
            continue;
        }

        applyEffects($state);

        if ($state['boss_hp'] <= 0) {
            $result = min($result, $state['spent_mana']);
            continue;
        }

        foreach ($GLOBALS['spells'] as $spell => $spellData) {
            if ($spellData['cost'] <= $state['mana'] && $state['spent_mana'] + $spellData['cost'] < $result && !isset($state['active_spells'][$spell])) {
                $newState = $state;
                $newState['mana'] -= $spellData['cost'];
                $newState['spent_mana'] += $spellData['cost'];
                $newState['active_spells'][$spell] = $spellData['duration'];

                applyEffects($newState, true);

                if ($newState['boss_hp'] <= 0) {
                    $result = min($result, $newState['spent_mana']);
                    continue;
                }

                $newState['hp'] -= BOSS_DMG;

                if ($newState['hp'] > 0) {
                    $states[] = $newState;
                }
            }
        }
    }

    return $result;
}

echo battle() . PHP_EOL;