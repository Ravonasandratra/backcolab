<?php

namespace App\DTO\Notification;

class NotificationDTO {

    public ?int $id = null;

    public ?string $type = null;

    public ?string $title = null;

    public ?string $message = null;

    public ?string $target = null;

    public ?int $targetId = null;

    public ?array $data = null;

    public ?bool $isRead = null;

    public ?\DateTimeImmutable $createdAt = null;

    public ?\DateTimeImmutable $readAt = null;

    public ?SenderNotificationDTO $sender = null;
}
