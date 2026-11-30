<?php

declare(strict_types=1);

namespace App\Twig\Components\Table;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'TableNoData',
    template: '@App/themes/gian/components/table/no-data.html.twig',
)]
final class NoData
{
    /** @var int $value number of column */
    private int $value = 6;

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

            ### Types Autorisés
            ->setAllowedTypes('value', ['integer'])

            ->setIgnoreUndefined()
        ;

        return $resolver->resolve($data) + $data;
    }
}
