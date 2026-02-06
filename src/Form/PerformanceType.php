<?php

namespace App\Form;

use App\Entity\Entrainement;
use App\Entity\Joueur;
use App\Entity\Performance;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PerformanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('notePhysique')
            ->add('noteTechnique')
            ->add('noteTactique')
            ->add('commentaire')
            ->add('entrainement', EntityType::class, [
                'class' => Entrainement::class,
                'choice_label' => 'id',
            ])
            ->add('joueur', EntityType::class, [
                'class' => Joueur::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Performance::class,
        ]);
    }
}
