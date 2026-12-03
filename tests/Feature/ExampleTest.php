<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function testWelcomePageIsPublic()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function testDashboardUsesCurrentUserProgression()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('level', 1);
        $response->assertViewHas('step', 1);
    }

    public function testPassingGameStoresProgressionAndUnlocksNewContent()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/r', [
            'level' => 1,
            'step' => 2,
            'mark' => 1,
            'total' => 1,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('user_advancements', [
            'user_id' => $user->id,
            'level' => 1,
            'step' => 2,
        ]);
        $this->assertDatabaseHas('user_new_contents', [
            'user_id' => $user->id,
            'escoltar' => true,
        ]);
    }

    public function testFailingGameDoesNotStoreProgression()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/r', [
            'level' => 1,
            'step' => 2,
            'mark' => 0,
            'total' => 3,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('user_advancements', [
            'user_id' => $user->id,
            'level' => 1,
            'step' => 2,
        ]);
    }
}
