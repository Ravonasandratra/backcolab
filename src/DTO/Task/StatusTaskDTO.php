<?php

namespace App\DTO\Task;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class StatusTaskDTO {
    #[Assert\NotBlank()]
    #[Assert\Choice(choices: ["loaded", "suspended", "to do", "finished"])]
    #[Groups(["workstatus.postable"])]
    public string $statusTask;
}