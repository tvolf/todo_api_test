<?php

namespace Tests\Feature\TaskController;

use App\Enums\TaskStatusEnum;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CreateTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function create_task_successfully(): void
    {
        $data = [
            'title' => 'Task title', 
            'description' => 'Task description',
            'status' => TaskStatusEnum::TODO->value
        ];

        $route = route('tasks.store');

        $oldTaskCount = Task::count();

        $response = $this->postJson($route, $data);

        $response->assertStatus(201)->assertJsonStructure(['data' => ['id', 'title', 'description', 'status']])
            ->assertJson(fn (AssertableJson $json) =>
                $json->has('data', fn (AssertableJson $json) =>
                    $json->where('title', $data['title'])
                        ->where('description', $data['description'])
                        ->where('status', $data['status'])                        
                        ->etc()
                )
        );

        $this->assertEquals($oldTaskCount + 1, Task::count());
    }

    #[Test]
    public function trying_to_create_task_with_an_empty_title_leads_to_validation_error(): void
    {
        $data = [
            'title' => '', 
            'description' => 'Task description',
            'status' => TaskStatusEnum::TODO->value
        ];

        $route = route('tasks.store');

        $this->postJson($route, $data)->assertJsonValidationErrors(['title'])->assertStatus(422);
    }

    #[Test]
    public function trying_to_create_task_with_an_invalid_status_value_leads_to_validation_error(): void
    {
        $data = [
            'title' => 'Some title', 
            'description' => 'Task description',
            'status' => 999999
        ];

        $route = route('tasks.store');

        $this->postJson($route, $data)->assertJsonValidationErrors(['status'])->assertStatus(422);
    }

    #[Test]
    public function trying_to_create_task_with_an_empty_status_value_leads_to_validation_error(): void
    {
        $data = [
            'title' => 'Some title', 
            'description' => 'Task description',
            'status' => null
        ];

        $route = route('tasks.store');

        $this->postJson($route, $data)->assertJsonValidationErrors(['status'])->assertStatus(422);
    }    
}    