<?php

namespace App\DTO\Task;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class NewWorkDTO {

    #[Assert\NotBlank()]
    #[Groups(["work.postable"])]
    public string $title;

    #[Assert\Positive()]
    #[Assert\NotBlank()]
    #[Groups(["work.postable"])]
    public int $days;
}