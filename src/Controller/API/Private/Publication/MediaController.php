<?php

namespace App\Controller\API\Private\Publication;

use App\Entity\PublicationMedia;
use App\Security\Voter\PublicationMediaVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/private/publication/media')]
#[IsGranted("IS_AUTHENTICATED_FULLY")]
final class MediaController extends AbstractController
{
    #[Route('/{id}', name: 'api_publication_media_delete', methods: ['POST'], requirements: ["id" => "\d+"])]
    #[IsGranted(PublicationMediaVoter::ACTION, subject: "publicationMedia")]
    public function delete(PublicationMedia $publicationMedia, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($publicationMedia);
        $entityManager->flush();
        return $this->json(["succes" => true], 200);
    }
}
