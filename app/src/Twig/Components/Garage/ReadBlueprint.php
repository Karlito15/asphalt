<?php

declare(strict_types=1);

namespace App\Twig\Components\Garage;

use App\Domain\Entity\GarageApp;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\TwigComponent\Attribute\{AsTwigComponent, PreMount};

#[AsTwigComponent(
    name: 'ReadBlueprint',
    template: '@App/themes/gian/components/garage/read-blueprint.html.twig',
)]
final class ReadBlueprint
{
    public GarageApp $entity;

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
            ->setRequired('entity')

            ### Default
            ->setDefault('entity', GarageApp::class)

            ### Types Autorisés
            ->setAllowedTypes('entity', GarageApp::class)
        ;

        return $resolver->resolve($data);
    }

    /**
     * Retourne la target de chaque niveau
     *
     * @return array
     */
    public function getTarget(): array
    {
        $star1 = $this->entity->getSettingBlueprint()->getStar1();
        return [
            'star-1' => (($star1 !== 'Key') ? (int) $star1 : $star1),
            'star-2' => $this->entity->getSettingBlueprint()->getStar2(),
            'star-3' => $this->entity->getSettingBlueprint()->getStar3(),
            'star-4' => $this->entity->getSettingBlueprint()->getStar4(),
            'star-5' => $this->entity->getSettingBlueprint()->getStar5(),
            'star-6' => $this->entity->getSettingBlueprint()->getStar6(),
            'total' => $this->entity->getSettingBlueprint()->getTotal(),
        ];
    }

    /**
     * Retourne blueprints de chaque niveau
     *
     * @return array
     */
    public function getValue(): array
    {
        $star1 = $this->entity->getBlueprint()->getStar1();
        return [
            'star-1' => (($star1 !== 'Key') ? (int) $star1 : $star1),
            'star-2' => $this->entity->getBlueprint()->getStar2(),
            'star-3' => $this->entity->getBlueprint()->getStar3(),
            'star-4' => $this->entity->getBlueprint()->getStar4(),
            'star-5' => $this->entity->getBlueprint()->getStar5(),
            'star-6' => $this->entity->getBlueprint()->getStar6(),
            'total' => $this->entity->getBlueprint()->getTotal(),
        ];
    }

    /**
     * Retourne la différence de chaque niveau
     *
     * @return array
     */
    public function getRest(): array
    {
        $diff = function ($a, $b): int
        {
            if ($a === 'Key') {
                if ($b === 'Key') {
                    return 0;
                }
                return 1 - $b;
            }

            return $a - $b;
        };

        return array_map($diff, $this->getTarget(), $this->getValue());
    }

    /**
     * Calcule le nombre de packs nécessaires pour obtenir tous les blueprints
     *
     * @return array
     */
    public function getPack(): array
    {
        $pack = function ($data): float
        {
            return ceil(($data / $this->container->getParameter('games')['pack_blueprint']));
        };

        return array_map($pack, $this->getRest());
    }

    /**
     * Calcule le nombre de tokens nécessaires pour obtenir tous les blueprints
     *
     * @return array
     */
    public function getToken(): array
    {
        $price = $this->container->getParameter('games')['pack_price'];
        $token = function ($a) use ($price): float
        {
            return $a * $price;
        };
        return array_map($token, $this->getPack());
    }

    /**
     * @return string|int
     */
    public function getRequired(): string|int
    {
        return $this->entity->getSettingBlueprint()->getStar1();
    }

    /**
     * @return int
     */
    public function getOwned(): int
    {
        return ($this->entity->getBlueprint()->getTotal() ?? 0);
    }

    /**
     * @return int
     */
    public function getMissed(): int
    {
        return ($this->entity->getSettingBlueprint()->getTotal() - $this->entity->getBlueprint()->getTotal());
    }

    /**
     * @return float
     */
    public function getGlobalProgress(): float
    {
        return ceil(($this->getOwned() / $this->entity->getSettingBlueprint()->getTotal()) * 100);
    }
}
