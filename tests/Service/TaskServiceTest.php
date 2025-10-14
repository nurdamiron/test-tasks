<?php

namespace App\Tests\Service;

use App\DTO\TaskCreateDTO;
use App\DTO\TaskUpdateDTO;
use App\Entity\Task;
use App\Entity\User;
use App\Repository\TaskRepository;
use App\Service\PaginationService;
use App\Service\TaskService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\ConstraintViolationList;

class TaskServiceTest extends TestCase
{
    private TaskService $taskService;
    private EntityManagerInterface $entityManager;
    private TaskRepository $taskRepository;
    private ValidatorInterface $validator;
    private PaginationService $paginationService;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->taskRepository = $this->createMock(TaskRepository::class);
        $this->validator = $this->createMock(ValidatorInterface::class);
        $this->paginationService = $this->createMock(PaginationService::class);

        $this->taskService = new TaskService(
            $this->entityManager,
            $this->taskRepository,
            $this->validator,
            $this->paginationService
        );
    }

    public function testGetTasks(): void
    {
        $user = new User();
        $tasks = [new Task(), new Task()];

        $this->paginationService
            ->expects($this->once())
            ->method('validatePaginationParams')
            ->with(1, 10)
            ->willReturn(['page' => 1, 'limit' => 10, 'offset' => 0]);

        $this->taskRepository
            ->expects($this->once())
            ->method('findTasksWithPagination')
            ->with(0, 10, null, $user)
            ->willReturn($tasks);

        $this->taskRepository
            ->expects($this->once())
            ->method('countTasks')
            ->with(null, $user)
            ->willReturn(2);

        $this->paginationService
            ->expects($this->once())
            ->method('createPaginationData')
            ->with(1, 10, 2)
            ->willReturn([
                'currentPage' => 1,
                'totalPages' => 1,
                'totalItems' => 2
            ]);

        $result = $this->taskService->getTasks(1, 10, null, $user);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('tasks', $result);
        $this->assertArrayHasKey('pagination', $result);
        $this->assertCount(2, $result['tasks']);
    }

    public function testCreateTask(): void
    {
        $dto = new TaskCreateDTO();
        $dto->title = 'Test Task';
        $dto->description = 'Test Description';
        $dto->status = Task::STATUS_PENDING;

        $user = new User();

        $this->entityManager
            ->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(Task::class));

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $task = $this->taskService->createTask($dto, $user);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertEquals('Test Task', $task->getTitle());
        $this->assertEquals('Test Description', $task->getDescription());
        $this->assertEquals(Task::STATUS_PENDING, $task->getStatus());
        $this->assertSame($user, $task->getUser());
    }

    public function testUpdateTask(): void
    {
        $task = new Task();
        $task->setTitle('Old Title');
        $task->setStatus(Task::STATUS_PENDING);

        $dto = new TaskUpdateDTO();
        $dto->title = 'New Title';
        $dto->status = Task::STATUS_IN_PROGRESS;

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $updatedTask = $this->taskService->updateTask($task, $dto);

        $this->assertEquals('New Title', $updatedTask->getTitle());
        $this->assertEquals(Task::STATUS_IN_PROGRESS, $updatedTask->getStatus());
    }

    public function testDeleteTask(): void
    {
        $task = new Task();

        $this->entityManager
            ->expects($this->once())
            ->method('remove')
            ->with($task);

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $this->taskService->deleteTask($task);
    }

    public function testValidateCreateDTO(): void
    {
        $dto = new TaskCreateDTO();
        $dto->title = 'Test';
        $dto->status = Task::STATUS_PENDING;

        $violations = new ConstraintViolationList();

        $this->validator
            ->expects($this->once())
            ->method('validate')
            ->with($dto)
            ->willReturn($violations);

        $result = $this->taskService->validateCreateDTO($dto);

        $this->assertSame($violations, $result);
        $this->assertCount(0, $result);
    }

    public function testValidateUpdateDTO(): void
    {
        $dto = new TaskUpdateDTO();
        $dto->title = 'Updated Title';

        $violations = new ConstraintViolationList();

        $this->validator
            ->expects($this->once())
            ->method('validate')
            ->with($dto)
            ->willReturn($violations);

        $result = $this->taskService->validateUpdateDTO($dto);

        $this->assertSame($violations, $result);
        $this->assertCount(0, $result);
    }
}
