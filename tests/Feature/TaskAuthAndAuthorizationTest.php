<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

uses(RefreshDatabase::class);

it('redirects guests from tasks to login', function () {
    $this->get(route('tasks.index'))
        ->assertRedirect(route('login'));
});

it('registers a new user with default user role even if role is submitted', function () {
    $response = $this->post(route('register'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('tasks.index'));

    $user = User::where('email', 'test@example.com')->firstOrFail();
    expect($user->role)->toBe('user');
    $this->assertAuthenticatedAs($user);
});

it('logs in a user with remember me enabled', function () {
    $user = User::factory()->create([
        'password' => 'password123',
    ]);

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password123',
        'remember' => '1',
    ]);

    $response->assertRedirect(route('tasks.index'));
    $response->assertCookie(Auth::getRecallerName());

    $user->refresh();
    expect($user->remember_token)->not->toBeNull();
    $this->assertAuthenticatedAs($user);
});

it('logs in a user without remember me', function () {
    $user = User::factory()->create([
        'password' => 'password123',
    ]);

    $response = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('tasks.index'));
    $response->assertCookieMissing(Auth::getRecallerName());
    $this->assertAuthenticatedAs($user);
});

it('logs out an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

it('allows a user to create and view only their own tasks', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $otherTask = Task::factory()->for($otherUser)->create(['title' => 'Other User Task']);

    $this->actingAs($owner)
        ->post(route('tasks.store'), [
            'title' => 'My Own Task',
            'description' => 'Task details',
            'is_completed' => '1',
        ])
        ->assertRedirect(route('tasks.index'));

    $this->assertDatabaseHas('tasks', [
        'title' => 'My Own Task',
        'user_id' => $owner->id,
        'is_completed' => true,
    ]);

    $this->actingAs($owner)
        ->get(route('tasks.index'))
        ->assertOk()
        ->assertSee('My Own Task')
        ->assertDontSee($otherTask->title);
});

it('redirects with an error message when a user tries to access another users task', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $task = Task::factory()->for($owner)->create(['title' => 'Private Task']);

    $this->actingAs($intruder)
        ->get(route('tasks.show', $task))
        ->assertRedirect(route('tasks.index'))
        ->assertSessionHas('error', 'You are not authorized to view this task.');

    $this->actingAs($intruder)
        ->get(route('tasks.edit', $task))
        ->assertRedirect(route('tasks.index'))
        ->assertSessionHas('error', 'You are not authorized to edit this task.');

    $this->actingAs($intruder)
        ->put(route('tasks.update', $task), ['title' => 'Hacked'])
        ->assertRedirect(route('tasks.index'))
        ->assertSessionHas('error', 'You are not authorized to update this task.');

    $this->actingAs($intruder)
        ->delete(route('tasks.destroy', $task))
        ->assertRedirect(route('tasks.index'))
        ->assertSessionHas('error', 'You are not authorized to delete this task.');

    expect($task->fresh()->title)->toBe('Private Task');
});

it('allows an admin to view and manage all tasks', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $taskA = Task::factory()->for($userA)->create(['title' => 'User A Task']);
    $taskB = Task::factory()->for($userB)->create(['title' => 'User B Task']);

    $this->actingAs($admin)
        ->get(route('tasks.index'))
        ->assertOk()
        ->assertSee($taskA->title)
        ->assertSee($taskB->title);

    $this->actingAs($admin)
        ->get(route('tasks.edit', $taskA))
        ->assertOk()
        ->assertSee($taskA->title);

    $this->actingAs($admin)
        ->put(route('tasks.update', $taskA), [
            'title' => 'Updated by Admin',
            'description' => 'Admin updated',
            'is_completed' => '1',
        ])
        ->assertRedirect(route('tasks.index'))
        ->assertSessionHas('success', 'Task updated successfully.');

    expect($taskA->fresh()->title)->toBe('Updated by Admin');

    $this->actingAs($admin)
        ->delete(route('tasks.destroy', $taskB))
        ->assertRedirect(route('tasks.index'))
        ->assertSessionHas('success', 'Task deleted successfully.');

    $this->assertDatabaseMissing('tasks', ['id' => $taskB->id]);
});
