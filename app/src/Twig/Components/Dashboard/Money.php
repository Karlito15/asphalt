<?php

declare(strict_types=1);

namespace App\Twig\Components\Dashboard;

use App\Domain\Entity\InventoryApp;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'DashboardMoney',
    template: '@App/themes/gian/components/dashboard/money.html.twig',
)]
final class Money
{
    public string $title = '';

    public int $maxValue = 999999999;

    public string $icon = 'fa-solid fa-diamond';

    public string $bgColor = 'primary';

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
                'title',
                'maxValue',
                'icon',
                'bgColor',
                'entity',
            ])

            ### Default
            ->setDefault('title', 'Credits')
            ->setDefault('maxValue', 0)
            ->setDefault('icon', 'fa-solid fa-diamond')
            ->setDefault('bgColor', 'bg-primary')

            ### Types Autorisés
            ->setAllowedTypes('title', 'string')
            ->setAllowedTypes('maxValue', 'int')
            ->setAllowedTypes('icon', 'string')
            ->setAllowedTypes('bgColor', 'string')

            ### Valeurs Autorisées
            ->setAllowedValues('bgColor', ['info', 'success', 'warning', 'danger', 'primary', 'secondary'])
        ;

        return $resolver->resolve($data);
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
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
    public function getIcon(): string
    {
        return '<i class="' . $this->icon . ' fa-2x"></i>';
    }

    /**
     * @return string
     */
    public function getBgColor(): string
    {
        return 'text-bg-' . $this->bgColor;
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
