<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaApiTest extends TestCase
{
    use RefreshDatabase;

    private string $creatorToken;

    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => 'flipplay-test-secret-with-enough-length']);
        $this->seed();
        $this->creatorToken = auth('api')->login(User::firstOrFail());
    }

    public function test_can_get_all_media(): void
    {
        $response = $this->getJson('/api/media');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'type',
                        'vibe',
                        'rating',
                        'synopsis',
                        'release_year',
                        'created_at',
                        'updated_at',
                        'users'
                    ]
                ],
                'links',
                'meta'
            ]);
    }

    public function test_media_index_respects_requested_page_size(): void
    {
        for ($mediaNumber = 1; $mediaNumber <= 9; $mediaNumber++) {
            Media::create([
                'title' => "Paginated Media {$mediaNumber}",
                'type' => 'anime',
                'vibe' => 'High-Energy',
            ]);
        }

        $response = $this->getJson('/api/media?per_page=8&page=2');

        $response->assertOk()
            ->assertJsonCount(8, 'data')
            ->assertJsonPath('meta.per_page', 8)
            ->assertJsonPath('meta.current_page', 2);
    }

    public function test_can_search_media_by_title(): void
    {
        $response = $this->getJson('/api/media?title=Frieren');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertNotEmpty($data);
        foreach ($data as $item) {
            $this->assertStringContainsStringIgnoringCase('Frieren', $item['title']);
        }
    }

    public function test_can_create_media_happy_path(): void
    {
        $payload = [
            'title' => 'Chainsaw Man',
            'type' => 'anime',
            'vibe' => 'High-Energy',
            'rating' => 8.8,
            'synopsis' => 'Denji is robbed of a normal teenage life, left with nothing but his deceased father’s overwhelming debt to the yakuza.',
            'release_year' => 2022,
        ];

        $response = $this->withToken($this->creatorToken)->postJson('/api/media', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'Chainsaw Man')
            ->assertJsonPath('data.type', 'anime')
            ->assertJsonPath('data.vibe', 'High-Energy');

        $this->assertDatabaseHas('media', ['title' => 'Chainsaw Man']);
    }

    public function test_cannot_create_media_with_missing_title_failure_path(): void
    {
        $payload = [
            'type' => 'anime',
            'vibe' => 'High-Energy',
        ];

        $response = $this->withToken($this->creatorToken)->postJson('/api/media', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_cannot_create_media_with_duplicate_title_failure_path(): void
    {
        // "Attack on Titan: The Final Season" is already seeded in DatabaseSeeder
        $payload = [
            'title' => 'Attack on Titan: The Final Season',
            'type' => 'anime',
            'vibe' => 'High-Energy',
        ];

        $response = $this->withToken($this->creatorToken)->postJson('/api/media', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_can_show_media_with_users_eager_loaded(): void
    {
        $media = Media::where('title', 'Attack on Titan: The Final Season')->first();

        $response = $this->getJson("/api/media/{$media->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $media->id)
            ->assertJsonPath('data.title', $media->title)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'users' => [
                        '*' => ['id', 'name', 'email', 'pivot']
                    ]
                ]
            ]);
    }

    public function test_cannot_show_non_existent_media_failure_path(): void
    {
        $response = $this->getJson('/api/media/999999');

        $response->assertStatus(404);
    }

    public function test_can_update_media_happy_path(): void
    {
        $media = Media::first();

        $response = $this->withToken($this->creatorToken)->patchJson("/api/media/{$media->id}", [
            'title' => 'Updated Media Title',
            'rating' => 9.9,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.title', 'Updated Media Title')
            ->assertJsonPath('data.rating', 9.9);

        $this->assertDatabaseHas('media', ['id' => $media->id, 'title' => 'Updated Media Title']);
    }

    public function test_can_delete_media_happy_path(): void
    {
        $media = Media::create([
            'title' => 'Temporary Media',
            'type' => 'manga',
            'vibe' => 'Cozy-Escapism',
        ]);

        $response = $this->withToken($this->creatorToken)->deleteJson("/api/media/{$media->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Media berhasil dihapus dari sistem.']);

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }
}
