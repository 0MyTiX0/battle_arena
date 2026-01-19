<?php

namespace App\Form;

use App\Entity\Game;
use App\Entity\Tournament;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GameAdminType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tournament', EntityType::class, [
                'class' => Tournament::class,
                'choice_label' => 'name',
                'label' => 'Tournoi associé'
            ])
            ->add('player1', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'email', // Ou 'username' si vous avez ce champ
                'label' => 'Joueur 1'
            ])
            ->add('player2', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'email',
                'label' => 'Joueur 2'
            ])
            ->add('winner', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'email',
                'label' => 'Vainqueur (Laisser vide si pas joué)',
                'required' => false,
                'placeholder' => 'En attente...',
            ])
            ->add('status', ChoiceType::class, [
                'choices' => [
                    'En attente' => 'PENDING',
                    'En conflit' => 'CONFLICT',
                    'Terminé' => 'FINISHED',
                ],
                'label' => 'Statut du match'
            ])
            ->add('round', IntegerType::class, [
                'label' => 'Numéro du tour (1 = 8ème, 2 = Quart...)'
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