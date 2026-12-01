<?php

namespace App\Controller\API\Public;

use App\Entity\Profil;
use App\Repository\NormeIsoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route("/api/public/iso")]
final class IsoController extends AbstractController {

    #[Route("/all", name: "api_iso_listing", methods: ["POST"])]
    public function listing(Profil $profil,NormeIsoRepository $isoRepository): JsonResponse
    {
        $iso = $isoRepository->findBy(["profil" => $profil], ["id" => "desc"]);
        return $this->json($iso, 200, [], ["groups" => "iso.show"]);
    }
}