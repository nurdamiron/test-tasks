<?php

namespace App\Repository;

use App\Entity\Task;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Task>
 */
class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    /**
     * Find tasks with pagination and optional status filter
     */
    public function findTasksWithPagination(int $page = 1, int $limit = 10, ?string $status = null, $user = null): array
    {
        $qb = $this->createQueryBuilder('t')
            ->orderBy('t.createdAt', 'DESC');

        if ($user !== null) {
            $qb->andWhere('t.user = :user')
               ->setParameter('user', $user);
        }

        if ($status !== null) {
            $qb->andWhere('t.status = :status')
               ->setParameter('status', $status);
        }

        // Protect from offset overflow
        $offset = max(0, ($page - 1) * $limit);
        $maxOffset = 10000 * 100; // Maximum reasonable offset

        if ($offset > $maxOffset) {
            $offset = 0; // If offset is too large, start from beginning
        }
        
        $qb->setFirstResult($offset)
           ->setMaxResults($limit);

        return $qb->getQuery()->getResult();
    }

    /**
     * Count total tasks with optional status filter
     */
    public function countTasks(?string $status = null, $user = null): int
    {
        $qb = $this->createQueryBuilder('t')
            ->select('COUNT(t.id)');

        if ($user !== null) {
            $qb->andWhere('t.user = :user')
               ->setParameter('user', $user);
        }

        if ($status !== null) {
            $qb->andWhere('t.status = :status')
               ->setParameter('status', $status);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * Find tasks by status
     */
    public function findByStatus(string $status): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.status = :status')
            ->setParameter('status', $status)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}