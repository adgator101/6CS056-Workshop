<?php

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('displays empty state when no contacts exist', function () {
    $this->get(route('contacts.index'))
        ->assertOk()
        ->assertSee('No contacts found.');
});

it('displays a list of contacts', function () {
    $contact = Contact::factory()->create([
        'name' => 'Ram Bahadur',
        'email' => 'ram@example.com',
    ]);

    $this->get(route('contacts.index'))
        ->assertOk()
        ->assertSee($contact->name)
        ->assertSee($contact->email);
});

it('renders the create contact form', function () {
    $this->get(route('contacts.create'))
        ->assertOk()
        ->assertSee('Create Contact');
});

it('creates a new contact with valid data', function () {
    $response = $this->post(route('contacts.store'), [
        'name' => 'Sita Sharma',
        'email' => 'sita@example.com',
    ]);

    $response->assertRedirect(route('contacts.index'));

    $this->assertDatabaseHas('contacts', [
        'name' => 'Sita Sharma',
        'email' => 'sita@example.com',
    ]);
});

it('validates name and email when creating a contact', function () {
    $this->post(route('contacts.store'), [
        'name' => '',
        'email' => 'not-an-email',
    ])->assertSessionHasErrors(['name', 'email']);

    $this->assertDatabaseCount('contacts', 0);
});

it('displays a single contact', function () {
    $contact = Contact::factory()->create([
        'name' => 'Hari Prasad',
        'email' => 'hari@example.com',
    ]);

    $this->get(route('contacts.show', $contact))
        ->assertOk()
        ->assertSee('Hari Prasad')
        ->assertSee('hari@example.com');
});

it('renders the edit contact form', function () {
    $contact = Contact::factory()->create();

    $this->get(route('contacts.edit', $contact))
        ->assertOk()
        ->assertSee($contact->name)
        ->assertSee($contact->email);
});

it('updates an existing contact', function () {
    $contact = Contact::factory()->create([
        'name' => 'Old Name',
        'email' => 'old@example.com',
    ]);

    $response = $this->put(route('contacts.update', $contact), [
        'name' => 'New Name',
        'email' => 'new@example.com',
    ]);

    $response->assertRedirect(route('contacts.show', $contact));

    $this->assertDatabaseHas('contacts', [
        'id' => $contact->id,
        'name' => 'New Name',
        'email' => 'new@example.com',
    ]);
});

it('validates name and email when updating a contact', function () {
    $contact = Contact::factory()->create([
        'name' => 'Original Name',
        'email' => 'original@example.com',
    ]);

    $this->put(route('contacts.update', $contact), [
        'name' => '',
        'email' => 'invalid-email',
    ])->assertSessionHasErrors(['name', 'email']);

    $this->assertDatabaseHas('contacts', [
        'id' => $contact->id,
        'name' => 'Original Name',
        'email' => 'original@example.com',
    ]);
});

it('deletes a contact', function () {
    $contact = Contact::factory()->create();

    $response = $this->delete(route('contacts.destroy', $contact));

    $response->assertRedirect(route('contacts.index'));
    $this->assertDatabaseMissing('contacts', [
        'id' => $contact->id,
    ]);
});
