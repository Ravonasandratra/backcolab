<?php
namespace App\DTO\Task;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class StatusWorkDTO {

    #[Assert\NotBlank()]
    #[Assert\Choice(["loaded", "pending", "to do", "refused", "finished"])]
    #[Groups(["groups" => "work.status"])]
    public string $status;
}