<?php

namespace Tests\Feature;

use App\Filament\Tenant\Resources\Notices\NoticeResource;
use App\Models\Notice;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantNoticeScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_landlord_broadcasts_only_reach_their_own_tenants(): void
    {
        $landlordA = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $landlordB = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $tenantB = User::factory()->create(['role' => 'tenant', 'status' => 'active']);
        $propertyB = Property::query()->create([
            'landlord_id' => $landlordB->id,
            'name' => 'Landlord B Property',
            'type' => 'apartment',
            'address' => 'Kampala',
            'status' => 'active',
        ]);
        Unit::query()->create([
            'property_id' => $propertyB->id,
            'tenant_id' => $tenantB->id,
            'name' => 'B1',
            'rent_amount' => 450000,
            'status' => 'occupied',
        ]);
        Notice::query()->create([
            'author_id' => $landlordA->id,
            'target' => 'tenants',
            'title' => 'Landlord A only',
            'body' => 'Private broadcast',
            'published_at' => now(),
        ]);
        Notice::query()->create([
            'author_id' => $landlordB->id,
            'target' => 'tenants',
            'title' => 'Landlord B only',
            'body' => 'Relevant broadcast',
            'published_at' => now(),
        ]);

        $this->actingAs($tenantB);

        $this->assertSame(['Landlord B only'], NoticeResource::getEloquentQuery()->pluck('title')->all());
    }
}
