<?php

namespace App\Form;

use App\Entity\Sporty;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\DateType;

class SportifType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom'
            ])
            ->add('height', NumberType::class, [
                'label' => 'Taille (en mètres)'
            ])
            ->add('weight', NumberType::class, [
                'label' => 'Poids (en kg)'
            ])
            ->add('dateOfBirth', DateType::class, [
                'label' => 'Date de naissance',
                'attr' => ['max' => (new \DateTime())->format('Y-m-d')]
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
            ])
            ->add('shortDescription', TextareaType::class, [
                'label' => 'Description courte'
            ])
            ->add('save', SubmitType::class, ['label' => 'Créer un Sportif'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Sporty::class,
        ]);
    }
}
