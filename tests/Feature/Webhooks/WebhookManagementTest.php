<?php

namespace Tests\Feature\Webhooks;

use App\Livewire\Webhooks\Index as WebhookIndex;
use App\Models\User;
use App\Models\Webhook;
use App\Models\WebhookEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WebhookManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_when_visiting_webhooks_module(): void
    {
        $response = $this->get(route('webhook'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_visit_the_webhooks_module(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('webhook'));

        $response->assertOk();
        $response->assertSee('Gestión de Webhooks');
    }

    public function test_user_can_create_a_webhook(): void
    {
        $user = User::factory()->create();
        $event = WebhookEvent::factory()->create(['name' => 'message.created']);

        $this->actingAs($user);

        Livewire::test(WebhookIndex::class)
            ->call('openCreateModal')
            ->set('name', 'Discord Notifications')
            ->set('destinationUrl', 'https://example.com/webhooks/discord')
            ->set('webhookEventId', (string) $event->id)
            ->call('saveWebhook')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('webhooks', [
            'user_id' => $user->id,
            'webhook_event_id' => $event->id,
            'name' => 'Discord Notifications',
            'destination_url' => 'https://example.com/webhooks/discord',
        ]);
    }

    public function test_user_can_update_an_existing_webhook(): void
    {
        $user = User::factory()->create();
        $oldEvent = WebhookEvent::factory()->create(['name' => 'message.created']);
        $newEvent = WebhookEvent::factory()->create(['name' => 'message.updated']);

        $webhook = Webhook::factory()->create([
            'user_id' => $user->id,
            'webhook_event_id' => $oldEvent->id,
            'name' => 'Old Name',
            'destination_url' => 'https://old.example.com/hook',
        ]);

        $this->actingAs($user);

        Livewire::test(WebhookIndex::class)
            ->call('openEditModal', $webhook->id)
            ->set('name', 'Updated Name')
            ->set('destinationUrl', 'https://new.example.com/hook')
            ->set('webhookEventId', (string) $newEvent->id)
            ->call('saveWebhook')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('webhooks', [
            'id' => $webhook->id,
            'user_id' => $user->id,
            'webhook_event_id' => $newEvent->id,
            'name' => 'Updated Name',
            'destination_url' => 'https://new.example.com/hook',
        ]);
    }

    public function test_user_can_delete_a_webhook(): void
    {
        $user = User::factory()->create();
        $event = WebhookEvent::factory()->create();

        $webhook = Webhook::factory()->create([
            'user_id' => $user->id,
            'webhook_event_id' => $event->id,
        ]);

        $this->actingAs($user);

        Livewire::test(WebhookIndex::class)
            ->call('confirmDelete', $webhook->id)
            ->call('deleteWebhook')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('webhooks', [
            'id' => $webhook->id,
        ]);
    }

    public function test_table_supports_filtering_and_sorting_for_owned_webhooks(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $createdEvent = WebhookEvent::factory()->create(['name' => 'message.created']);
        $updatedEvent = WebhookEvent::factory()->create(['name' => 'message.updated']);

        Webhook::factory()->create([
            'user_id' => $user->id,
            'webhook_event_id' => $createdEvent->id,
            'name' => 'Alpha Hook',
            'destination_url' => 'https://example.com/a',
            'created_at' => now()->subDay(),
        ]);

        Webhook::factory()->create([
            'user_id' => $user->id,
            'webhook_event_id' => $updatedEvent->id,
            'name' => 'Beta Hook',
            'destination_url' => 'https://example.com/b',
            'created_at' => now(),
        ]);

        Webhook::factory()->create([
            'user_id' => $otherUser->id,
            'webhook_event_id' => $updatedEvent->id,
            'name' => 'Foreign Hook',
            'destination_url' => 'https://example.com/foreign',
        ]);

        $this->actingAs($user);

        Livewire::test(WebhookIndex::class)
            ->assertSee('Alpha Hook')
            ->assertSee('Beta Hook')
            ->assertDontSee('Foreign Hook')
            ->set('searchName', 'Alpha')
            ->assertSee('Alpha Hook')
            ->assertDontSee('Beta Hook')
            ->set('searchName', '')
            ->set('filterEvent', (string) $updatedEvent->id)
            ->assertSee('Beta Hook')
            ->assertDontSee('Alpha Hook')
            ->set('filterEvent', '')
            ->set('filterCreatedAt', now()->toDateString())
            ->assertSee('Beta Hook')
            ->assertDontSee('Alpha Hook')
            ->set('filterCreatedAt', '')
            ->call('sortBy', 'name')
            ->assertSeeInOrder(['Alpha Hook', 'Beta Hook']);
    }
}
