<?php

namespace App\DTO\Item;

use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class ProductDTO {
    #[Assert\NotBlank()]
    #[Groups(["products.postable"])]
    public string $name;

    #[Assert\NotBlank()]
    #[Groups(["products.postable"])]
    public string $description;

    #[Groups(["products.postable"])]
    public string $price;

    #[Groups([ "products.postable"])]
    public string $unitPrice;

    #[Groups(["products.postable"])]
    #[Assert\NotBlank()]
    #[Assert\Image(maxSize: "25Mo")]
    public string $image;
}