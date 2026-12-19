<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createStudentRecord(int $index, array $overrides = []): Student
{
    return Student::create(array_merge([
        'name' => sprintf('Student %02d', $index),
        'email' => "student{$index}@example.com",
        'phone' => sprintf('980000%04d', $index),
    ], $overrides));
}

it('redirects guests away from workshop 5 search and data routes', function () {
    $this->get(route('courses.search'))->assertRedirect(route('login'));
    $this->get(route('students.index'))->assertRedirect(route('login'));
    $this->get(route('students.data'))->assertRedirect(route('login'));
});

it('renders the courses page with search controls and csrf meta tag', function () {
    $user = User::factory()->create(['role' => 'user']);
    $course = $user->courses()->create([
        'title' => 'Laravel Fundamentals',
        'code' => '6CS056',
        'description' => 'Web engineering basics',
    ]);

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('id="course-search"', false)
        ->assertSee('id="course-results"', false)
        ->assertSee('name="csrf-token"', false)
        ->assertSee($course->title);
});

it('filters courses for normal users while enforcing ownership isolation', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);

    $matchingCourse = $owner->courses()->create([
        'title' => 'Laravel APIs',
        'code' => 'LAR101',
    ]);
    $owner->courses()->create([
        'title' => 'Database Systems',
        'code' => 'DBS102',
    ]);
    $otherUser->courses()->create([
        'title' => 'Laravel Security',
        'code' => 'LAR999',
    ]);

    $this->actingAs($owner)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.id', $matchingCourse->id)
        ->assertJsonPath('0.user.id', $owner->id);

    $this->actingAs($owner)
        ->getJson(route('courses.search', ['search' => 'NonExistent']))
        ->assertOk()
        ->assertExactJson([]);

    $this->actingAs($owner)
        ->getJson(route('courses.search', ['search' => '']))
        ->assertOk()
        ->assertJsonCount(2);
});

it('allows admins to search across all users courses', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $firstUser = User::factory()->create(['role' => 'user']);
    $secondUser = User::factory()->create(['role' => 'user']);

    $firstUser->courses()->create([
        'title' => 'Laravel Essentials',
        'code' => 'LAR201',
    ]);
    $secondUser->courses()->create([
        'title' => 'Advanced Laravel',
        'code' => 'LAR301',
    ]);
    $secondUser->courses()->create([
        'title' => 'Operating Systems',
        'code' => 'OS101',
    ]);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(2);
});

it('renders the students page without embedding student records', function () {
    $user = User::factory()->create(['role' => 'user']);
    createStudentRecord(1, ['name' => 'Hidden Initial Student']);

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('id="student-search"', false)
        ->assertSee('id="student-table-body"', false)
        ->assertSee('id="student-pagination"', false)
        ->assertSee('id="student-previous"', false)
        ->assertSee('id="student-next"', false)
        ->assertDontSee('Hidden Initial Student');
});

it('paginates students using ten records per page', function () {
    $user = User::factory()->create(['role' => 'user']);

    for ($i = 1; $i <= 25; $i++) {
        createStudentRecord($i);
    }

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 3)
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('students.0.name', 'Student 01')
        ->assertJsonPath('students.9.name', 'Student 10');

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 3)
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('students.0.name', 'Student 11');

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 3]))
        ->assertOk()
        ->assertJsonPath('current_page', 3)
        ->assertJsonPath('last_page', 3)
        ->assertJsonCount(5, 'students')
        ->assertJsonPath('students.0.name', 'Student 21');
});

it('filters paginated student results and handles empty and out-of-range pages', function () {
    $user = User::factory()->create(['role' => 'user']);

    for ($i = 1; $i <= 12; $i++) {
        createStudentRecord($i, ['name' => "John Doe {$i}"]);
    }

    createStudentRecord(13, ['name' => 'Jane Smith']);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'John', 'page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(2, 'students');

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'Nobody', 'page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(0, 'students');

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 99]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(3, 'students');
});

it('supports student crud routes through StudentController', function () {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get(route('students.create'))
        ->assertOk();

    $this->actingAs($user)
        ->post(route('students.store'), [
            'name' => 'Aarav Shrestha',
            'email' => 'aarav@example.com',
            'phone' => '9812345678',
            'address' => 'Biratnagar',
        ])
        ->assertRedirect(route('students.index'));

    $student = Student::where('email', 'aarav@example.com')->firstOrFail();

    $this->actingAs($user)
        ->get(route('students.show', $student))
        ->assertOk()
        ->assertSee('Aarav Shrestha');

    $this->actingAs($user)
        ->get(route('students.edit', $student))
        ->assertOk()
        ->assertSee('aarav@example.com');

    $this->actingAs($user)
        ->put(route('students.update', $student), [
            'name' => 'Aarav K. Shrestha',
            'email' => 'aarav@example.com',
            'phone' => '9812345678',
        ])
        ->assertRedirect(route('students.show', $student));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Aarav K. Shrestha',
    ]);

    $this->actingAs($user)
        ->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', [
        'id' => $student->id,
    ]);
});
