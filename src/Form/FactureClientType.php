<?php

namespace App\Form;

use App\Entity\Client;
use App\Entity\FactureClient;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;

class FactureClientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('client', EntityType::class, [
                'class' => Client::class,
                'choice_label' => 'Nom',
                'attr' => [
                    'id' => 'client-select'],
            ])
            ->add('dateEmission', DateType::class, [
                'label' => 'Date d\'émission',
                'widget' => 'single_text',
            ])
            ->add('dateEcheance', DateType::class, [
                'label' => 'Date d\'échéance',
                'widget' => 'single_text',
            ])
            ->add('detailFactures', CollectionType::class, [
                'entry_type' => DetailFactureType::class,
                'entry_options' => ['label' => false],
                'allow_add' => true,       // ✅ bouton ajouter une ligne
                'allow_delete' => true,    // ✅ bouton supprimer une ligne
                'by_reference' => false,   // ✅ force l'appel à addDetailFacture()
                'label' => false,
            ])
        ;
        // numero, statut, createdAt, montantTtc sont automatiques
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FactureClient::class,
        ]);
    }
}
