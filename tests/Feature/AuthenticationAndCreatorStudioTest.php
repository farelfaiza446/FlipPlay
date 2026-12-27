<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthenticationAndCreatorStudioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => 'flipplay-test-secret-with-enough-length']);
    }

    public function test_registration_issues_a_jwt_and_does_not_allow_role_escalation(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'New Member',
            'email' => 'member@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'creator',
        ]);

        $response->assertCreated()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.role', 'user')
            ->assertJsonStructure(['access_token', 'expires_in', 'user' => ['id', 'name', 'email', 'role']]);
        $this->assertDatabaseHas('users', ['email' => 'member@example.com', 'role' => 'user']);
    }

    public function test_login_me_and_logout_use_bearer_token(): void
    {
        $user = $this->makeUser('user');

        $login = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertOk();
        $token = $login->json('access_token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.role', 'user');

        $this->withToken($token)->postJson('/api/auth/logout')->assertOk();
        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'incorrect',
        ])->assertUnauthorized();
    }

    public function test_creator_studio_requires_authentication_and_creator_role(): void
    {
        $payload = [
            'title' => 'Creator Work',
            'type' => 'anime',
            'vibe' => 'Cozy-Escapism',
        ];

        $this->postJson('/api/creator/studio/media', $payload)->assertUnauthorized();

        $userToken = auth('api')->login($this->makeUser('user'));
        $this->withToken($userToken)
            ->postJson('/api/creator/studio/media', $payload)
            ->assertForbidden();

        $creatorToken = auth('api')->login($this->makeUser('creator'));
        $created = $this->withToken($creatorToken)
            ->postJson('/api/creator/studio/media', $payload)
            ->assertCreated()
            ->assertJsonPath('data.title', 'Creator Work');
        $mediaId = $created->json('data.id');

        $this->withToken($creatorToken)
            ->patchJson('/api/creator/studio/media/'.$mediaId, ['vibe' => 'Binge-Mode'])
            ->assertOk()
            ->assertJsonPath('data.vibe', 'Binge-Mode');

        $this->withToken($creatorToken)
            ->deleteJson('/api/creator/studio/media/'.$mediaId)
            ->assertOk();
        $this->assertDatabaseMissing('media', ['id' => $mediaId]);
    }

    public function test_creator_can_update_media_with_form_method_override_without_replacing_cover(): void
    {
        $creatorToken = auth('api')->login($this->makeUser('creator'));
        $media = Media::create([
            'title' => 'Media Before Edit',
            'type' => 'anime',
            'vibe' => 'Cozy-Escapism',
        ]);

        $response = $this->post('/api/creator/studio/media/'.$media->id, [
            '_method' => 'PATCH',
            'title' => 'Media After Edit',
            'type' => 'manga',
            'vibe' => 'Binge-Mode',
        ], [
            'Authorization' => 'Bearer '.$creatorToken,
            'Accept' => 'application/json',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.title', 'Media After Edit')
            ->assertJsonPath('data.type', 'manga')
            ->assertJsonPath('data.cover_url', null);
        $this->assertDatabaseHas('media', [
            'id' => $media->id,
            'title' => 'Media After Edit',
            'type' => 'manga',
        ]);
    }

    public function test_creator_can_upload_a_public_cover_and_invalid_files_are_rejected(): void
    {
        Storage::fake('public');
        $creatorToken = auth('api')->login($this->makeUser('creator'));
        $headers = ['Authorization' => 'Bearer '.$creatorToken, 'Accept' => 'application/json'];
        $payload = [
            'title' => 'Covered Media',
            'type' => 'manga',
            'vibe' => 'Cozy-Escapism',
            'cover' => UploadedFile::fake()->image('cover.png', 20, 20),
        ];

        $response = $this->post('/api/creator/studio/media', $payload, $headers);
        $response->assertCreated();

        $media = Media::where('title', 'Covered Media')->firstOrFail();
        Storage::disk('public')->assertExists($media->cover_path);
        $this->assertStringContainsString('/storage/media-covers/', $response->json('data.cover_url'));
        $this->getJson('/api/media/'.$media->id)
            ->assertOk()
            ->assertJsonPath('data.cover_url', $response->json('data.cover_url'));

        $invalid = $this->post('/api/creator/studio/media', [
            'title' => 'Invalid Cover',
            'type' => 'manga',
            'vibe' => 'Cozy-Escapism',
            'cover' => UploadedFile::fake()->create('cover.txt', 10, 'text/plain'),
        ], $headers);
        $invalid->assertUnprocessable()->assertJsonValidationErrors('cover');

        $oversized = $this->post('/api/creator/studio/media', [
            'title' => 'Oversized Cover',
            'type' => 'manga',
            'vibe' => 'Cozy-Escapism',
            'cover' => UploadedFile::fake()->create('cover.png', 2049, 'image/png'),
        ], $headers);
        $oversized->assertUnprocessable()->assertJsonValidationErrors('cover');
    }

    public function test_user_cannot_access_another_users_collection(): void
    {
        $owner = $this->makeUser('user');
        $otherUser = $this->makeUser('user');
        $token = auth('api')->login($owner);

        $this->withToken($token)
            ->getJson('/api/users/'.$otherUser->id.'/collection')
            ->assertForbidden();
    }

    public function test_cors_preflight_allows_cross_origin_api_requests(): void
    {
        $this->withHeaders([
            'Origin' => 'https://client.example',
            'Access-Control-Request-Method' => 'GET',
        ])->options('/api/me')
            ->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', '*');
    }

    private function makeUser(string $role): User
    {
        $user = User::create([
            'name' => 'Test '.ucfirst($role),
            'email' => uniqid($role.'-', true).'@example.com',
            'password' => Hash::make('password123'),
        ]);

        $user->forceFill(['role' => $role])->save();

        return $user;
    }
}
