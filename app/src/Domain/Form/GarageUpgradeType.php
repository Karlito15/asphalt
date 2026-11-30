<?php

declare(strict_types=1);

namespace App\Domain\Form;

use App\Domain\Entity\GarageUpgrade;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GarageUpgradeType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('speed', HiddenType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => 'text.speed', //false,
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('acceleration', HiddenType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => 'text.acceleration', //false,
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('handling', HiddenType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => 'text.handling', //false,
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('nitro', HiddenType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => 'text.nitro', //false,
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('common', HiddenType::class, [
                'attr'       => self::attrClassPrivate(36),
                'label'      => 'text.common', //false,
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('rare', HiddenType::class, [
                'attr'       => self::attrClassPrivate(20),
                'label'      => 'text.rare', //false,
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
            ->add('epic', HiddenType::class, [
                'attr'       => self::attrClassPrivate(16),
                'label'      => 'text.epic', //false,
                'label_attr' => self::labelClass(),
                'required'   => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GarageUpgrade::class,
            'allow_extra_fields' => false,
            'translation_domain' => 'messages',
        ]);
    }

    /** PRIVATE METHODS */

    /**
     * @param int $max
     * @return array
     */
    private static function attrClassPrivate(int $max = 13): array
    {
        return [
            'max'          => $max,
            'min'          => 0,
            'step'         => 1,
        ];
    }
}
