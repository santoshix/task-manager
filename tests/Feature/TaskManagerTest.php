<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_loads(): void
    {
        $this->get('/tasks')->assertOk();
    }

    public function test_task_can_be_created(): void
    {
        $response = $this->post('/tasks', [
            'title' => 'Test Task',
            'description' => 'Test description',
            'status' => 'pending',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'status' => 'pending',
        ]);
    }

    public function test_title_is_required(): void
    {
        $this->post('/tasks', [
            'title' => '',
            'status' => 'pending',
        ])->assertSessionHasErrors('title');
    }

    public function test_invalid_status_is_rejected(): void
    {
        $this->post('/tasks', [
            'title' => 'Test Task',
            'status' => 'invalid',
        ])->assertSessionHasErrors('status');
    }

    public function test_task_can_be_updated(): void
    {
        $task = Task::create([
            'title' => 'Original Task',
            'status' => 'pending',
        ]);

        $this->put('/tasks/' . $task->id, [
            'title' => 'Updated Task',
            'status' => 'completed',
        ])->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task',
            'status' => 'completed',
        ]);
    }

    public function test_task_can_be_deleted(): void
    {
        $task = Task::create([
            'title' => 'Delete Task',
            'status' => 'pending',
        ]);

        $this->delete('/tasks/' . $task->id)
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_task_status_can_be_toggled(): void
    {
        $task = Task::create([
            'title' => 'Status Task',
            'status' => 'pending',
        ]);

        $this->patch('/tasks/' . $task->id . '/status')
            ->assertRedirect(route('tasks.index'));

        $this->assertEquals('completed', $task->fresh()->status);

        $this->patch('/tasks/' . $task->id . '/status')
            ->assertRedirect(route('tasks.index'));

        $this->assertEquals('pending', $task->fresh()->status);
    }

    public function test_tasks_can_be_searched(): void
    {
        Task::create([
            'title' => 'Laravel Project',
            'status' => 'pending',
        ]);

        Task::create([
            'title' => 'Buy Groceries',
            'status' => 'pending',
        ]);

        $this->get('/tasks?search=Laravel')
            ->assertOk()
            ->assertSee('Laravel Project')
            ->assertDontSee('Buy Groceries');
    }

    public function test_tasks_can_be_filtered_by_status(): void
    {
        Task::create([
            'title' => 'Finished Task',
            'status' => 'completed',
        ]);

        Task::create([
            'title' => 'Unfinished Task',
            'status' => 'pending',
        ]);

        $this->get('/tasks?status=completed')
            ->assertOk()
            ->assertSee('Finished Task')
            ->assertDontSee('Unfinished Task');
    }

    public function test_tasks_are_paginated(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            Task::create([
                'title' => 'Pagination Task ' . $i,
                'status' => 'pending',
                'position' => $i,
            ]);
        }

        $this->get('/tasks')
            ->assertOk()
            ->assertViewHas('tasks', function ($tasks) {
                return $tasks->count() === 10
                    && $tasks->total() === 11;
            });
    }

    public function test_tasks_can_be_reordered(): void
    {
        $first = Task::create([
            'title' => 'First Task',
            'status' => 'pending',
            'position' => 1,
        ]);

        $second = Task::create([
            'title' => 'Second Task',
            'status' => 'pending',
            'position' => 2,
        ]);

        $this->patchJson('/tasks/reorder', [
            'ids' => [$second->id, $first->id],
            'page' => 1,
        ])->assertOk();

        $this->assertEquals(1, $second->fresh()->position);
        $this->assertEquals(2, $first->fresh()->position);
    }
}