<?php

namespace App\DTO\Task;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class NewTaskDTO {
    #[Groups(["task.postable"])]
    #[Assert\NotBlank()]
    public string $title;

    #[Groups(["task.postable"])]
    #[Assert\Positive()]
    public int $days;
}