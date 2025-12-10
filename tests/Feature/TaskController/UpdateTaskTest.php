<?php

namespace Tests\Feature\TaskController;

use App\Enums\TaskStatusEnum;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UpdateTaskTest extends TestCase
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
        return route('tasks.update', $task);
    }

    #[Test]
    public function update_task_successfully(): void
    {
        $data = [
            'title' => 'New task title', 
            'description' => 'New task description',
            'status' => TaskStatusEnum::DONE->value
        ];

        $route = $this->getRoute($this->task);

        $response = $this->putJson($route, $data);

        $response->assertStatus(200)->assertJson(['status' => 'ok']);

        $this->task->refresh();

        $this->assertEquals('New task title', $this->task->title);
        $this->assertEquals('New task description', $this->task->description);
        $this->assertEquals(TaskStatusEnum::DONE->value, $this->task->status);                
    }

    #[Test]
    public function trying_to_update_task_with_an_empty_title_leads_to_validation_error(): void
    {
        $data = [
            'title' => '', 
            'description' => 'New task description',
            'status' => TaskStatusEnum::DONE->value
        ];

        $route = $this->getRoute($this->task);        

        $this->putJson($route, $data)->assertJsonValidationErrors(['title'])->assertStatus(422);
    }

    #[Test]
    public function trying_to_update_task_with_an_invalid_status_value_leads_to_validation_error(): void
    {
        $data = [
            'title' => 'New title', 
            'description' => 'New task description',
            'status' => 999999
        ];

        $route = $this->getRoute($this->task);                

        $this->putJson($route, $data)->assertJsonValidationErrors(['status'])->assertStatus(422);
    }

    #[Test]
    public function trying_to_update_task_with_an_empty_status_value_leads_to_validation_error(): void
    {
        $data = [
            'title' => 'New title', 
            'description' => 'New task description',
            'status' => null
        ];

        $route = $this->getRoute($this->task);                        

        $this->putJson($route, $data)->assertJsonValidationErrors(['status'])->assertStatus(422);
    }    

    #[Test]
    public function trying_to_update_non_existed_task_leads_to_error(): void
    {
        $data = [
            'title' => 'New title', 
            'description' => 'New task description',
            'status' => TaskStatusEnum::DONE->value
        ];

        $route = $this->getRoute(999999);                                        

        $response = $this->putJson($route);
      
        $response->assertStatus(404);
    }
}    