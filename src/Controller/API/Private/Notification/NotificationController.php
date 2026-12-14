<?php

namespace App\Controller\API\Private\Notification;

use App\Entity\Notifications;
use App\Entity\User;
use App\Repository\NotificationsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route("/api/private/notification")]
#[IsGranted("IS_AUTHENTICATED_FULLY")]
final class NotificationController extends AbstractController
{

    public function __construct(private readonly EntityManagerInterface $entity_manager)
    {
    }
    #[Route('/', name: 'api_notification_listing', methods: ["GET"])]
    public function index(NotificationsRepository $notificationsRepository, Request $request): JsonResponse
    {
        $page = $request->query->getInt("page", 1);
        $limit = 10;
        $notifications = $notificationsRepository->fetchNotification();

        return $this->json($notifications, 200, [], [
            "limit" => $limit,
            "currentpage" => (int)$page
        ]);
    }

    #[Route("/noread", name: "api_notification_noread", methods: ["GET"])]
    public function noRead(NotificationsRepository $notificationsRepository): JsonResponse {
        return $this->json(["count" => $notificationsRepository->noRead()], 200);
    }

    #[Route("/{id}/read", name: "api_notification_read", methods: ["GET"])]
    public function readOn(Notifications $notifications) 
    {
        $notifications->setReadAt(new \DateTimeImmutable());
        $notifications->setIsRead(true);
        $this->entity_manager->persist($notifications);
        $this->entity_manager->flush();
        return $this->json(["success" => true], 200);
    }

    #[Route("/read-all", name: "api_notification_readall", methods: ["GET"])] 
    public function readall(NotificationsRepository $notificationsRepository):JsonResponse 
    {
        /**
         * @var User $currentUser
         */
        $currentUser = $this->getUser();
        $currentProfil = $currentUser->getProfil();
        $notifications = $notificationsRepository->findBy(["recipient" => $currentProfil, "isRead" => false]);

        foreach($notifications as $notification) {
            $notification->setReadAt(new \DateTimeImmutable());
            $notification->setIsRead(true);
            $this->entity_manager->persist($notification);
        }
        
        $this->entity_manager->flush();
        return $this->json(["success" => true], 200);
    }
}

