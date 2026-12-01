<?php

namespace Spaceships;

class Fleet
{
    public array $ships = [];
    public function addShip(Spaceship $ship): void
    {
        $this->ships[] = $ship;
    }
}
