<?php

namespace Tests\Feature\TaskController;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class GetTaskTest extends TestCase {
    use RefreshDatabase;

    private Task $task;

    public function setUp(): void
    {
        parent::setUp();
        $this->task = Task::factory()->create();        
    }


    private function getRoute(string $name, ?int $id): string
    {
        return route($name, $id);
    }


    #[Test]
    public function get_task_successfully(): void
    {
        $route = $this->getRoute('tasks.show', $this->task->id);

        $response = $this->getJson($route);
        
        $response->assertStatus(200)->assertJsonStructure([
            'data' => ['id', 'title', 'description', 'status']
        ]);
    }

    #[Test]
    public function trying_to_get_non_existed_task_leads_to_error(): void
    {
        $route = $this->getRoute('tasks.show', 999999);

        $response = $this->getJson($route);
        
        $response->assertStatus(404);
    }
}