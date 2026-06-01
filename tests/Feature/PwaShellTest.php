<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PwaShellTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_page_loads_the_pwa_shell(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('manifest.webmanifest', false)
            ->assertSee('icons/tenpay-192.png', false)
            ->assertSee('service-worker.js', false);

        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true, flags: JSON_THROW_ON_ERROR);

        $this->assertFileExists(public_path('icons/tenpay-192.png'));
        $this->assertFileExists(public_path('icons/tenpay-512.png'));
        $this->assertSame('192x192', $manifest['icons'][0]['sizes']);
        $this->assertSame('512x512', $manifest['icons'][1]['sizes']);
    }

    public function test_tenant_panel_loads_the_pwa_shell(): void
    {
        $tenant = User::factory()->create([
            'role' => 'tenant',
            'status' => 'active',
        ]);

        $this->actingAs($tenant)
            ->get('/tenant')
            ->assertOk()
            ->assertSee('manifest.webmanifest', false)
            ->assertSee('service-worker.js', false);
    }
}
