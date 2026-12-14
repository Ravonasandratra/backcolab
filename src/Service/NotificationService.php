<?php

namespace App\Service;

use App\Entity\Notifications;
use App\Entity\Profil;
use Doctrine\ORM\EntityManagerInterface;

class NotificationService {

    public function __construct(private readonly EntityManagerInterface $entity_manager)
    {
    }
    public function setNotification(
        ?Profil $recipient = null,
        ?Profil $sender = null,
        string $type,
        string $title,
        string $message,
        string $target,
        int $targetId,
        ?array $data = null,
    )
    {
        $notification = new Notifications();

        $notification->setRecipient($recipient);
        $notification->setSender($sender);
        $notification->setTitle($title);
        $notification->settarget($target);
        $notification->setType($type);
        $notification->setTargetId($targetId);
        $notification->setIsRead(false);
        $notification->setMessage($message);
        $notification->setData($data);
        $notification->setCreatedAt(new \DateTimeImmutable());

        $this->entity_manager->persist($notification);
        $this->entity_manager->flush();
    }
}