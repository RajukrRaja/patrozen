<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Patrozen | Web Development, Ecommerce & AI Automation')
            ->assertDontSee(route('testimonials'))
            ->assertDontSee(route('case-studies.index'))
            ->assertSee(route('portfolio'))
            ->assertSee(route('project-guides.index'))
            ->assertSee('js/enquiry-source.js')
            ->assertDontSee('title="Google"', false)
            ->assertDontSee('Business Client')
            ->assertSee(route('how-we-work'))
            ->assertSee(route('contact'))
            ->assertSee(route('privacy'));
    }
}
