<?php

namespace App\Form;

use App\Entity\Etablissement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtablissementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de l\'établissement',
                'attr' => ['placeholder' => 'Ex: Lycée Technique de Lomé']
            ])
            ->add('localisation', TextType::class, [
                'label' => 'Localisation / Ville',
                'attr' => ['placeholder' => 'Ex: Lomé, Togo']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description de l\'établissement',
                'attr' => ['placeholder' => 'Décrivez brièvement l\'établissement...']
            ])
            ->add('contact', TextType::class, [
                'label' => 'Contact (Email ou Téléphone)',
                'attr' => ['placeholder' => 'Ex: contact@etablissement.tg']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Etablissement::class,
        ]);
    }
}
