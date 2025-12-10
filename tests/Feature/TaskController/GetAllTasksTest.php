<?php

namespace Tests\Feature\TaskController;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class GetAllTasksTest extends TestCase 
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Task::factory(5)->create();        
    }


    #[Test]
    public function get_all_tasks_successfully(): void
    {
        $route = route('tasks.index');

        $response = $this->getJson($route);
        
        $response->assertStatus(200)->assertJsonCount(5, 'data')->assertJsonStructure([
            'data' => ['*' => ['id', 'title', 'description', 'status']]
        ]);
    }
}