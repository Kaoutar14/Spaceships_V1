<?php

namespace Spaceships;

class Battle
{
    public function fight(Fleet $a, Fleet $b, int $maxRounds = 50): array
    {
        $damage = [$a->getName() => 0, $b->getName() => 0];
        $rounds = 0;

        while ($rounds < $maxRounds
            && count($a->getAliveShips()) > 0
            && count($b->getAliveShips()) > 0) {
            $rounds++;
            $damage[$a->getName()] += $this->attack($a, $b);
            $damage[$b->getName()] += $this->attack($b, $a);
        }

        $aliveA = count($a->getAliveShips());
        $aliveB = count($b->getAliveShips());

        if ($aliveA > $aliveB) {
            $winner = $a->getName();
        } elseif ($aliveB > $aliveA) {
            $winner = $b->getName();
        } else {
            $winner = "Gelijkspel";
        }

        return [
            'winner' => $winner,
            'rounds' => $rounds,
            'damage' => $damage,
            'alive'  => [$a->getName() => $aliveA, $b->getName() => $aliveB],
        ];
    }

    private function attack(Fleet $attacker, Fleet $defender): int
    {
        $total = 0;

        foreach ($attacker->getAliveShips() as $ship) {
            $targets = $defender->getAliveShips();
            if (count($targets) === 0) {
                break;
            }
            $target = $targets[random_int(0, count($targets) - 1)];
            $dmg = $ship->shoot();
            $target->hit($dmg);
            $total += $dmg;
        }

        return $total;
    }
}