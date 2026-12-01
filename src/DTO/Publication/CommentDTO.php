<?php 

namespace App\DTO\Publication;

class CommentDTO {
    public ?int $id = null;
    public ?string $content = null;
    public ?int $likeCount = null;
    public ?int $parent = null;
    public ?\DateTimeImmutable $createdAt = null;
    public ?\DateTimeImmutable $updatedAt = null;
    public ?int $userId = null;
    public ?string $userFullName = null;
}