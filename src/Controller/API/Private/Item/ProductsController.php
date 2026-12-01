<?php

namespace App\Controller\API\Private\Item;

use App\Entity\Products;
use App\Entity\User;
use App\Repository\ProductsRepository;
use App\Security\Voter\ProductsVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/private/products')]
#[IsGranted("IS_AUTHENTICATED_FULLY")]
final class ProductsController extends AbstractController
{

    public function __construct(private readonly  EntityManagerInterface $entityManager)
    {
    }
    #[Route('/new', name: 'api_products_new', methods: ['POST'])]
    public function new(
        #[MapRequestPayload(
            acceptFormat: "form",
            serializationContext: ["groups" => "products.postable"], 
            validationGroups: ["create"])
        ]
        Products $product,
    ): JsonResponse
    {
        /**
         * @var User|null $user
         */
        $user = $this->getUser();
        $product->setProfil($user->getProfil());
        $product->setCreatedAt(new \DateTimeImmutable());
        $this->entityManager->persist($product);
        $this->entityManager->flush();
        return $this->json($product, 200, [], ["groups" => "products.show"]);
    }


    #[Route('/{id}/edit', name: 'api_products_edit', methods: ['GET', 'POST'])]
    #[IsGranted(ProductsVoter::ACTION, subject: "product")]
    public function edit(
        #[MapRequestPayload(
            acceptFormat: ["form", "json"], 
            serializationContext: ["groups" => "products.postable"]
        )]
        Products $newProduct,
        Products $product
        ): JsonResponse
    {
        $product->setName($newProduct->getName());
        $product->setDescription($newProduct->getDescription());
        $product->setPrice($newProduct->getPrice());
        $product->setUnitPrice($newProduct->getUnitPrice());
        $product->setImageFile($newProduct->getImageFile());
        $this->entityManager->persist($product);
        $this->entityManager->flush();
        return $this->json($product, 200, [], ["groups" => "products.show"]);
    }

    #[Route('/{id}/delete', name: 'api_products_delete', methods: ['POST'])]
    #[IsGranted(ProductsVoter::ACTION, subject: "product")]
    public function delete(Products $product): JsonResponse
    {
        $this->entityManager->remove($product);
        $this->entityManager->flush();

        return $this->json(["message" => "Le produits ".$product->getName(). "a été supprimer!"], 200);
    }
}
