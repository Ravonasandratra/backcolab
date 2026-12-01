<?php

namespace App\DTO\Publication;

class PublicationDTO {

    public ?int $id = null;

    public ?string $content = null;

    public ?int $likeCount = null;

    public ?\DateTimeImmutable $createdAt = null;

    public ?\DateTimeImmutable $updatedAt = null;

    public ?array $publicationMedia = null;

    public ?string $userId = null;

    public ?string $userFullName = null;
}