<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use App\Domain\Entity\GarageApp;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'UpdateBlueprint',
    template: '@App/themes/gian/components/garage/update-blueprint.html.twig',
)]
final class UpdateBlueprint
{
    public string $title = '';

    public int|string $target = 100;

    public int|string $value = 0;

    public GarageApp $entity;

    public FormView $formulaire;

    public function __construct(
        private readonly ContainerInterface $container,
    )
    {}

    #[PreMount]
    public function preMount(array $data): array
    {
        $resolver = new OptionsResolver();
        $resolver
            ### Autorise extras HTML
            ->setIgnoreUndefined(false)

            ### Obligatoire
            ->setRequired(['title', 'target', 'value', 'entity', 'formulaire'])

            ### Default
            ->setDefault('title', '')
            ->setDefault('target', 99)
            ->setDefault('value', 0)
            ->setDefault('formulaire', null)

            ### Types Autorisés
            ->setAllowedTypes('title', ['null', 'string'])
            ->setAllowedTypes('target', ['int', 'string'])
            ->setAllowedTypes('value', ['int', 'string'])
            ->setAllowedTypes('entity', GarageApp::class)
            ->setAllowedTypes('formulaire', FormView::class)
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
     * @return string
     */
    public function getStatus(): string
    {
        if ($this->getValue() === 0) {
            return 'empty';
        }

        if ($this->getValue() >= 1) {
            $result = ($this->getTarget() - $this->getValue());
            return match (true) {
                $result === 0   => 'complete',
                $result > 0     => 'in-progress',
            };
        }

        return 'empty';
    }

    /**
     * @return int
     */
    public function getTarget(): int
    {
        return ($this->target === 'Key') ? 1 : (int) $this->target;
    }

    /**
     * @return int
     */
    public function getValue(): int
    {
        return ($this->value === 'Key') ? 1 : (int) $this->value;
    }

    /**
     * @return int
     */
    public function getRest(): int
    {
        return $this->getValue() - $this->getTarget();
    }

    /**
     * Calcule le pourcentage de progression pour le niveau
     *
     * @return float
     */
    public function getPercent(): float
    {
        if ($this->getTarget() === 0) {
            return 0;
        }

        $pourcentage = ($this->getValue() / $this->getTarget()) * 100;
        return round($pourcentage, 0);
    }

    /**
     * Calcule le nombre de packs nécessaires pour obtenir tous les blueprints
     *
     * @return int|float
     */
    public function getPack(): int|float
    {
        $rest = ($this->getTarget() - $this->getValue());
        return ceil(($rest / $this->container->getParameter('games')['pack_blueprint']));
    }

    /**
     * Calcule le nombre de tokens nécessaires pour obtenir tous les blueprints
     *
     * @return int|float
     */
    public function getToken(): int|float
    {
        return ($this->getPack() * $this->container->getParameter('games')['pack_price']);
    }
}
