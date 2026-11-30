<?php

declare(strict_types=1);

namespace App\Infrastructure\Event\Garage;

final readonly class StatisticalEvent
{
    /**
     * Retourne une liste de lettre pour désigner les Class
     *
     * @return string[]
     */
    public function getClassList(): array
    {
        return ['D', 'C', 'B', 'A', 'S'];
    }
}
