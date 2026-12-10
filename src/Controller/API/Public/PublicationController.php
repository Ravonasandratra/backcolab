<?php 

namespace App\Controller\API\Public;

use App\Entity\Publication;
use App\Repository\PublicationCommentsRepository;
use App\Repository\PublicationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route("/api/public/publication")]
final class PublicationController extends AbstractController{
    #[Route(name: "api_publication_listing", methods: ["GET"])]
    public function all(
        PublicationRepository $publicationRepository, 
        Request $request): JsonResponse
    {
        $category = $request->query->get("category");
        $page = $request->query->getInt("page", 1);
        $limit = $request->query->getInt("limit", 25);
        $publications = $publicationRepository->listingPublication($category, $page, $limit);

        return $this->json($publications, 200, [], 
            [
                "limit" => $limit,
                "currentpage" => (int)$page
            ]);
    }

    #[Route("/{id}/comments", name: "api_publication_comments", methods: ["GET"])]
    public function comments(
        Publication $pub, 
        PublicationCommentsRepository $commentRipository, Request $request): JsonResponse
    {
        $page = $request->attributes->getInt("page", 1);
        $limit = $request->attributes->getInt("limit", 15);
        $comments = $commentRipository->fetchComments($pub->getId(), $page, $limit);
        return $this->json($comments, 200, [], [
            "limit" => $limit,
            "currentPage" => $page
        ]);
    }
}