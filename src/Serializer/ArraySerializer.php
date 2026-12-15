<?php

namespace Xaamin\Fractal\Serializer;

use League\Fractal\Pagination\PaginatorInterface;
use Xaamin\Fractal\Pagination\IlluminateSimplePaginatorAdapter;
use League\Fractal\Serializer\ArraySerializer as BaseArraySerializer;

class ArraySerializer extends BaseArraySerializer
{
    /**
     * Serialize a collection.
     *
     * @param string|null $resourceKey
     * @param array<int|string, mixed> $data
     *
     * @return array<int|string, mixed>
     */
    public function collection(?string $resourceKey, array $data): array
    {
        return $resourceKey ? [ $resourceKey => $data ] : $data;
    }

    /**
     * Serialize an item.
     *
     * @param string|null $resourceKey
     * @param array<int|string, mixed> $data
     *
     * @return array<int|string, mixed>
     */
    public function item(?string $resourceKey, array $data): array
    {
        return $resourceKey ? [ $resourceKey => $data ] : $data;
    }

    /**
     * Serialize null resource.
     *
     * @return array<mixed>|null
     */
    public function null(): ?array
    {
        return null;
    }

     /**
     * Serialize the paginator.
     *
     * @param PaginatorInterface $paginator
     *
     * @return array<int|string, mixed>
     */
    public function paginator(PaginatorInterface $paginator): array
    {
        if ($paginator instanceof IlluminateSimplePaginatorAdapter) {
            $currentPage = (int) $paginator->getCurrentPage();

            $pagination = [
                'count' => (int) $paginator->getCount(),
                'per_page' => (int) $paginator->getPerPage(),
                'current_page' => $currentPage,
            ];

            $pagination['links'] = [];

            if ($currentPage > 1) {
                $pagination['links']['previous'] = $paginator->getUrl($currentPage - 1);
            }

            if ($pagination['count'] >= $pagination['per_page']) {
                $pagination['links']['next'] = $paginator->getUrl($currentPage + 1);
            }

            if (empty($pagination['links'])) {
                $pagination['links'] = (object) [];
            }

            return ['pagination' => $pagination];
        }

        return parent::paginator($paginator);
    }
}
