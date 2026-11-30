<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use App\Domain\Entity\GarageApp;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'TemplateStars',
    template: '@App/themes/gian/components/garage/tpl-star.html.twig',
)]
final class TemplateStars
{
    public int $star = 3;

    public GarageApp $entity;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        ### Autorise extras HTML
        $resolver->setIgnoreUndefined(false);

        ### Obligatoire
        $resolver->setRequired(['star']);

        ### Types Autorisés
        $resolver->setAllowedTypes('star', 'int');

        ### Default
        $resolver->setDefault('star', 3);

        ### Valeurs Autorisées
        $resolver->setAllowedValues('star', [3, 4, 5, 6]);

        return $data;
    }

    public function getStar(): int
    {
        return $this->star;
    }

    public function getIcons(): array
    {
        // Icons
        $icon = [];

        for ($i = 1; $i <= $this->star; $i++) {
            $icon[$i] = 'fa-regular fa-star';
            if ($this->entity->getStatusControl()->isFullStar1() === true) {
                $icon[1] = 'fa-solid fa-star';
            }
            if ($this->entity->getStatusControl()->isFullStar2() === true) {
                $icon[2] = 'fa-solid fa-star';
            } elseif ($this->entity->getStatusControl()->isFullStar2() === false && $this->entity->getBlueprint()->getStar2() > 0) {
                $icon[2] = 'fa-solid fa-star-half-stroke';
            }
            if ($this->entity->getStatusControl()->isFullStar3() === true) {
                $icon[3] = 'fa-solid fa-star';
            } elseif ($this->entity->getStatusControl()->isFullStar3() === false && $this->entity->getBlueprint()->getStar3() > 0) {
                $icon[3] = 'fa-solid fa-star-half-stroke';
            }
            if ($this->entity->getStatusControl()->isFullStar4() === true) {
                $icon[4] = 'fa-solid fa-star';
            } elseif ($this->entity->getStatusControl()->isFullStar4() === false && $this->entity->getBlueprint()->getStar4() > 0) {
                $icon[4] = 'fa-solid fa-star-half-stroke';
            }
            if ($this->entity->getStatusControl()->isFullStar5() === true) {
                $icon[5] = 'fa-solid fa-star';
            } elseif ($this->entity->getStatusControl()->isFullStar5() === false && $this->entity->getBlueprint()->getStar5() > 0) {
                $icon[5] = 'fa-solid fa-star-half-stroke';
            }
            if ($this->entity->getStatusControl()->isFullStar6() === true) {
                $icon[6] = 'fa-solid fa-star';
            } elseif ($this->entity->getStatusControl()->isFullStar6() === false && $this->entity->getBlueprint()->getStar6() > 0) {
                $icon[6] = 'fa-solid fa-star-half-stroke';
            }
        }

        return $icon;
    }
}
