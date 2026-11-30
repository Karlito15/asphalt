<?php

declare(strict_types=1);

namespace App\Twig\Components\Table;

use DateTime;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'TableDate',
    template: '@App/themes/gian/components/table/date.html.twig',
)]
final class Date
{
    /** @var DateTime|null $value Date of Action */
    private DateTime|null $value = null;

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

            ### Types Autorisés
            ->setAllowedTypes('value', ['DateTime', 'null'])
        ;

        return $resolver->resolve($data) + $data;
    }
}
