<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use App\Domain\Entity\GarageStatus;
use App\Domain\Entity\GarageStatusControl;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'ReadBadge',
    template: '@App/themes/gian/components/garage/read-badge.html.twig',
)]
final class ReadBadge
{
    public bool $value;

    public string $label;

    public string $icon;

    public string $color;

    public string $background;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired(['value', 'label', 'icon', 'color', 'background'])

            ### Default
            ->setDefault('value', false)
            ->setDefault('icon', 'fa-house')

            ### Types Autorisés
            ->setAllowedTypes('value', 'bool')
            ->setAllowedTypes('label', 'string')
            ->setAllowedTypes('icon', 'string')
            ->setAllowedTypes('color', 'string')
            ->setAllowedTypes('background', 'string')
        ;

        return $resolver->resolve($data);
    }
}
