<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'ReaderStat',
    template: '@App/themes/gian/components/garage/stat-read.html.twig',
)]
final class ReadStat
{
}
