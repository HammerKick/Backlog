<?php

namespace App\Form;

use App\Entity\Game;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;

class GameType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, ['label' => 'Nom du jeu'])
            ->add('releaseDate', DateType::class, ['label' => 'Date de sortie'])
            ->add('platforms', ChoiceType::class, [
                'label'    => 'Plateformes',
                'choices'  => [
                    'Nintendo Switch'   => 'Nintendo Switch',
                    'Nintendo Switch 2' => 'Nintendo Switch 2',
                    'Steam'             => 'Steam',
                    'Epic'              => 'Epic',
                    'PS5'               => 'PS5',
                    'Xbox Series X'     => 'Xbox Series X',
                ],
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('genres', ChoiceType::class, [
                'label'    => 'Genres',
                'choices'  => [
                    'Plateformes' => 'Plateformes',
                    'RPG'         => 'RPG',
                    'FPS'         => 'FPS',
                    'Aventure'    => 'Aventure',
                    'Action'      => 'Action',
                    'Combat'      => 'Combat',
                ],
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('boxArt', FileType::class, [
                'label' => 'Jaquette (image)',
                'mapped' => false,  // <-- clé : ne pas mapper directement à l'entité
                'required' => true,
                'constraints' => [
                    new NotBlank(message: 'Veuillez importer une image de jaquette.'),
                    new File(
                        maxSize: '5M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Veuillez uploader une image valide.',
                    )
                ],
            ]);;
    }
}
