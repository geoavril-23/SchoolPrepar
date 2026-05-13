<?php

namespace App\Form;

use App\Entity\Eleve;
use App\Entity\Etablissement;
use App\Entity\Filiere;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FiliereType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la filière',
                'attr' => ['placeholder' => 'Ex: Informatique de Gestion']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => ['placeholder' => 'Présentez les objectifs de la filière...']
            ])
            ->add('conditions_admission', TextareaType::class, [
                'label' => 'Conditions d\'admission',
                'attr' => ['placeholder' => 'Ex: Bac II avec mention bien...']
            ])
            ->add('debouches', TextareaType::class, [
                'label' => 'Débouchés professionnels',
                'attr' => ['placeholder' => 'Ex: Administrateur réseau, Développeur...']
            ])
            ->add('etablissement', EntityType::class, [
                'class' => Etablissement::class,
                'label' => 'Établissement rattaché',
                'choice_label' => 'nom',
                'placeholder' => 'Sélectionnez un établissement',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Filiere::class,
        ]);
    }
}
