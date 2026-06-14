<?php

namespace App\Form;

use App\Entity\Artist;
use App\Entity\Performance;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PerformanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('datetime', DateTimeType::class, [
                'label' => 'Fecha y Hora'
            ])
            ->add('duration', ChoiceType::class, [
                'label' => 'Duracion',
                'choices' => [
                    "60 min" => 0,
                    "90 min" => 1,
                    "120 min" => 2,
                ]
            ])
            ->add('price', NumberType::class, [
                'label' => 'Precio'
            ])
            ->add('artist', EntityType::class, [
                'label' => 'Artista',
                'class' => Artist::class,
                'choice_label' => 'name',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Performance::class,
        ]);
    }
}
