<?php

namespace App\Service;

class PaginationService
{
    private const MAX_PAGE = 10000;
    private const MAX_LIMIT = 100;
    private const MIN_PAGE = 1;
    private const MIN_LIMIT = 1;
    private const DEFAULT_PAGE = 1;
    private const DEFAULT_LIMIT = 10;

    /**
     * Validate and normalize pagination parameters
     */
    public function validatePaginationParams(int $page, int $limit): array
    {
        // Force defaults for invalid values
        if ($page < self::MIN_PAGE || $page > self::MAX_PAGE) {
            $page = self::DEFAULT_PAGE;
        }

        if ($limit < self::MIN_LIMIT || $limit > self::MAX_LIMIT) {
            $limit = self::DEFAULT_LIMIT;
        }

        return [
            'page' => $page,
            'limit' => $limit,
            'offset' => ($page - 1) * $limit
        ];
    }

    /**
     * Create pagination metadata
     */
    public function createPaginationData(int $page, int $limit, int $total): array
    {
        $validated = $this->validatePaginationParams($page, $limit);
        $totalPages = $total > 0 ? (int) ceil($total / $validated['limit']) : 1;
        $totalPages = max(1, min($totalPages, self::MAX_PAGE));

        return [
            'page' => $validated['page'],
            'limit' => $validated['limit'],
            'total' => $total,
            'pages' => $totalPages,
            'hasNext' => $validated['page'] < $totalPages,
            'hasPrev' => $validated['page'] > 1
        ];
    }
}