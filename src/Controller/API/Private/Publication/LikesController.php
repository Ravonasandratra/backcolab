<?php

namespace App\Controller\API\Private\Publication;

use App\Entity\Publication;
use App\Entity\PublicationLikes;
use App\Entity\User;
use App\Repository\PublicationLikesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/private/publication/likes')]
#[IsGranted("IS_AUTHENTICATED_FULLY")]
final class LikesController extends AbstractController
{
    #[Route("/{id}",name: 'api_publication_likes_toggle', methods: ['GET'], requirements: ["id" => "\d+"])]
    public function index(
        Publication $publication,
        PublicationLikesRepository $publicationLikesRepository,
        EntityManagerInterface $entityManager
        ): Response
    {

        /**
         * @var User $currentUser
         */
        $currentUser = $this->getUser();
        $profil = $currentUser->getProfil();
        $like = $publicationLikesRepository->findOneBy(["profil" => $profil, "publication" => $publication]);

        if($like) {
            $publication->setLikeCount($publication->getLikeCount() - 1);

            $entityManager->persist($publication);
            $entityManager->remove($like);
            $entityManager->flush();
            return $this->json(["action" => "remove", "success" => true], 200);
        }else {
            $like = new PublicationLikes();
            $publication->setLikeCount($publication->getLikeCount() + 1);
            
            $like->setProfil($profil);
            $like->setPublication($publication);
            $like->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($publication);
            $entityManager->persist($like);
            $entityManager->flush();
            return $this->json(["action" => "likes", "success" => true], 200);
        }
    }
}
