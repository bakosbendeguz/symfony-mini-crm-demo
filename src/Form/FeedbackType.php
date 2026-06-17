<?php

namespace App\Form;

use App\Entity\Client;
use App\Entity\Feedback;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilder;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FeedbackType extends AbstractType
{
    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add('client', EntityType::class, [
                'class' => Client::class,
                'choice_label' => static fn (Client $client): string =>
                    $client->getName() . ' — ' . $client->getEmail(),
                'placeholder' => 'Select a client', 
            ])
            ->add('rating', ChoiceType::class, [
                'choices' => [
                    '1 — Very poor' => 1,
                    '2 — Poor' => 2,
                    '3 — Average' => 3,
                    '4 — Good' => 4,
                    '5 — Excellent' => 5,
                ],
                'placeholder' => 'Select a rating',
            ])
            ->add('message', TextareaType::class, [
                'attr' => [
                    'rows' => 5,
                ],
            ]);
    }


}