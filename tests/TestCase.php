<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        Http::preventStrayRequests();
    }

    /**
     * Fill the database with the site's content and sign in as its administrator.
     */
    protected function signInAsAdmin(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create(['email' => config('admin.email')]));

        Http::fake(['api.github.com/*' => Http::response([], 500)]);
    }
}
