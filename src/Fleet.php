<?php

namespace Spaceships;

class Fleet
{
    private string $name;
    private array $ships = [];

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function addShip(Spaceship $ship): void
    {
        $this->ships[] = $ship;
    }

    public function getShips(): array
    {
        return $this->ships;
    }

    public function getName(): string
    {
        return $this->name;
    }
        public function getAliveShips(): array
    {
        return array_values(array_filter($this->ships, fn(Spaceship $s) => $s->isAlive));
    }
}