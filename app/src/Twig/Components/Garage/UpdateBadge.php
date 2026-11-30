<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'UpdateBadge',
    template: '@App/themes/gian/components/garage/update-badge.html.twig',
)]
final class UpdateBadge
{
    public bool $value;

    public string $label;

    public string $icon;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired([
                'value',
                'label',
                'icon',
            ])

            ### Default
            ->setDefault('value', false)
            ->setDefault('icon', 'fa-house')

            ### Types Autorisés
            ->setAllowedTypes('value', 'bool')
            ->setAllowedTypes('label', 'string')
            ->setAllowedTypes('icon', 'string')
        ;

        return $resolver->resolve($data);
    }

    /**
     * @return bool
     */
    public function isValue(): bool
    {
        return $this->value;
    }

    /**
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * @return string
     */
    public function getIcon(): string
    {
        return $this->icon;
    }
}
