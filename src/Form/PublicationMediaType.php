<?php

namespace App\Form;

use App\Entity\Publication;
use App\Entity\PublicationMedia;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PublicationMediaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type')
            ->add('path')
            ->add('createdAt', null, [
                'widget' => 'single_text',
            ])
            ->add('position')
            ->add('publication', EntityType::class, [
                'class' => Publication::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PublicationMedia::class,
        ]);
    }
}
