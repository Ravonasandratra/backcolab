<?php 

namespace App\DTO\Notification;

class SenderNotificationDTO {
    public ?string $fullName = null;

    public ?string $avatar = null;

    public ?int $senderId = null;

    public ?int $senderProfilId = null;
}