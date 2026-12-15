<?php

namespace Xaamin\Fractal\Pagination;

use Illuminate\Pagination\Paginator;
use League\Fractal\Pagination\PaginatorInterface;

class IlluminateSimplePaginatorAdapter implements PaginatorInterface
{
    /**
     * The paginator instance.
     *
     * @var \Illuminate\Pagination\Paginator<array-key, mixed>
     */
    protected $paginator;

    /**
     * Create a new illuminate pagination adapter.
     *
     * @param \Illuminate\Pagination\Paginator<array-key, mixed> $paginator
     *
     * @return void
     */
    public function __construct(Paginator $paginator)
    {
        $this->paginator = $paginator;
    }

    /**
     * Get the current page.
     *
     * @return int
     */
    public function getCurrentPage(): int
    {
        return $this->paginator->currentPage();
    }

    /**
     * Get the last page. A simple paginator does not know it, so it is always 0.
     *
     * @return int
     */
    public function getLastPage(): int
    {
        return 0;
    }

    /**
     * Get the total. A simple paginator does not know it, so it is always 0.
     *
     * @return int
     */
    public function getTotal(): int
    {
        return 0;
    }

    /**
     * Get the count.
     *
     * @return int
     */
    public function getCount(): int
    {
        return $this->paginator->count();
    }

    /**
     * Get the number per page.
     *
     * @return int
     */
    public function getPerPage(): int
    {
        return $this->paginator->perPage();
    }

    /**
     * Get the url for the given page.
     *
     * @param int $page
     *
     * @return string
     */
    public function getUrl(int $page): string
    {
        return $this->paginator->url($page);
    }

    /**
     * Get the paginator instance.
     *
     * @return \Illuminate\Pagination\Paginator<array-key, mixed>
     */
    public function getPaginator()
    {
        return $this->paginator;
    }
}
