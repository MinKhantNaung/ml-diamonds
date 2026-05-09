<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

final class TopUpPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_top_up_page_renders_inertia_top_up_component(): void
    {
        $this->get(route('top-up'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('TopUp'));
    }
}
