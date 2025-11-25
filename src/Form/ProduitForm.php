<?php

namespace App\Form;

use App\Entity\Pharmacie;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use App\Entity\Produit;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProduitForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Nom_produit')
            ->add('Prix')
            ->add('Categorie')
            ->add('Description')
            ->add('stock', IntegerType::class, [
                'label' => 'Stock disponible',
                'required' => false,
            ])
            ->add('Pharmacie', EntityType::class, [
                'class' => Pharmacie::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Produit::class,
        ]);
    }
}
