<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper: create and authenticate an admin user.
     */
    private function authenticatedUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }

    // =========================================================================
    // Store (create) validation tests
    // =========================================================================

    public function test_store_name_is_required(): void
    {
        $this->authenticatedUser();

        $response = $this->post(route('contacts.store'), [
            'name' => '',
            'contact' => '123456789',
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_store_name_must_be_at_least_5_characters(): void
    {
        $this->authenticatedUser();

        $response = $this->post(route('contacts.store'), [
            'name' => 'Ab',
            'contact' => '123456789',
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_store_contact_is_required(): void
    {
        $this->authenticatedUser();

        $response = $this->post(route('contacts.store'), [
            'name' => 'John Smith',
            'contact' => '',
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('contact');
    }

    public function test_store_contact_must_be_exactly_9_digits(): void
    {
        $this->authenticatedUser();

        $response = $this->post(route('contacts.store'), [
            'name' => 'John Smith',
            'contact' => '12345',
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('contact');
    }

    public function test_store_contact_must_be_unique(): void
    {
        $this->authenticatedUser();

        Contact::factory()->create(['contact' => '123456789']);

        $response = $this->post(route('contacts.store'), [
            'name' => 'John Smith',
            'contact' => '123456789',
            'email' => 'new@example.com',
        ]);

        $response->assertSessionHasErrors('contact');
    }

    public function test_store_email_is_required(): void
    {
        $this->authenticatedUser();

        $response = $this->post(route('contacts.store'), [
            'name' => 'John Smith',
            'contact' => '123456789',
            'email' => '',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_store_email_must_be_valid(): void
    {
        $this->authenticatedUser();

        $response = $this->post(route('contacts.store'), [
            'name' => 'John Smith',
            'contact' => '123456789',
            'email' => 'not-an-email',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_store_email_must_be_unique(): void
    {
        $this->authenticatedUser();

        Contact::factory()->create(['email' => 'test@example.com']);

        $response = $this->post(route('contacts.store'), [
            'name' => 'John Smith',
            'contact' => '987654321',
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_store_valid_data_creates_contact_and_redirects(): void
    {
        $this->authenticatedUser();

        $response = $this->post(route('contacts.store'), [
            'name' => 'John Smith',
            'contact' => '123456789',
            'email' => 'john@example.com',
        ]);

        $response->assertRedirect(route('contacts.index'));
        $this->assertDatabaseHas('contacts', [
            'name' => 'John Smith',
            'contact' => '123456789',
            'email' => 'john@example.com',
        ]);
    }

    // =========================================================================
    // Update (edit) validation tests
    // =========================================================================

    public function test_update_name_is_required(): void
    {
        $this->authenticatedUser();
        $contact = Contact::factory()->create();

        $response = $this->put(route('contacts.update', $contact), [
            'name' => '',
            'contact' => '123456789',
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_update_name_must_be_at_least_5_characters(): void
    {
        $this->authenticatedUser();
        $contact = Contact::factory()->create();

        $response = $this->put(route('contacts.update', $contact), [
            'name' => 'Ab',
            'contact' => '123456789',
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_update_contact_must_be_exactly_9_digits(): void
    {
        $this->authenticatedUser();
        $contact = Contact::factory()->create();

        $response = $this->put(route('contacts.update', $contact), [
            'name' => 'John Smith',
            'contact' => '12345',
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('contact');
    }

    public function test_update_contact_unique_allows_same_record(): void
    {
        $this->authenticatedUser();
        $contact = Contact::factory()->create(['contact' => '123456789']);

        $response = $this->put(route('contacts.update', $contact), [
            'name' => 'Updated Name',
            'contact' => '123456789',
            'email' => $contact->email,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('contacts.index'));
    }

    public function test_update_contact_unique_rejects_duplicate_from_another_record(): void
    {
        $this->authenticatedUser();
        Contact::factory()->create(['contact' => '123456789']);
        $contact = Contact::factory()->create(['contact' => '987654321']);

        $response = $this->put(route('contacts.update', $contact), [
            'name' => 'John Smith',
            'contact' => '123456789',
            'email' => $contact->email,
        ]);

        $response->assertSessionHasErrors('contact');
    }

    public function test_update_email_must_be_valid(): void
    {
        $this->authenticatedUser();
        $contact = Contact::factory()->create();

        $response = $this->put(route('contacts.update', $contact), [
            'name' => 'John Smith',
            'contact' => '123456789',
            'email' => 'not-an-email',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_update_email_unique_allows_same_record(): void
    {
        $this->authenticatedUser();
        $contact = Contact::factory()->create(['email' => 'test@example.com']);

        $response = $this->put(route('contacts.update', $contact), [
            'name' => 'Updated Name',
            'contact' => $contact->contact,
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('contacts.index'));
    }

    public function test_update_email_unique_rejects_duplicate_from_another_record(): void
    {
        $this->authenticatedUser();
        Contact::factory()->create(['email' => 'test@example.com']);
        $contact = Contact::factory()->create(['email' => 'other@example.com']);

        $response = $this->put(route('contacts.update', $contact), [
            'name' => 'John Smith',
            'contact' => $contact->contact,
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_update_valid_data_updates_contact_and_redirects(): void
    {
        $this->authenticatedUser();
        $contact = Contact::factory()->create();

        $response = $this->put(route('contacts.update', $contact), [
            'name' => 'Updated Name',
            'contact' => '111222333',
            'email' => 'updated@example.com',
        ]);

        $response->assertRedirect(route('contacts.index'));
        $this->assertDatabaseHas('contacts', [
            'id' => $contact->id,
            'name' => 'Updated Name',
            'contact' => '111222333',
            'email' => 'updated@example.com',
        ]);
    }

    // =========================================================================
    // Authentication tests
    // =========================================================================

    public function test_unauthenticated_user_cannot_access_create(): void
    {
        $response = $this->get(route('contacts.create'));

        $response->assertRedirect(route('login'));
    }

    public function test_unauthenticated_user_can_view_index(): void
    {
        $response = $this->get(route('contacts.index'));

        $response->assertStatus(200);
    }
}
