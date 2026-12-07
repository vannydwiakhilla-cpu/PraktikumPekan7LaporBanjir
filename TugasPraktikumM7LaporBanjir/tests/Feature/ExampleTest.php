<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_halaman_utama_diarahkan_ke_form_lapor_dan_form_dapat_dibuka(): void
    {
        $this->get('/')->assertRedirect('/lapor');
        $this->get('/lapor')->assertOk()->assertSee('Form Pelaporan Banjir');
    }
}
