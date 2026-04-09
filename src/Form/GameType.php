<?php

namespace App\Form;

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
                    // Nintendo
                    'NES (1983)'              => 'NES',
                    'Super Nintendo (1990)'   => 'Super Nintendo',
                    'Nintendo 64 (1996)'      => 'Nintendo 64',
                    'GameCube (2001)'         => 'GameCube',
                    'Wii (2006)'              => 'Wii',
                    'Wii U (2012)'            => 'Wii U',
                    'Nintendo Switch (2017)'  => 'Nintendo Switch',
                    'Nintendo Switch 2 (2025)' => 'Nintendo Switch 2',
                    // Sony
                    'PlayStation (1994)'      => 'PlayStation',
                    'PlayStation 2 (2000)'    => 'PlayStation 2',
                    'PlayStation 3 (2006)'    => 'PlayStation 3',
                    'PlayStation 4 (2013)'    => 'PlayStation 4',
                    'PlayStation 5 (2020)'    => 'PlayStation 5',
                    // Microsoft Xbox
                    'Xbox (2001)'             => 'Xbox',
                    'Xbox 360 (2005)'         => 'Xbox 360',
                    'Xbox One (2013)'         => 'Xbox One',
                    'Xbox Series X (2020)'    => 'Xbox Series X',
                    // PC
                    'Steam'                   => 'Steam',
                    'Epic'                    => 'Epic',
                ],
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('genres', ChoiceType::class, [
                'label'    => 'Genres',
                'choices'  => [
                    // Action / Combat
                    'Action'          => 'Action',
                    'Combat'          => 'Combat',
                    'Beat them up'    => 'Beat them up',
                    'Hack and Slash'  => 'Hack and Slash',
                    // Tir
                    'FPS'             => 'FPS',
                    'TPS'             => 'TPS',
                    'Run and Gun'     => 'Run and Gun',
                    // Aventure / Exploration
                    'Aventure'        => 'Aventure',
                    'Action-Aventure' => 'Action-Aventure',
                    'Metroidvania'    => 'Metroidvania',
                    'Survival'        => 'Survival',
                    'Horreur'         => 'Horreur',
                    'Open World'      => 'Open World',
                    // Plateformes / Puzzle
                    'Plateformes'     => 'Plateformes',
                    'Puzzle'          => 'Puzzle',
                    'Puzzle-Plateformes' => 'Puzzle-Plateformes',
                    // RPG / Stratégie
                    'RPG'             => 'RPG',
                    'JRPG'            => 'JRPG',
                    'MMORPG'          => 'MMORPG',
                    'Stratégie'       => 'Stratégie',
                    'Tactical RPG'    => 'Tactical RPG',
                    'Tower Defense'   => 'Tower Defense',
                    // Sport / Course
                    'Sport'           => 'Sport',
                    'Course'          => 'Course',
                    'Football'        => 'Football',
                    // Simulation / Gestion
                    'Simulation'      => 'Simulation',
                    'Gestion'         => 'Gestion',
                    'Bac à sable'     => 'Bac à sable',
                    'Visual Novel'    => 'Visual Novel',
                    // Multijoueur
                    'Battle Royale'   => 'Battle Royale',
                    'Party Game'      => 'Party Game',
                ],
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('boxArt', FileType::class, [
                'label' => 'Jaquette (image)',
                'mapped' => false,
                'required' => true,
                'constraints' => [
                    new NotBlank(message: 'Veuillez importer une image de jaquette.'),
                    new File(
                        maxSize: '5M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Veuillez uploader une image valide.',
                    )
                ],
            ]);
    }
}
