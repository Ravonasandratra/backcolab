<?php

namespace App\Form;

use App\Entity\Profil;
use App\Entity\Publication;
use App\Entity\PublicationComments;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PublicationCommentsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('content')
            ->add('likeCount')
            ->add('replyCount')
            ->add('createdAt', null, [
                'widget' => 'single_text',
            ])
            ->add('updatedAt', null, [
                'widget' => 'single_text',
            ])
            ->add('deletedAt', null, [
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
            ->add('commentParent', EntityType::class, [
                'class' => PublicationComments::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PublicationComments::class,
        ]);
    }
}
