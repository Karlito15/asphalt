<?php

declare(strict_types=1);

namespace App\Domain\Form;

use App\Domain\Entity\GarageBlueprint;
use App\Infrastructure\Abstract\Form\AbstractForm;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GarageBlueprintType extends AbstractForm
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('star1', TextType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(1),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star2', IntegerType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(2),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star3', IntegerType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(3),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star4', IntegerType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(4),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => true,
            ])
            ->add('star5', IntegerType::class, [
                'attr'       => self::attrClassPrivate(),
                'label'      => self::star(5),
                'label_attr' => self::labelClass(),
                'label_html' => true,
                'required'   => false,
            ])
            ->add('star6', IntegerType::class, [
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
            'data_class'            => GarageBlueprint::class,
            'allow_extra_fields'    => false,
            'translation_domain'    => false,
        ]);
    }

    /** PRIVATE METHODS */

    /**
     * @return array
     */
    private static function attrClassPrivate(): array
    {
        return [
            'autocomplete'  => 'off',
            'class'         => 'poppins-bold py-1 fs-4 text-center text-primary-emphasis box--saphir blueprint-value',
            'min'           => 0,
            'inputmode'     => 'numeric',
        ];
    }
}
