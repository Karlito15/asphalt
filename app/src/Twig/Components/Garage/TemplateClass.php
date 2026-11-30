<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use App\Domain\Entity\GarageApp;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'TemplateClass',
    template: '@App/themes/gian/components/garage/tpl-class.html.twig',
)]
final class TemplateClass
{
    private const LETTERS = ['S', 'A', 'B', 'C', 'D'];

    public string $letter = 'S';

    public GarageApp $entity;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        ### Autorise extras HTML
        $resolver->setIgnoreUndefined(false);

        ### Obligatoire
        $resolver->setRequired(['letter']);

        ### Types Autorisés
        $resolver->setAllowedTypes('letter', 'string');

        ### Default
        $resolver->setDefault('letter', 'S');

        ### Valeurs Autorisées
        $resolver->setAllowedValues('letter', self::LETTERS);

        return $data;
    }

    /**
     * @return string
     */
    public function getLetter(): string
    {
        return $this->letter;
    }
}
