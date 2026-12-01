<?php

namespace App\Controller\API\Private\Publication;

use App\Entity\CommentsLikes;
use App\Entity\PublicationComments;
use App\Entity\User;
use App\Repository\CommentsLikesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route("/api/private/comments/likes")]
#[IsGranted("IS_AUTHENTICATED_FULLY")]
final class CommentLikesController extends AbstractController {
    #[Route("/{id}", name: "api_comments_likes_toggle", methods: ["GET"])]
    public function new(PublicationComments $comment, 
        CommentsLikesRepository $commentRipository, 
        EntityManagerInterface $entityManager): JsonResponse {
         /**
         * @var User $currentUser
         */
        $currentUser = $this->getUser();
        $profil = $currentUser->getProfil();
        $like = $commentRipository->findOneBy(["profil" => $profil, "comments" => $comment]);

        if($like) {
            $comment->setLikeCount($comment->getLikeCount() - 1);

            $entityManager->persist($comment);
            $entityManager->remove($like);
            $entityManager->flush();
            return $this->json(["action" => "remove", "success" => true], 200);
        }else {
            $comment->setLikeCount($comment->getLikeCount() + 1);

            $like = new CommentsLikes();
            $like->setProfil($profil);
            $like->setComments($comment);
            $like->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($comment);
            $entityManager->persist($like);
            $entityManager->flush();
            return $this->json(["action" => "likes", "success" => true], 200);
        }
    }
}