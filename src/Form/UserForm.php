<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $passwordRequired = $options['password_required'];

        $builder
            ->add('email')
            ->add('password', PasswordType::class, [
                'required' => $passwordRequired,
                'mapped' => true,
                'empty_data' => '',
                'attr' => [
                    'placeholder' => $passwordRequired ? 'Mot de passe' : 'Laisser vide pour ne pas modifier'
                ],
            ])
            ->add('roles', ChoiceType::class, [
                'choices'  => [
                    'Admin' => 'ROLE_ADMIN',
                    'Pharmacien' => 'ROLE_PHARMACIEN',
                    'Patient' => 'ROLE_PATIENT',
                ],
                'multiple' => true,
                'expanded' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'password_required' => true, // par défaut requis
        ]);
    }
   
}
