<?php

namespace App\Controller\API\Private\Publication;

use App\Entity\Publication;
use App\Entity\PublicationMedia;
use App\Entity\User;
use App\Security\Voter\PublicationVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/private/publication')]
#[IsGranted("IS_AUTHENTICATED_FULLY")]
final class PublicationController extends AbstractController
{

    public function __construct(private readonly EntityManagerInterface $entityManager) {}

    #[Route('/new', name: 'api_publication_new', methods: ['POST'])]
    public function new(
        #[MapRequestPayload("form", ["groups" => "publication.postable"])]
        Publication $publication,
        Request $request
    ): JsonResponse {
        /**
         * @var User $currentUser
         */
        $currentUser = $this->getUser();
        $now = new \DateTimeImmutable();
        $publication->setCreatedAt($now);
        $publication->setUpdatedAt($now);
        $publication->setProfil($currentUser->getProfil());
        $publication->setIsValid(false);
        $publication->setLikeCount(0);
        $currentUser->getCategory() ? $publication->setCategory($currentUser->getCategory()) : $publication->setCategory("all");

        $files = $request->files->all()["files"]?? [];
        
        $mediaEntities = [];
        
        if(is_array($files) && count($files) > 0) {
            $i = 0;
            /**
             * @var UploadedFile $file
             */
            foreach($files as $file) {

                $media = new PublicationMedia();
                $media->setCreatedAt($now);
                $media->setFile($file);
                $media->setPosition($i);
                $media->setType($file->getMimeType());
                $media->setPublication($publication);
                if (str_starts_with("image/", $file->getMimeType()) && $file->getSize() > 3670016) 
                {
                    return $this->json(["message" => "La taille d'image doit inferieur de 35Mo"], 422);
                };
                $mediaEntities[] = $media;
                $i++;
            }
        }
        if($files instanceof UploadedFile) {
            $media = new PublicationMedia();
            $media->setCreatedAt($now);
            $media->setFile($files);
            $media->setType($files->getMimeType());
            $media->setPublication($publication);
            $media->setPosition(0);
            if (str_starts_with("image/", $files->getMimeType()) && $files->getSize() > 3670016) 
            {
                return $this->json(["message" => "La taille d'image doit inferieur de 35Mo"], 422);
            };
            $this->entityManager->persist($media);
        }
        $this->entityManager->persist($publication);
        foreach($mediaEntities as $entity) {
            $this->entityManager->persist($entity);
        }

        $this->entityManager->flush();

        return $this->json($publication, 200, [], ["groups" => "publication.show"]);
    }

    #[Route('/{id}/edit', name: 'api_publication_edit', methods: ['POST'], requirements: ["id" => "\d+"])]
    #[IsGranted(PublicationVoter::ACTION, subject: "oldPub")]
    public function edit(
        #[MapRequestPayload("form", ["groups" => "publication.postable"])]
        Publication $newPublication,
        Publication $oldPub,
        Request $request
    ): Response
    {
        /**
         * @var User $currentUser
         */
        $currentUser = $this->getUser();
        $now = new \DateTimeImmutable();
        $oldPub->setUpdatedAt($now);
        $oldPub->setContent($newPublication->getContent());

        $files = $request->files->all()["files"]?? [];
        $mediaEntities = [];
        
        if(is_array($files) && count($files) > 0) {
            $i = 0;
            /**
             * @var UploadedFile $file
             */
            foreach($files as $file) {
                $media = new PublicationMedia();
                $media->setCreatedAt($now);
                $media->setFile($file);
                $media->setPosition($i);
                $media->setType($file->getMimeType());
                $media->setPublication($oldPub);
                if (str_starts_with("image/", $file->getMimeType()) && $file->getSize() > 3670016) 
                {
                    return $this->json(["message" => "La taille d'image doit inferieur de 35Mo"], 422);
                };
                $mediaEntities[] = $media;
                $i++;
            }
        }
        if($files instanceof UploadedFile) {
            $media = new PublicationMedia();
            $media->setCreatedAt($now);
            $media->setFile($files);
            $media->setType($files->getMimeType());
            $media->setPublication($$oldPub);
            $media->setPosition(0);
            if (str_starts_with("image/", $files->getMimeType()) && $files->getSize() > 3670016) 
            {
                return $this->json(["message" => "La taille d'image doit inferieur de 35Mo"], 422);
            };
            $this->entityManager->persist($media);
        }
        $this->entityManager->persist($oldPub);
        foreach($mediaEntities as $entity) {
            $this->entityManager->persist($entity);
        }

        $this->entityManager->flush();

        return $this->json($oldPub, 200, [], ["groups" => "publication.show"]);
    }

    #[Route('/{id}', name: 'api_publication_delete', methods: ['POST'], requirements: ["id" => "\d+"])]
    #[IsGranted(PublicationVoter::ACTION, subject: "publication")]
    public function delete(Publication $publication): Response
    {
        $publication->setDeletedAt(new \DateTimeImmutable());
        $this->entityManager->persist($publication);
        $this->entityManager->flush();
        return $this->json(['success' => true], 200);
    }
}
