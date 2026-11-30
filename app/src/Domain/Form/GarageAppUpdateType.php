<?php

declare(strict_types=1);

namespace App\Domain\Form;

use App\Domain\Entity\GarageApp;
use App\Domain\Entity\SettingBlueprint;
use App\Domain\Entity\SettingBrand;
use App\Domain\Entity\SettingClass;
use App\Domain\Entity\SettingLevel;
use App\Domain\Entity\SettingUnitPrice;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GarageAppUpdateType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ### Garage
            ->add('model', TextType::class, [
                'attr'          => [
                    'autocomplete'  => 'off',
                    'class'         => self::attrClass(),
                    'placeholder'   => 'text.model',
                ],
                'label'         => 'text.model',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('level', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClass(),
                    'max'          => 13,
                    'min'          => 0,
                    'placeholder'  => 'text.level',
                ],
                'label'         => 'text.level',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('epic', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClass(),
                    'max'          => 16,
                    'min'          => 0,
                    'placeholder'  => 'text.epic',
                ],
                'label'         => 'text.epic',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('evo', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClass(),
                    'max'          => 24,
                    'min'          => 0,
                    'placeholder'  => 'text.evo',
                ],
                'label'         => 'text.evo',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('gameUpdate', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClass(),
                    'min'          => 0,
                    'placeholder'  => 'text.game.update',
                ],
                'label'         => 'text.game.update',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])
            ->add('stars', ChoiceType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'choices'       => [
                    'form.3' => 3,
                    'form.4' => 4,
                    'form.5' => 5,
                    'form.6' => 6,
                ],
                'label'         => 'text.stars',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.stars',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('carOrder', IntegerType::class, [
                'attr'          => [
                    'autocomplete' => 'off',
                    'class'        => self::attrClass(),
                    'max'          => 99,
                    'min'          => 0,
                    'placeholder'  => 'text.order.class',
                ],
                'label'         => 'text.order.class',
                'label_attr'    => self::labelClass(),
                'required'      => true,
                'trim'          => true,
            ])

            ### Settings
            ->add('settingBlueprint', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'class'         => SettingBlueprint::class,
                'label'         => 'text.blueprint',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.blueprint',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('settingBrand', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                // 'autocomplete'  => true,
                'choice_label'  => 'name',
                'class'         => SettingBrand::class,
                'label'         => 'text.brand',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.brand',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('settingClass', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'choice_label'  => 'value',
                'class'         => SettingClass::class,
                'label'         => 'text.class',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.class',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('settingLevel', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'class'         => SettingLevel::class,
                'label'         => 'text.level',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.level',
                'required'      => true,
                'trim'          => true,
            ])
            ->add('settingUnitPrice', EntityType::class, [
                'attr'          => [
                    'class' => self::attrClass(),
                ],
                'class'         => SettingUnitPrice::class,
                'choice_label'  => 'level01',
                'label'         => 'text.unit-price',
                'label_attr'    => self::labelClass(),
                'placeholder'   => 'text.unit-price',
                'required'      => true,
                'trim'          => true,
            ])

            ### OneToOne
            ->add('blueprint', GarageBlueprintType::class)
            ->add('gauntlet', GarageGauntletType::class)
            ->add('rank', GarageRankType::class)
            ->add('statActual', GarageStatActualType::class)
            ->add('statMax', GarageStatMaxType::class)
            ->add('statMin', GarageStatMinType::class)
            ->add('status', GarageStatusType::class)
//            ->add('statusControl', GarageStatusControlType::class)
            ->add('upgrade', GarageUpgradeType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GarageApp::class,
            'allow_extra_fields' => true,
            'translation_domain' => 'messages',
        ]);
    }
}
