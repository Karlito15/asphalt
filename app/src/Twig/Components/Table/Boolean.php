<?php

declare(strict_types=1);

namespace App\Twig\Components\Table;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'TableBoolean',
    template: '@App/themes/gian/components/table/boolean.html.twig',
)]
final class Boolean
{
    private bool $value = false;

    /**
     * @param array $data
     * @return array
     */
    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Obligatoire
            ->setRequired('value')

            ### Default
            ->setDefault('value', false)

            ### Types Autorisés
            ->setAllowedTypes('value', 'bool')
        ;

        return $resolver->resolve($data);
    }
}
