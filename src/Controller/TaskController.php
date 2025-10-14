<?php

namespace App\Controller;

use App\DTO\TaskCreateDTO;
use App\DTO\TaskUpdateDTO;
use App\Entity\Task;
use App\Exception\TaskNotFoundException;
use App\Exception\ValidationException;
use App\Service\TaskService;
use App\Service\ErrorHandlerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Psr\Log\LoggerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/tasks', name: 'api_tasks_')]
class TaskController extends AbstractController
{
    public function __construct(
        private TaskService $taskService,
        private ErrorHandlerService $errorHandler
    ) {
    }

    /**
     * Get all tasks with pagination and optional status filter
     */
    #[Route('', name: 'list', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function list(Request $request): JsonResponse
    {
        try {
            $page = (int) $request->query->get('page', 1);
            $limit = (int) $request->query->get('limit', 10);
            $status = $request->query->get('status');

            if ($status && !in_array($status, Task::STATUSES)) {
                return new JsonResponse([
                    'success' => false,
                    'error' => 'Invalid status. Must be one of: ' . implode(', ', Task::STATUSES)
                ], Response::HTTP_BAD_REQUEST);
            }

            $user = $this->getUser();
            $result = $this->taskService->getTasks($page, $limit, $status, $user);

            return new JsonResponse([
                'success' => true,
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return $this->errorHandler->handleException($e, 'fetching tasks');
        }
    }

    /**
     * Get task by ID
     */
    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function show(int $id): JsonResponse
    {
        try {
            // Validate ID is positive
            if ($id <= 0) {
                return new JsonResponse([
                    'success' => false,
                    'error' => 'Invalid task ID'
                ], Response::HTTP_BAD_REQUEST);
            }

            $task = $this->taskService->getTask($id);

            if (!$task) {
                throw new TaskNotFoundException($id);
            }

            return new JsonResponse([
                'success' => true,
                'data' => $task->toArray()
            ]);

        } catch (\Exception $e) {
            return $this->errorHandler->handleException($e, 'fetching task with ID: ' . $id);
        }
    }

    /**
     * Create new task
     */
    #[Route('', name: 'create', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function create(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse([
                    'success' => false,
                    'error' => 'Invalid JSON'
                ], Response::HTTP_BAD_REQUEST);
            }

            $dto = new TaskCreateDTO();
            $dto->title = $data['title'] ?? '';
            $dto->description = $data['description'] ?? null;
            $dto->status = $data['status'] ?? 'pending';
            $dto->sanitize();

            $violations = $this->taskService->validateCreateDTO($dto);
            if (count($violations) > 0) {
                throw new ValidationException($violations);
            }

            $user = $this->getUser();
            if (!$user) {
                return new JsonResponse([
                    'success' => false,
                    'error' => 'User not authenticated'
                ], Response::HTTP_UNAUTHORIZED);
            }
            $task = $this->taskService->createTask($dto, $user);

            return new JsonResponse([
                'success' => true,
                'data' => $task->toArray()
            ], Response::HTTP_CREATED);

        } catch (\Exception $e) {
            return $this->errorHandler->handleException($e, 'creating task');
        }
    }

    /**
     * Update task
     */
    #[Route('/{id}', name: 'update', methods: ['PUT'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function update(int $id, Request $request): JsonResponse
    {
        try {
            // Validate ID is positive
            if ($id <= 0) {
                return new JsonResponse([
                    'success' => false,
                    'error' => 'Invalid task ID'
                ], Response::HTTP_BAD_REQUEST);
            }

            $task = $this->taskService->getTask($id);

            if (!$task) {
                throw new TaskNotFoundException($id);
            }

            $data = json_decode($request->getContent(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse([
                    'success' => false,
                    'error' => 'Invalid JSON'
                ], Response::HTTP_BAD_REQUEST);
            }

            $dto = new TaskUpdateDTO();
            $dto->title = $data['title'] ?? null;
            $dto->description = $data['description'] ?? null;
            $dto->status = $data['status'] ?? null;
            $dto->sanitize();

            $violations = $this->taskService->validateUpdateDTO($dto);
            if (count($violations) > 0) {
                throw new ValidationException($violations);
            }

            $task = $this->taskService->updateTask($task, $dto);

            return new JsonResponse([
                'success' => true,
                'data' => $task->toArray()
            ]);

        } catch (\Exception $e) {
            return $this->errorHandler->handleException($e, 'updating task with ID: ' . $id);
        }
    }

    /**
     * Delete task
     */
    #[Route('/{id}', name: 'delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function delete(int $id, Request $request): JsonResponse
    {
        try {
            // Validate ID is positive
            if ($id <= 0) {
                return new JsonResponse([
                    'success' => false,
                    'error' => 'Invalid task ID'
                ], Response::HTTP_BAD_REQUEST);
            }

            $task = $this->taskService->getTask($id);

            if (!$task) {
                throw new TaskNotFoundException($id);
            }

            $this->taskService->deleteTask($task);

            return new JsonResponse([
                'success' => true,
                'message' => 'Task deleted successfully'
            ]);

        } catch (\Exception $e) {
            return $this->errorHandler->handleException($e, 'deleting task with ID: ' . $id);
        }
    }
}