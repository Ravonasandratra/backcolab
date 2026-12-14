<?php

namespace App\Controller\API\Private\Task;

use App\DTO\Task\NewWorkDTO;
use App\DTO\Task\StatusWorkDTO;
use App\Entity\Notifications;
use App\Entity\Profil;
use App\Entity\User;
use App\Entity\Work;
use App\Repository\WorkRepository;
use App\Repository\WorkTasksRepository;
use App\Security\Voter\WorkVoter;
use App\Service\NotificationService;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/private/work')]
#[IsGranted("IS_AUTHENTICATED_FULLY")]
final class WorkController extends AbstractController
{

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    #[Route('/{id}/new', name: 'api_work_new', methods: ['POST'])]
    public function new(
        #[MapRequestPayload("json", ["groups" => "work.postable"])]
        NewWorkDTO $newWorkDTO,
        Profil $profil,
        NotificationService $notification
    ): JsonResponse
    {
        $work = new Work();

        /**
         * @var User $currentUser
         */
        $currentUser = $this->getUser();
        $currentProfil = $currentUser->getProfil();

        $days = "+ $newWorkDTO->days days";
        $title = $newWorkDTO->title;

        if($profil == $currentUser->getProfil()) {
            return $this->json(["messages" => "Vous n'avez pas de créer de travaille pour vous même!"], 403);
        }

        $work->setTitle($title);
        $work->setClient($currentProfil);
        $work->setProvider($profil);
        $work->setCreatedAt(new DateTimeImmutable());
        $work->setEstimatedAt(new DateTimeImmutable($days));
        $work->setValidForClientAt(new DateTimeImmutable());
        $work->setStatus("pending");

        $this->entityManager->persist($work);
        $this->entityManager->flush();
        
        $notification->setNotification(
            recipient: $profil,
            sender: $currentProfil,
            title: "Création d'un travail",
            target: "work",
            targetId: $work->getId(),
            type: "create_work",
            message: "vous a soumis une nouvelle demande de travail nécessitant votre confirmation."
        );

        return $this->json($work, 200, [], ["groups" => ["work.show"]]);
    }

    #[Route("/all", name: "api_work_listing", methods: ["GET"])]
    public function list(WorkRepository $workRepository): JsonResponse
    {
        /**
         * @var User $currentUser
         */
        $currentUser = $this->getUser();
        $id = $currentUser->getProfil()->getId();
        $work = $workRepository->fetchMyWorks($id);
        return $this->json(["works" => $work], 200);
    }

    #[Route('/{id}/edit', name: 'api_work_edit', methods: ['POST'])]
    #[IsGranted(WorkVoter::ACTION, subject: "work")]
    public function edit(
        #[MapRequestPayload("json", ["groups" => "work.postable"])]
        NewWorkDTO $newWorkDTO,
        Work $work,
        ): JsonResponse
    {
        $work->setTitle($newWorkDTO->title);
        $days = "+ $newWorkDTO->days days";
        $newEstimated = $work->getBeginAt() ? $work->getBeginAt()->modify($days) : $work->getCreatedAt()->modify($days);
        $work->setEstimatedAt($newEstimated);

        $this->entityManager->persist($work);
        $this->entityManager->flush();

        return $this->json(["success" => true], 200);
    }

    #[Route('/{id}/delete', name: 'api_work_delete', methods: ['POST'])]
    #[IsGranted(WorkVoter::REFUSED, subject: "work")]
    public function delete(Work $work, NotificationService $notification): JsonResponse
    {
        $notification->setNotification(
            recipient: $work->getProvider(),
            sender: $work->getClient(),
            title: "Travail refusé et supprimé",
            target: "work",
            targetId: $work->getId(),
            type: "delete_work",
            message: "vous a refusé d'exécuter votre travail, Contactez le pour plus d'information."
        );

        $this->entityManager->remove($work);
        $this->entityManager->flush();
        return $this->json(["success" => true], 200);
    }

    #[Route('/{id}/accept', name: 'api_work_accept', methods: ['POST'])]
    #[IsGranted(WorkVoter::REFUSED, subject: "work")]
    public function validate(Work $work, NotificationService $notification): JsonResponse
    {
        $notification->setNotification(
            recipient: $work->getProvider(),
            sender: $work->getClient(),
            title: "Travail accepté",
            target: "work",
            targetId: $work->getId(),
            type: "accept_work",
            message: "vous a accepté d'exécuter votre travail, Vous pouvez commencer"
        );
        $work->setStatus("accepted");
        $this->entityManager->persist($work);
        $this->entityManager->flush();
        return $this->json(["success" => true], 200);
    }

    #[Route('/{id}/refuse', name: 'api_work_refushed', methods: ['POST'])]
    #[IsGranted(WorkVoter::REFUSED, subject: "work")]
    public function refushed(Work $work, NotificationService $notification): JsonResponse
    {
        $notification->setNotification(
            recipient: $work->getProvider(),
            sender: $work->getClient(),
            title: "Travail refusé",
            target: "work",
            targetId: $work->getId(),
            type: "refuse_work",
            message: "vous a refusé d'exécuter votre travail, Contactez le pour plus d'information."
        );
        $work->setStatus("refused");
        $this->entityManager->persist($work);
        $this->entityManager->flush();

        return $this->json([
            "id" => $work->getId(),
            "status" =>$work->getStatus()
        ]);
    }

    #[Route("/{id}/show", name: "api_work_show", methods: ["GET"])]
    #[IsGranted(WorkVoter::VIEW, subject: "work")]
    public function show(Work $work): JsonResponse {
        return $this->json($work, 200, [], ["groups" => "work.show"]);
    }
}
