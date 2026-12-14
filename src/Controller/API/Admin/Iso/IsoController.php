<?php

namespace App\Controller\API\Admin\Iso;

use App\Entity\NormeIso;
use App\Entity\Profil;
use App\Entity\User;
use App\Service\NotificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/admin/iso')]
#[IsGranted(["ROLE_ADMIN", "ROLE_PROP", "ROLE_SUPERADMIN"])]
final class IsoController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('/{id}/new', name: 'api_iso_new', methods: ['POST'])]
    public function new(
        #[MapRequestPayload("json", ["groups" => "iso.postable"])]
        NormeIso $iso,
        Profil $profil,
        NotificationService $notification
    ): JsonResponse
    { 
        /**
         * @var User $currentUser;
         */
        $currentUser = $this->getUser();
        $now = new \DateTimeImmutable();
        $iso->setProfil($profil);
        $iso->setCreatedAt($now);
        $iso->setUpdatedAt($now);
        $this->entityManager->persist($iso);
        $this->entityManager->flush();

        $notification->setNotification(
            recipient: $profil,
            sender: $currentUser->getProfil(),
            title: "Norme ISO créé",
            target: "normeIso",
            targetId: $iso->getId(),
            type: "create_Iso",
            message: "vous a ajouté un norme iso de ".$iso->getReference()
        );
        return $this->json($iso, 200, [], ["groups" => "iso.show"]);
    }

    #[Route('/{id}', name: 'api_iso_show', methods: ['GET'])]
    public function show(NormeIso $iso): JsonResponse
    {
        return $this->json($iso, 200, [], ["groups" => "iso.show"]);
    }

    #[Route('/{id}/edit', name: 'api_iso_edit', methods: ['GET', 'POST'])]
    public function edit(
        #[MapRequestPayload("jon", ["groups" => "iso.postable"])]
        NormeIso $iso,
        NotificationService $notification
        ): JsonResponse
    {
        /**
         * @var User $currentUser;
         */
        $currentUser = $this->getUser();
        $notification->setNotification(
            recipient: $iso->getProfil(),
            sender: $currentUser->getProfil(),
            title: "Norme ISO modifié",
            target: "normeIso",
            targetId: $iso->getId(),
            type: "edit_Iso",
            message: "a modifié votre norme iso ".$iso->getReference()
        );

        $iso->setUpdatedAt(new \DateTimeImmutable());
        $this->entityManager->persist($iso);
        $this->entityManager->flush();
        return $this->json($iso, 200, [], ["groups" => "iso.show"]);
    }

    #[Route('/{id}', name: 'api_iso_delete', methods: ['POST'])]
    public function delete(NormeIso $iso, NotificationService $notification): Response
    {
        /**
         * @var User $currentUser;
         */
        $currentUser = $this->getUser();
        $this->entityManager->remove($iso);
        $this->entityManager->flush();
        
        $notification->setNotification(
            recipient: $iso->getProfil(),
            sender: $currentUser->getProfil(),
            title: "Norme ISO supprimé",
            target: "normeIso",
            targetId: $iso->getId(),
            type: "delete_Iso",
            message: "a supprimé votre norme iso ".$iso->getReference()
        );

        return $this->json(["message" => "L'iso ".$iso->getReference(). " a bien supprimer!"], 200);
    }
}
