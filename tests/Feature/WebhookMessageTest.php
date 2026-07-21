<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Webhook;
use App\Models\WebhookEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebhookMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_open_the_webhook_message_page(): void
    {
        $user = User::factory()->create();
        $webhook = $this->createOwnedWebhook($user);

        $response = $this->actingAs($user)->get(route('webhook.message', ['webhook' => $webhook->id]));

        $response->assertOk();
        $response->assertSee('Enviar mensaje al webhook');
        $response->assertSee('ID '.$webhook->id);
        $response->assertDontSee($webhook->destination_url);
    }

    public function test_invalid_webhook_id_redirects_to_the_webhooks_list_with_an_error_message(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('webhook.message', ['webhook' => 999999]));

        $response->assertRedirect(route('webhook'));
        $response->assertSessionHas('error', 'Webhook no encontrado.');
    }

    public function test_user_can_send_a_message_to_a_webhook(): void
    {
        $user = User::factory()->create();
        $webhook = $this->createOwnedWebhook($user);

        Http::preventStrayRequests();
        Http::fake([
            $webhook->destination_url => Http::response(['ok' => true], 200),
        ]);

        $response = $this->actingAs($user)->post(route('webhook.message.send', ['webhook' => $webhook->id]), [
            'content' => 'Hello from Laravel',
            'username' => 'Webhook Bot',
            'avatar_url' => 'https://example.com/avatar.png',
            'embeds' => [
                [
                    'title' => 'Release notes',
                    'description' => 'Everything shipped successfully.',
                    'url' => 'https://example.com/releases',
                    'color' => '#5865f2',
                    'author' => [
                        'name' => 'Platform Team',
                        'url' => 'https://example.com/team',
                        'icon_url' => 'https://example.com/icon.png',
                    ],
                    'footer' => [
                        'text' => 'Deployed now',
                    ],
                ],
            ],
        ]);

        $response->assertRedirect(route('webhook.message', ['webhook' => $webhook->id]));
        $response->assertSessionHas('status', 'Mensaje enviado correctamente.');

        Http::assertSent(function (Request $request) use ($webhook): bool {
            $payload = $request->data();

            return $request->url() === $webhook->destination_url
                && $payload['content'] === 'Hello from Laravel'
                && $payload['username'] === 'Webhook Bot'
                && $payload['avatar_url'] === 'https://example.com/avatar.png'
                && $payload['embeds'][0]['title'] === 'Release notes'
                && $payload['embeds'][0]['author']['name'] === 'Platform Team'
                && $payload['attachments'] === [];
        });
    }

    public function test_user_is_notified_when_the_webhook_request_fails(): void
    {
        $user = User::factory()->create();
        $webhook = $this->createOwnedWebhook($user);

        Http::preventStrayRequests();
        Http::fake([
            $webhook->destination_url => Http::response(['message' => 'Server error'], 500),
        ]);

        $response = $this->from(route('webhook.message', ['webhook' => $webhook->id]))
            ->actingAs($user)
            ->post(route('webhook.message.send', ['webhook' => $webhook->id]), [
                'content' => 'Failing payload',
            ]);

        $response->assertRedirect(route('webhook.message', ['webhook' => $webhook->id]));
        $response->assertSessionHas('error', 'No se pudo enviar el mensaje. El webhook respondió con HTTP 500.');
    }

    public function test_user_cannot_send_more_than_five_embeds(): void
    {
        $user = User::factory()->create();
        $webhook = $this->createOwnedWebhook($user);

        Http::preventStrayRequests();

        $response = $this->from(route('webhook.message', ['webhook' => $webhook->id]))
            ->actingAs($user)
            ->post(route('webhook.message.send', ['webhook' => $webhook->id]), [
                'content' => 'Payload with too many embeds',
                'embeds' => array_fill(0, 6, [
                    'title' => 'Too many embeds',
                ]),
            ]);

        $response->assertRedirect(route('webhook.message', ['webhook' => $webhook->id]));
        $response->assertSessionHasErrors([
            'embeds' => 'No se pueden agregar más de 5 embeds.',
        ]);
        Http::assertNothingSent();
    }

    private function createOwnedWebhook(User $user): Webhook
    {
        $event = WebhookEvent::factory()->create();

        return Webhook::factory()->create([
            'user_id' => $user->id,
            'webhook_event_id' => $event->id,
            'name' => 'Discord Notifications',
            'destination_url' => 'https://example.com/webhooks/'.fake()->unique()->bothify('####'),
        ]);
    }
}
