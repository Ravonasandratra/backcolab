<?php

namespace App\Controller\API\Public;

use App\Entity\Products;
use App\Entity\Profil;
use App\Repository\ProductsRepository;
use Liip\ImagineBundle\Imagine\Cache\CacheManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\UrlHelper;
use Symfony\Component\Routing\Attribute\Route;
use Vich\UploaderBundle\Storage\StorageInterface;

#[Route('/api/public/products')]
final class ProductsController extends AbstractController
{
    #[Route('/{id}', name: 'api_products_show', methods: ['GET'])]
    public function show(Products $product, StorageInterface $storage, UrlHelper $urlHelper): JsonResponse
    {
        $image = $storage->resolveUri($product, "imageFile");
        return $this->json(["image" => $urlHelper->getAbsoluteUrl($image)], 200);
    }

    #[Route('/{id}/list', name: 'api_products_listing', methods: ['GET'])]
    public function listing(Profil $profil, ProductsRepository $productsRepository, CacheManager $cache): JsonResponse
    {
        $products = $productsRepository->findBy(["profil" => $profil], ["id" => "DESC"]);
        if(count($products) > 0) {
           $products = array_map(fn($product) => $product->setImage($cache->getBrowserPath("/images/products/".$product->getImage(), "products_show")), $products);
        }
        return $this->json(["products" => $products], 200, [], ["groups" => "products.show"]);
    }
}