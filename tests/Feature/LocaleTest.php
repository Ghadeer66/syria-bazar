<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_can_switch_locale_to_english()
    {
        $response = $this->get('/lang/en');

        $response->assertRedirect('/');
        $this->assertEquals('en', session('locale'));

        $response = $this->get('/');
        $response->assertSee('lang="en"', false);
    }

    public function test_can_switch_locale_to_arabic()
    {
        $response = $this->get('/lang/ar');

        $response->assertRedirect('/');
        $this->assertEquals('ar', session('locale'));

        $response = $this->get('/');
        $response->assertSee('lang="ar"', false);
    }

    public function test_default_locale_is_arabic()
    {
        $response = $this->get('/');
        $response->assertSee('lang="ar"', false);
    }
}
