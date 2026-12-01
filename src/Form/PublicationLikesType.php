<?php

namespace App\Form;

use App\Entity\Profil;
use App\Entity\Publication;
use App\Entity\PublicationLikes;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PublicationLikesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('createdAt', null, [
                'widget' => 'single_text',
            ])
            ->add('publication', EntityType::class, [
                'class' => Publication::class,
                'choice_label' => 'id',
            ])
            ->add('profil', EntityType::class, [
                'class' => Profil::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PublicationLikes::class,
        ]);
    }
}
