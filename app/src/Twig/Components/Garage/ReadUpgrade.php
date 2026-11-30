<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(
    name: 'ReaderUpgrade',
    template: '@App/themes/gian/components/garage/upgrade-read.html.twig',
)]
final class ReadUpgrade
{
}
