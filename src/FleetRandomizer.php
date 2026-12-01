<?php
namespace Spaceships;
 
class FleetRandomizer 
{
    public function generate(string $name, int $size): Fleet
    {
        $types = [Spaceship::class, FighterShip::class, BomberShip::class];

        $fleet = new Fleet ($name);

        for ($i = 0; $i < $size; $i++){
            $type = $types[random_int(0, count($types) -1)];

            $fleet->addShip(new $type());
            }
        return $fleet;
    }
}