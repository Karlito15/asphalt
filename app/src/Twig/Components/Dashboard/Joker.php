<?php

declare(strict_types=1);

namespace App\Twig\Components\Dashboard;

use App\Domain\Entity\InventoryApp;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'DashboardJoker',
    template: '@App/themes/gian/components/dashboard/joker.html.twig',
)]
final class Joker
{
    public int $maxValue = 999;

    public string $letter = 'S';

    public int $star = 5;

    public InventoryApp $entity;

    public FormView $form;

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();

        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired([
                'maxValue',
                'letter',
                'star',
                'entity',
            ])

            ### Default
            ->setDefault('maxValue', 0)
            ->setDefault('letter', 's')
            ->setDefault('star', 5)

            ### Types Autorisés
            ->setAllowedTypes('maxValue', 'int')
            ->setAllowedTypes('letter', 'string')
            ->setAllowedTypes('star', 'int')
        ;

        return $resolver->resolve($data);
    }

    /**
     * @return int
     */
    public function getMaxValue(): int
    {
        return $this->maxValue;
    }

    /**
     * @return string
     */
    public function getLetter(): string
    {
        return '<i class="fa-solid fa-' . strtolower($this->letter) . '"></i>';
    }

    /**
     * @return string
     */
    public function getStar(): string
    {
        return '<i class="fa-solid fa-' . $this->star . '"></i>';
    }

    public function getId(): int
    {
        return $this->entity->getId();
    }

    public function getLabel(): string
    {
        return $this->entity->getLabel();
    }

    public function getValue(): int
    {
        return $this->entity->getValue();
    }

    public function getPosition(): int
    {
        return $this->entity->getPosition();
    }

    public function getSlug(): string
    {
        return $this->entity->getSlug();
    }

    public function getPercent(): float
    {
        return round(($this->getValue() / $this->getMaxValue()) * 100);
    }
}
