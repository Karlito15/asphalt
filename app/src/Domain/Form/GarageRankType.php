<?php

declare(strict_types=1);

namespace App\Domain\Form;

use App\Domain\Entity\GarageRank;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GarageRankType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('star0', NumberType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star1', NumberType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(1),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star2', NumberType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(2),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star3', NumberType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(3),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star4', NumberType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(4),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star5', NumberType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(5),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star6', NumberType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(6),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])

            ->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event): void {
                $form = $event->getForm();
                $data = $event->getData();
                $stars = $data->getGarage()->getStars();

                if ($stars === 3) {
                    $form->remove('star4');
                    $form->remove('star5');
                    $form->remove('star6');
                }

                if ($stars === 4) {
                    $form->remove('star5');
                    $form->remove('star6');
                }

                if ($stars === 5) {
                    $form->remove('star6');
                }
            })
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GarageRank::class,
            'allow_extra_fields' => false,
            'translation_domain' => false,
        ]);
    }

    /** PRIVATE METHODS */

    /**
     * @return array
     */
    private static function attrClassPrivate(): array
    {
        return [
            'autocomplete' => 'off',
            'class'        => 'form-control-plaintext poppins-bold fs-4 text-end',
            'min'          => 0,
        ];
    }
}
