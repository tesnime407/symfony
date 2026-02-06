<?php

namespace App\Form;

use App\Entity\Entrainement;
use App\Entity\Entraineur;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EntrainementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date_entrainement')
            ->add('heure_debut')
            ->add('heure_fin')
            ->add('type')
            ->add('objectif')
            ->add('lieu')
            ->add('entraineurs', EntityType::class, [
                'class' => Entraineur::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Entrainement::class,
        ]);
    }
}
