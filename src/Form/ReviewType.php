<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\OptionsResolver\OptionsResolver; // ✅ import manquant

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $builder
            ->add('title', TextType::class, ['label' => "Titre"])
            ->add('rating', ChoiceType::class, [
                'label' => "Votre note / 5",
                'choices' => [
                    "0,5" => 0.5,
                    "1"   => 1,
                    "1,5" => 1.5,
                    "2"   => 2,
                    "2,5" => 2.5,
                    "3"   => 3,
                    "3,5" => 3.5,
                    "4"   => 4,
                    "4,5" => 4.5,
                    "5"   => 5,
                ],
            ])
            ->add('platform', ChoiceType::class, [
                'label'   => 'Plateforme sur laquelle vous avez joué',
                'choices' => array_combine($options['platforms'], $options['platforms']), // ✅
            ])
            ->add('review', TextareaType::class, [
                'label' => 'Votre avis'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'platforms' => [],
        ]);

        $resolver->setAllowedTypes('platforms', 'array');
    }
}
