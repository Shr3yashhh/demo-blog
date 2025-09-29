<?php

namespace App\Facades\Services;

use App\Repositories\Interfaces\ArticleRepositoryInterface;
use App\Repositories\Interfaces\CommentRepositoryInterface;
use App\Repositories\Interfaces\LikeRepositoryInterface;
use Symfony\Component\HttpFoundation\Response;

class CheckAuthorizationFacadeService
{
    public function __construct(
        protected ArticleRepositoryInterface $articleRepository,
        protected CommentRepositoryInterface $commentRepository,
        protected LikeRepositoryInterface $likeRepository,
    ) {
    }

    public function handle(string $entityId, string $entityType, ?string $causerId = null): object
    {
        $repo = $this->resolveRepo($entityType);

        $entity = $repo->fetch($entityId);

        if ((int) $entity?->user_id != $causerId) {
            throw new \Exception("You are not authorized to perform this action.", Response::HTTP_FORBIDDEN);
        }

        return $entity;
    }

    private function resolveRepo(string $entityType)
    {
        //config

        return match (strtolower($entityType)) {
            "article" => $this->articleRepository,
            "comment" => $this->commentRepository,
            "like"    => $this->likeRepository,
            default   => throw new \Exception("Invalid entity type.", Response::HTTP_BAD_REQUEST),
        };
    }

}