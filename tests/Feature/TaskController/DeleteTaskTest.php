<?php

namespace Tests\Feature\TaskController;

use App\Enums\TaskStatusEnum;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeleteTaskTest extends TestCase
{
    use RefreshDatabase;

    private Task $task;

    public function setUp(): void
    {
        parent::setUp();

        $this->task = Task::factory()->create([
            'title' => 'Old title',
            'description' => 'Old description',
            'status' => TaskStatusEnum::DOING->value
        ]);
    }

    private function getRoute(int|Task|null $task): string
    {
        return route('tasks.destroy', $task);
    }

    #[Test]
    public function delete_task_successfully(): void
    {
        $route = $this->getRoute($this->task);

        $oldTaskCount = Task::count();

        $response = $this->deleteJson($route);

        $response->assertStatus(200)->assertJson(['status' => 'ok']);

        $this->assertEquals($oldTaskCount - 1, Task::count());
    }


    #[Test]
    public function trying_to_delete_non_existed_task_leads_to_error(): void
    {
        $route = $this->getRoute(999999);                                        

        $response = $this->deleteJson($route);
      
        $response->assertStatus(404);
    }
}    