<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_homepage_renders_the_tukang_aja_brand(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('TUKANG AJA');
    }
}
