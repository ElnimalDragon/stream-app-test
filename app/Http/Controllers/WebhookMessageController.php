<?php

namespace App\Http\Controllers;

use App\Models\Webhook;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class WebhookMessageController extends Controller
{
    private const MAX_EMBEDS = 5;

    public function show(Webhook $webhook): View|RedirectResponse
    {
        if ($redirectResponse = $this->ensureOwnedByCurrentUser($webhook)) {
            return $redirectResponse;
        }

        return view('modules.webhooks.show', [
            'webhook' => $webhook,
            'defaultPayload' => $this->defaultPayload(),
            'maxEmbeds' => self::MAX_EMBEDS,
        ]);
    }

    public function send(Request $request, Webhook $webhook): RedirectResponse
    {
        if ($redirectResponse = $this->ensureOwnedByCurrentUser($webhook)) {
            return $redirectResponse;
        }

        $validated = $request->validate(
            [
                'content' => ['nullable', 'string', 'max:4000'],
                'username' => ['nullable', 'string', 'max:80'],
                'avatar_url' => ['nullable', 'url', 'max:2048'],
                'embeds' => ['array', 'max:'.self::MAX_EMBEDS],
                'embeds.*.title' => ['nullable', 'string', 'max:256'],
                'embeds.*.description' => ['nullable', 'string', 'max:4000'],
                'embeds.*.url' => ['nullable', 'url', 'max:2048'],
                'embeds.*.color' => ['nullable', 'string', 'max:20'],
                'embeds.*.author.name' => ['nullable', 'string', 'max:120'],
                'embeds.*.author.url' => ['nullable', 'url', 'max:2048'],
                'embeds.*.author.icon_url' => ['nullable', 'url', 'max:2048'],
                'embeds.*.footer.text' => ['nullable', 'string', 'max:120'],
            ],
            [
                'embeds.max' => 'No se pueden agregar más de '.self::MAX_EMBEDS.' embeds.',
            ],
        );

        $payload = $this->buildPayload($validated);

        if ($payload['content'] === '' && $payload['embeds'] === []) {
            return back()
                ->withInput()
                ->withErrors(['content' => 'Agrega contenido o al menos un embed.']);
        }

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->timeout(10)
                ->connectTimeout(5)
                ->post($webhook->destination_url, $payload);
        } catch (ConnectionException|Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'No se pudo conectar con el webhook.');
        }

        if ($response->successful()) {
            return redirect()
                ->route('webhook.message', ['webhook' => $webhook->id])
                ->with('status', 'Mensaje enviado correctamente.');
        }

        return back()
            ->withInput()
            ->with('error', 'No se pudo enviar el mensaje. El webhook respondió con HTTP '.$response->status().'.');
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultPayload(): array
    {
        return [
            'content' => '',
            'username' => '',
            'avatar_url' => '',
            'embeds' => [],
            'attachments' => [],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildPayload(array $validated): array
    {
        $embeds = [];

        foreach ($validated['embeds'] ?? [] as $embed) {
            $formattedEmbed = $this->buildEmbed($embed);

            if ($formattedEmbed !== []) {
                $embeds[] = $formattedEmbed;
            }
        }

        return [
            'content' => trim((string) ($validated['content'] ?? '')),
            'username' => trim((string) ($validated['username'] ?? '')),
            'avatar_url' => trim((string) ($validated['avatar_url'] ?? '')),
            'embeds' => $embeds,
            'attachments' => [],
        ];
    }

    /**
     * @param  array<string, mixed>  $embed
     * @return array<string, mixed>
     */
    private function buildEmbed(array $embed): array
    {
        $payload = [];

        foreach (['title', 'description', 'url'] as $key) {
            $value = trim((string) ($embed[$key] ?? ''));

            if ($value !== '') {
                $payload[$key] = $value;
            }
        }

        $color = $this->normalizeColor($embed['color'] ?? null);

        if ($color !== null) {
            $payload['color'] = $color;
        }

        $author = array_filter([
            'name' => trim((string) ($embed['author']['name'] ?? '')),
            'url' => trim((string) ($embed['author']['url'] ?? '')),
            'icon_url' => trim((string) ($embed['author']['icon_url'] ?? '')),
        ], static fn (mixed $value): bool => $value !== '');

        if ($author !== []) {
            $payload['author'] = $author;
        }

        $footerText = trim((string) ($embed['footer']['text'] ?? ''));

        if ($footerText !== '') {
            $payload['footer'] = ['text' => $footerText];
        }

        return $payload;
    }

    private function normalizeColor(mixed $value): ?int
    {
        $normalized = trim((string) $value);

        if ($normalized === '') {
            return null;
        }

        $normalized = ltrim($normalized, '#');

        if (ctype_digit($normalized)) {
            return (int) $normalized;
        }

        if (preg_match('/^[0-9a-fA-F]{6}$/', $normalized) === 1) {
            return hexdec($normalized);
        }

        return null;
    }

    private function ensureOwnedByCurrentUser(Webhook $webhook): ?RedirectResponse
    {
        if ((int) $webhook->user_id === (int) Auth::id()) {
            return null;
        }

        return redirect()
            ->route('webhook')
            ->with('error', 'No tienes acceso a ese webhook.');
    }
}
