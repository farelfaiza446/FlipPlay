<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserCollectionApiTest extends TestCase
{
    use RefreshDatabase;

    private string $userToken;

    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => 'flipplay-test-secret-with-enough-length']);
        $this->seed();
        $this->userToken = auth('api')->login(User::firstOrFail());
    }

    public function test_can_get_user_media_collection(): void
    {
        $user = User::first();

        $response = $this->withToken($this->userToken)->getJson("/api/users/{$user->id}/collection");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'type',
                        'vibe',
                        'pivot' => ['status', 'notes', 'added_at']
                    ]
                ]
            ]);
    }

    public function test_can_add_media_to_user_collection_happy_path(): void
    {
        $user = User::first();
        // Pick a media not yet in user's collection
        $unaddedMedia = Media::whereDoesntHave('users', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->first();

        $response = $this->withToken($this->userToken)->postJson("/api/users/{$user->id}/collection", [
            'media_id' => $unaddedMedia->id,
            'status' => 'plan_to_consume',
            'notes' => 'Looking forward to watching this!',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('message', 'Media berhasil ditambahkan ke koleksi pengguna.')
            ->assertJsonPath('data.id', $unaddedMedia->id);

        $this->assertTrue($user->media()->where('media_id', $unaddedMedia->id)->exists());
    }

    public function test_cannot_add_duplicate_media_to_user_collection_failure_path(): void
    {
        $user = User::first();
        // Pick a media already in user's collection
        $existingMedia = $user->media()->first();

        $response = $this->withToken($this->userToken)->postJson("/api/users/{$user->id}/collection", [
            'media_id' => $existingMedia->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', 'Media ini sudah ada dalam koleksi pengguna.');
    }

    public function test_cannot_add_non_existent_media_failure_path(): void
    {
        $user = User::first();

        $response = $this->withToken($this->userToken)->postJson("/api/users/{$user->id}/collection", [
            'media_id' => 999999,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['media_id']);
    }

    public function test_can_remove_media_from_user_collection_happy_path(): void
    {
        $user = User::first();
        $media = $user->media()->first();

        $response = $this->withToken($this->userToken)->deleteJson("/api/users/{$user->id}/collection/{$media->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Media berhasil dihapus dari koleksi pengguna.']);

        $this->assertFalse($user->media()->where('media_id', $media->id)->exists());
    }

    public function test_cannot_remove_media_not_in_collection_failure_path(): void
    {
        $user = User::first();
        $unaddedMedia = Media::whereDoesntHave('users', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })->first();

        $response = $this->withToken($this->userToken)->deleteJson("/api/users/{$user->id}/collection/{$unaddedMedia->id}");

        $response->assertStatus(404)
            ->assertJson(['message' => 'Media tidak ditemukan di dalam koleksi pengguna ini.']);
    }
}
