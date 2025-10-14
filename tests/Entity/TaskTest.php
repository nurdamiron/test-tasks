<?php

namespace App\Tests\Entity;

use App\Entity\Task;
use App\Entity\User;
use PHPUnit\Framework\TestCase;

class TaskTest extends TestCase
{
    public function testTaskCreation(): void
    {
        $task = new Task();

        $this->assertNull($task->getId());
        $this->assertInstanceOf(\DateTimeInterface::class, $task->getCreatedAt());
        $this->assertInstanceOf(\DateTimeInterface::class, $task->getUpdatedAt());
        $this->assertEquals(Task::STATUS_PENDING, $task->getStatus());
    }

    public function testTaskSettersAndGetters(): void
    {
        $task = new Task();
        $user = new User();

        $task->setTitle('Test Task');
        $task->setDescription('Test Description');
        $task->setStatus(Task::STATUS_IN_PROGRESS);
        $task->setUser($user);

        $this->assertEquals('Test Task', $task->getTitle());
        $this->assertEquals('Test Description', $task->getDescription());
        $this->assertEquals(Task::STATUS_IN_PROGRESS, $task->getStatus());
        $this->assertSame($user, $task->getUser());
    }

    public function testTaskStatuses(): void
    {
        $this->assertContains(Task::STATUS_PENDING, Task::STATUSES);
        $this->assertContains(Task::STATUS_IN_PROGRESS, Task::STATUSES);
        $this->assertContains(Task::STATUS_COMPLETED, Task::STATUSES);
        $this->assertCount(3, Task::STATUSES);
    }

    public function testTaskToArray(): void
    {
        $task = new Task();
        $task->setTitle('Test Task');
        $task->setDescription('Test Description');
        $task->setStatus(Task::STATUS_PENDING);

        $array = $task->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('title', $array);
        $this->assertArrayHasKey('description', $array);
        $this->assertArrayHasKey('status', $array);
        $this->assertArrayHasKey('createdAt', $array);
        $this->assertArrayHasKey('updatedAt', $array);

        $this->assertEquals('Test Task', $array['title']);
        $this->assertEquals('Test Description', $array['description']);
        $this->assertEquals(Task::STATUS_PENDING, $array['status']);
    }

    public function testUpdatedAtChanges(): void
    {
        $task = new Task();
        $originalUpdatedAt = $task->getUpdatedAt();

        sleep(1);
        $task->setUpdatedAtValue();

        $this->assertNotEquals($originalUpdatedAt, $task->getUpdatedAt());
    }
}
