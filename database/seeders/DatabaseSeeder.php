<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WebhookEvent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Elnimal Dragón',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $timestamp = now();

        WebhookEvent::query()->upsert([
            [
                'name' => 'message.created',
                'description' => 'Se ejecuta cuando se crea un nuevo mensaje.',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'message.updated',
                'description' => 'Se ejecuta cuando un mensaje existente cambia.',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'message.deleted',
                'description' => 'Se ejecuta cuando un mensaje es eliminado.',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ], ['name'], ['description', 'updated_at']);
    }
}
