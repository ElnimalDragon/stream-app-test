<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WebhookDatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_webhook_schema_supports_events_logs_and_messages(): void
    {
        $this->assertTrue(Schema::hasTable('webhook_events'));
        $this->assertTrue(Schema::hasTable('webhooks'));
        $this->assertTrue(Schema::hasTable('webhook_logs'));
        $this->assertTrue(Schema::hasTable('webhook_messages'));

        $this->assertTrue(Schema::hasColumns('webhook_events', ['id', 'name', 'description', 'created_at', 'updated_at']));
        $this->assertTrue(Schema::hasColumns('webhooks', ['id', 'user_id', 'webhook_event_id', 'name', 'destination_url', 'created_at', 'updated_at']));
        $this->assertTrue(Schema::hasColumns('webhook_logs', ['id', 'webhook_id', 'executed_at', 'status', 'error_message', 'created_at', 'updated_at']));
        $this->assertTrue(Schema::hasColumns('webhook_messages', [
            'id',
            'webhook_id',
            'event_name',
            'event_description',
            'event_created_at',
            'content',
            'username',
            'avatar_url',
            'embeds',
            'attachments',
            'payload',
            'created_at',
            'updated_at',
        ]));
    }
}
