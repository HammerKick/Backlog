<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Email;

class RegisterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nickname', TextType::class, ['label' => "Pseudo"])
            ->add('email', TextType::class, [
                'label' => "Email",
                'attr'  => ['type' => 'email'],
                'constraints' => [
                    new Email(message: 'Email must be valid (x@x.com format)'),
                ],
            ])
            ->add('password', PasswordType::class, ['label' => "Mot de passe"])
        ;
    }
}
