<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Website Development Company in Noida | Patrozen')
            ->assertSee(route('testimonials'))
            ->assertDontSee('title="Google"', false)
            ->assertDontSee('Business Client')
            ->assertSee(route('how-we-work'))
            ->assertSee(route('contact'))
            ->assertSee(route('privacy'));
    }
}
