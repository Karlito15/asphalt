<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'ReaderRank',
    template: '@App/themes/gian/components/garage/rank-read.html.twig',
)]
final class ReadRank
{
}
