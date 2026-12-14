<?php

namespace App\Controller\API\Private\Publication;

use App\Entity\Publication;
use App\Entity\PublicationComments;
use App\Entity\User;
use App\Repository\PublicationCommentsRepository;
use App\Security\Voter\PublicationCommentsVoter;
use App\Service\NotificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/private/publication/comments')]
#[IsGranted("IS_AUTHENTICATED_FULLY")]
final class CommentsController extends AbstractController
{

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('/{id}/new', name: 'api_publication_comments_new', methods: ['POST'])]
    public function new(
        #[MapRequestPayload("json", ["groups" => "comments.postable"])]
        PublicationComments $comment,
        Publication $publication,
        PublicationCommentsRepository $commentRipository,
        Request $request,
        NotificationService $notification
        ): Response
    {
        /**
         * @var User $currentUser
         */
        $currentUser = $this->getUser();
        $currentProfil = $currentUser->getProfil();

        $idParent = json_decode($request->getContent(), true)["parent"] ?? null;
        $now = new \DateTimeImmutable();
        $comment->setPublication($publication);
        $comment->setCreatedAt($now);
        $comment->setLikeCount(0);
        $comment->setUpdatedAt($now);
        $comment->setProfil($currentProfil);
        $comment->setReplyCount(0);

        $commentParent = $idParent ? $commentRipository->findOneBy(["id" => $idParent]) : null;
        $comment->setCommentParent($commentParent);
        
        $this->entityManager->persist($comment);
        $this->entityManager->flush();

        if($currentProfil != $publication->getProfil()) {
            $notification->setNotification(
            recipient: $publication->getProfil(),
            sender: $currentProfil,
            title: "Nouveau commentaire",
            target: "publication",
            targetId: $publication->getId(),
            type: "create_comments",
            message: " a commenté: ".$comment->getContent()
        );
        }
        return $this->json($comment, 200, [], ["groups" => "comments.show"]);
    }

    #[Route('/{id}/edit', name: 'api_publication_comments_edit', methods: ['POST'])]
    #[IsGranted(PublicationCommentsVoter::ACTION, subject: "oldComment")]
    public function edit(
        #[MapRequestPayload("json", ["comments.postable"])]
        PublicationComments $comment,
        PublicationComments $oldComment
        ): Response
    {
        $oldComment->setContent($comment->getContent());
        $oldComment->setUpdatedAt(new \DateTimeImmutable());
        $this->entityManager->persist($oldComment);
        $this->entityManager->flush();
        return $this->json($oldComment, 200, [], ["groups" => "comments.show"]);
    }

    #[Route('/{id}', name: 'api_publication_comments_delete', methods: ['POST'])]
    #[IsGranted(PublicationCommentsVoter::ACTION, subject: "comment")]
    public function delete(PublicationComments $comment): Response
    {
        $this->entityManager->remove($comment);
        $this->entityManager->flush();
        return $this->json(["success" => true], 200);
    }
}
