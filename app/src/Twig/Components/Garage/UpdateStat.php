<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use App\Domain\Entity\GarageStatActual;
use App\Domain\Entity\GarageStatMax;
use App\Domain\Entity\GarageStatMin;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'UpdateStat',
    template: '@App/themes/gian/components/garage/update-stat.html.twig',
)]
final class UpdateStat
{
    public string $icon;

    public string $title;

    public string $desc;

    public string $border;

    public GarageStatActual $entityActual;

    public GarageStatMax $entityMax;

    public GarageStatMin $entityMin;

    public FormView $formMax;

    public FormView $formMin;

    public FormView $formActual;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired([
                'icon',
                'title',
                'desc',
                'border',
                'entityActual',
                'entityMax',
                'entityMin',
                'formActual',
                'formMax',
                'formMin',
            ])

            ### Default
            ->setDefault('entityActual', null)
            ->setDefault('entityMax', null)
            ->setDefault('entityMin', null)
            ->setDefault('formActual', null)
            ->setDefault('formMax', null)
            ->setDefault('formMin', null)

            ### Types Autorisés
            ->setAllowedTypes('icon', 'string')
            ->setAllowedTypes('title', 'string')
            ->setAllowedTypes('desc', 'string')
            ->setAllowedTypes('border', 'string')
            ->setAllowedTypes('entityActual', GarageStatActual::class)
            ->setAllowedTypes('entityMax', GarageStatMax::class)
            ->setAllowedTypes('entityMin', GarageStatMin::class)
            ->setAllowedTypes('formMax', FormView::class)
            ->setAllowedTypes('formMin', FormView::class)
            ->setAllowedTypes('formActual', FormView::class)
        ;

        return $resolver->resolve($data);
    }

    /**
     * @return string
     */
    public function getIcon(): string
    {
        return $this->icon;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @return string
     */
    public function getDesc(): string
    {
        return $this->desc;
    }

    /**
     * @return string
     */
    public function getBorder(): string
    {
        return $this->border;
    }

    /**
     * @return float
     */
    public function getPercent(): float
    {
//        $pourcentage = ($this->formMin->vars['value'] / $this->formMax->vars['value']) * 100;
        $pourcentage = 0;
        return round($pourcentage, 0);
    }
}
