<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PendingLandlordAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_landlord_cannot_open_resource_pages_directly(): void
    {
        $landlord = User::factory()->create([
            'role' => 'landlord',
            'status' => 'pending',
        ]);

        $this->actingAs($landlord)
            ->get('/landlord/properties/create')
            ->assertRedirect('/landlord');
    }
}
