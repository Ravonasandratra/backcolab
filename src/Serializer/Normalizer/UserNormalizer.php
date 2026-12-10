<?php

namespace App\Serializer\Normalizer;

use App\DTO\Publication\CommentDTO;
use App\DTO\Publication\PublicationDTO;
use App\DTO\Users\NearUserDTO;
use App\Entity\Publication;
use App\Entity\PublicationComments;
use App\Entity\User;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Liip\ImagineBundle\Imagine\Cache\CacheManager;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;


class UserNormalizer implements NormalizerInterface
{
    public function __construct(
        #[Autowire(service: 'serializer.normalizer.object')]
        private NormalizerInterface $normalizer,
        private CacheManager $cache
    ) {
    }

    public function normalize(
        $object,
        ?string $format = null,
        array $context = []
    ): array {
        $data = [];
        foreach ($object as $obj) {
            if ($obj instanceof User) {
                $obj->getAvatar()
                    ? $obj->setAvatar(
                        $this->cache->getBrowserPath(
                            "/media/avatar/" . $obj->getAvatar(),
                            "avatar"
                        )
                    )
                    : null;

                $data[] = $this->normalizer->normalize(
                    $obj,
                    $format,
                    $context
                );
            }
            if(is_array($obj) && $obj[0] instanceof User) {
                $u = $obj[0];
                $userDTO = new NearUserDTO();
                $userDTO->id = $u->getId();
                $userDTO->firstname = $u->getFirstname();
                $userDTO->lastname = $u->getLastname();
                $userDTO->avatar = $u->getAvatar() ? $this->cache->getBrowserPath("/media/avatar/" . $u->getAvatar(), "avatar"): null;
                $userDTO->description = $u->getDescription();
                $userDTO->subCategories = $u->getProfil()->getSubCategories();
                $userDTO->coordonne = $obj["coord"];
                $userDTO->level = $u->getLevel();
                $userDTO->distance = ceil($obj["distance"]) ?? null;

                $data[] = $this->normalizer->normalize(
                    $userDTO,
                    $format,
                    $context
                );
            }
            if(is_array($obj) && $obj[0] instanceof Publication) {
                $pub = new PublicationDTO();
                $p = $obj[0];
                
                $medias = $obj[0]->getPublicationMedia();

                $tempsMedia = [];
                foreach($medias as $media) {
                    if(str_starts_with($media->getType(), "image/")) {
                        $media->setPath($this->cache->getBrowserPath("/media/publish/".$media->getPath(), "publication_listing"));
                    }
                    else {
                        $media->setPath("/media/publish/". $media->getPath());
                    }
                    $media->setPublication(null);
                    $tempsMedia[] = $media;
                }

                $pub->id = $p->getId();
                $pub->content = $p->getContent();
                $pub->likeCount = $p->getLikeCount();
                $pub->createdAt = $p->getCreatedAt();
                $pub->updatedAt = $p->getUpdatedAt();
                $pub->publicationMedia = $tempsMedia;
                $pub->userId = $obj["id"];
                $pub->userFullName = $obj["firstname"] . " " . $obj["lastname"];

                $data[] = $this->normalizer->normalize(
                    $pub,
                    $format,
                    $context
                );
            }
            if(is_array($obj) && $obj[0] instanceof PublicationComments) {
                $comment = new CommentDTO();
                $c = $obj[0];
                $comment->userId = $obj["id"];
                $comment->userFullName = $obj["firstname"] . " " . $obj["lastname"];
                $comment->id = $c->getId();
                $comment->content = $c->getContent();
                $comment->likeCount = $c->getLikeCount();
                $comment->parent = $c->getCommentParent() ? $c->getCommentParent()->getId() : null;
                $comment->createdAt = $c->getCreatedAt();
                $comment->updatedAt = $c->getUpdatedAt();
                $data[] = $this->normalizer->normalize(
                    $comment,
                    $format,
                    $context
                );
            }
        }

        return [
            'data' => $data,
            'total' => $object->count(),
            'maxPage' => ceil($object->count() / $context['limit']),
            'currentpage' => $context['currentpage'] ?? 1
        ];
    }

    public function supportsNormalization(
        $data,
        ?string $format = null,
        array $context = []
    ): bool {
        return $data instanceof Paginator;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Paginator::class => true,
        ];
    }
}
