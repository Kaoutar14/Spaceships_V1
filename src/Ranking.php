<?php

namespace Spaceships;

class Ranking
{
    public function calculate(array $result): array
    {
        $scores = [];

        foreach ($result['damage'] as $name => $damage) {
            $score = $damage + 20 * $result['alive'][$name];

            if ($name === $result['winner']) {
                $score += 100;
            }

            $scores[$name] = $score;
        }

        arsort($scores);

        return $scores;
    }
}