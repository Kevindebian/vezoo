<?php

namespace App\Form;

use App\Entity\DetailFacture;
use App\Entity\FactureClient;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Bridge\Doctrine\Form\Type\IntegerType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class DetailFactureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'attr' => [
                    'placeholder' => 'Nom du produit ou service'
                ]
            ])
            ->add('quantite', TextType::class, [
                'data' => 1,
                'attr' => [
                    'placeholder' => 'Quantité',
                    'class' => 'form-select quantite'
                ]
            ])
            ->add('montantHt', MoneyType::class, [
                'attr' => [
                    'class' => 'form-select prix',
                    'placeholder' => 'Prix unitaire Ht',
                ],
                'currency' => 'MGA',
                'grouping' => true,
            ])
            ->add('montant_Ttc', MoneyType::class, [
                'attr' => [
                    'class' => 'form-select prix',
                    'placeholder' => 'Prix Totaux TTC',
                ],
                'currency' => 'MGA',
                'grouping' => true,
            ])
            ->add('tva', TextType::class, [
                'attr' => [
                    'placeholder' => 'TVA',
                    'class' => 'form-select tva'
                ]
            ])
            ->add('idFacture', EntityType::class, [
                'class' => FactureClient::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DetailFacture::class,
        ]);
    }
}
