<?php

namespace Tests\Feature;

use App\Models\History;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HistoryApiTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        $user = new User();
        $user->forceFill([
            'name' => 'Test User',
            'email' => uniqid('history', true).'@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'api_token' => 'test-token-'.uniqid(),
        ])->save();

        return $user;
    }

    public function testHistoryCanHaveTypeAndAcceptsForeignAndShortPhones()
    {
        $user = $this->createUser();
        $headers = ['Authorization' => 'Bearer '.$user->api_token];

        $response = $this->withHeaders($headers)->postJson('/api/histories', [
            'phone' => '+1 (650) 555-1234',
            'type' => 'incoming',
            'date' => '2026-12-26 10:00:00',
            'rings' => 2,
            'duration' => 30,
            'coordinates' => '50.45,30.52',
        ]);

        $response->assertOk()->assertJson([
            'success' => true,
            'data' => [
                'phone' => '16505551234',
                'type' => 'incoming',
            ],
        ]);

        $this->withHeaders($headers)->postJson('/api/histories', [
            'phone' => '101',
            'type' => 'internal',
            'date' => '2026-12-26 11:00:00',
            'rings' => 1,
            'duration' => 5,
        ])->assertOk()->assertJson([
            'success' => true,
            'data' => [
                'phone' => '101',
                'type' => 'internal',
            ],
        ]);
    }

    public function testDuplicateHistoryReturnsExistingRecord()
    {
        $user = $this->createUser();
        $headers = ['Authorization' => 'Bearer '.$user->api_token];
        $payload = [
            'phone' => '+380 (50) 123-45-67',
            'type' => 'outgoing',
            'date' => '2026-12-26 10:00:00',
            'rings' => 2,
            'duration' => 30,
            'coordinates' => '50.45,30.52',
        ];

        $first = $this->withHeaders($headers)->postJson('/api/histories', $payload)->assertOk();
        $second = $this->withHeaders($headers)->postJson('/api/histories', $payload)->assertOk();

        $this->assertSame($first->json('data.id'), $second->json('data.id'));
        $this->assertSame(1, History::where('user_id', $user->id)->count());
    }

    public function testLateRecordingIsAttachedToExistingHistory()
    {
        Storage::fake('local');

        $user = $this->createUser();
        $headers = ['Authorization' => 'Bearer '.$user->api_token];
        $payload = [
            'phone' => '0501234567',
            'type' => 'missed',
            'date' => '2026-12-26 10:00:00',
            'rings' => 4,
            'duration' => 0,
            'coordinates' => '50.45,30.52',
        ];

        $first = $this->withHeaders($headers)->postJson('/api/histories', $payload)->assertOk();
        $historyId = $first->json('data.id');

        $second = $this->withHeaders($headers)->post('/api/histories', array_merge($payload, [
            'file' => UploadedFile::fake()->create('call.mp3', 100, 'audio/mpeg'),
        ]))->assertOk();

        $this->assertSame($historyId, $second->json('data.id'));
        $this->assertSame('call.mp3', $second->json('data.file_name'));
        $this->assertSame(1, History::where('user_id', $user->id)->count());

        $history = History::findOrFail($historyId);
        $this->assertNotNull($history->file_path);
        Storage::disk('local')->assertExists($history->file_path);

        $this->withHeaders($headers)->post('/api/histories', array_merge($payload, [
            'file' => UploadedFile::fake()->create('call-2.mp3', 100, 'audio/mpeg'),
        ]))->assertOk()->assertJson([
            'success' => true,
            'data' => [
                'id' => $historyId,
                'file_name' => 'call.mp3',
            ],
        ]);
    }
}
