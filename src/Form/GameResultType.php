<?php

namespace App\Form;

use App\Entity\Game;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
class GameResultType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('declaration', ChoiceType::class, [
                'label' => 'Quel est le résultat ?',
                'choices'  => [
                    'J\'ai remporté la victoire' => 'win',
                    'J\'ai perdu ce match' => 'loss',
                ],
                'expanded' => true,
                'multiple' => false,
                'mapped' => false, 
                'attr' => ['class' => 'radio-buttons']
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Valider le résultat',
                'attr' => ['class' => 'btn btn-primary mt-3']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Game::class,
        ]);
    }
}
