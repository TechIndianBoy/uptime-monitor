<?php

namespace Tests\Feature;

use App\Models\Website;
use App\Services\WebsiteMonitorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebsiteMonitorServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test website monitor marks website as up.
     */
    public function test_website_monitor_marks_website_as_up(): void
    {
        Http::fake([
            '*' => Http::response([], 200),
        ]);

        $website = Website::factory()->create([
            'url' => 'https://google.com',
        ]);

        $service = new WebsiteMonitorService;

        $service->check($website);

        $website->refresh();

        $this->assertEquals('up', $website->last_status);

        $this->assertEquals(200, $website->last_response_code);

        $this->assertDatabaseHas('website_checks', [
            'website_id' => $website->id,
            'status' => 'up',
        ]);
    }

    /**
     * Test website monitor marks website as down.
     */
    public function test_website_monitor_marks_website_as_down(): void
    {
        Http::fake(function () {
            throw new \Exception('Connection failed');
        });

        $website = Website::factory()->create([
            'url' => 'https://invalid-domain.com',
        ]);

        $service = new WebsiteMonitorService;

        $service->check($website);

        $website->refresh();

        $this->assertEquals('down', $website->last_status);

        $this->assertDatabaseHas('website_checks', [
            'website_id' => $website->id,
            'status' => 'down',
        ]);
    }
}
