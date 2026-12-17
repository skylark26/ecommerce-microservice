<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrderTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_create_order(): void
    {
        $response = $this->postJson('/api/orders', []);

        $response->assertStatus(201)->assertJsonStructure(["success"]);
    }

    public function test_tasks_list(): void
    {
        $response = $this->getJson('/api/orders');
        $response->assertStatus(200)->assertJsonStructure(["data"]);
    }
}
