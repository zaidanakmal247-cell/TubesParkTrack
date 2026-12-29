<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_dapat_diakses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
