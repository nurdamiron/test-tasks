<?php

namespace App\Service;

use App\DTO\TaskCreateDTO;
use App\DTO\TaskUpdateDTO;
use App\Entity\Task;
use App\Entity\User;
use App\Repository\TaskRepository;
use App\Service\PaginationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class TaskService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private TaskRepository $taskRepository,
        private ValidatorInterface $validator,
        private PaginationService $paginationService
    ) {
    }

    /**
     * Get all tasks with pagination and optional status filter
     */
    public function getTasks(int $page = 1, int $limit = 10, ?string $status = null, $user = null): array
    {
        $paginationParams = $this->paginationService->validatePaginationParams($page, $limit);

        $tasks = $this->taskRepository->findTasksWithPagination(
            $paginationParams['offset'],
            $paginationParams['limit'],
            $status,
            $user
        );
        $total = $this->taskRepository->countTasks($status, $user);

        $paginationData = $this->paginationService->createPaginationData(
            $paginationParams['page'],
            $paginationParams['limit'],
            $total
        );

        return [
            'tasks' => array_map(fn(Task $task) => $task->toArray(), $tasks),
            'pagination' => $paginationData
        ];
    }

    /**
     * Get task by ID
     */
    public function getTask(int $id): ?Task
    {
        return $this->taskRepository->find($id);
    }

    /**
     * Create new task
     */
    public function createTask(TaskCreateDTO $dto, User $user): Task
    {
        $task = new Task();
        $task->setTitle($dto->title);
        $task->setDescription($dto->description);
        $task->setStatus($dto->status);
        $task->setUser($user);

        $this->entityManager->persist($task);
        $this->entityManager->flush();

        return $task;
    }

    /**
     * Update existing task
     */
    public function updateTask(Task $task, TaskUpdateDTO $dto): Task
    {
        if ($dto->title !== null) {
            $task->setTitle($dto->title);
        }

        if ($dto->description !== null) {
            $task->setDescription($dto->description);
        }

        if ($dto->status !== null) {
            $task->setStatus($dto->status);
        }

        $this->entityManager->flush();

        return $task;
    }

    /**
     * Delete task
     */
    public function deleteTask(Task $task): void
    {
        $this->entityManager->remove($task);
        $this->entityManager->flush();
    }

    /**
     * Validate DTO
     */
    public function validateCreateDTO(TaskCreateDTO $dto): ConstraintViolationListInterface
    {
        return $this->validator->validate($dto);
    }

    /**
     * Validate DTO
     */
    public function validateUpdateDTO(TaskUpdateDTO $dto): ConstraintViolationListInterface
    {
        return $this->validator->validate($dto);
    }
}