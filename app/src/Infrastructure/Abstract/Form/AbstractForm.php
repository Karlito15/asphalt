<?php

declare(strict_types=1);

namespace App\Infrastructure\Abstract\Form;

use Symfony\Component\Form\AbstractType;

abstract class AbstractForm extends AbstractType
{
    /**
     * @return string
     */
    public function getBlockPrefix(): string
    {
        return '';
    }

    /**
     * @return array<string, string>
     */
    public static function labelClass(): array
    {
        return [
            'class' => 'fw-light',
        ];
    }

    /**
     * @return string
     */
    public static function attrClass(): string
    {
        return '';
    }

    /**
     * @return array
     */
    public static function labelAttrStat(): array
    {
        return [
            'class'     => 'fw-light text-center',
        ];
    }

    /**
     * @return array
     */
    public static function attrClassStat(): array
    {
        return [
            'class'     => 'poppins-bold fs-4 text-center',
            'min'       => 0,
            'inputmode' => 'decimal',
        ];
    }

    /**
     * @param int $number
     * @return string
     */
    public static function star(int $number = 0): string
    {
        $star = '<i class="fa-solid fa-star text-warning"></i>';

        return match ($number) {
            1 => $star,
            2 => $star . $star,
            3 => $star . $star . $star,
            4 => $star . $star . $star . $star,
            5 => $star . $star . $star . $star . $star,
            6 => $star . $star . $star . $star . $star . $star,
            default => '<i class="fa-regular fa-star text-white"></i>',
        };
    }
}
