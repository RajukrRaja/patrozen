<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_service_and_sitemap_are_available(): void
    {
        $this->get('/services')->assertOk()->assertSee('Technical SEO');
        $this->get('/services/technical-seo')->assertOk()->assertSee('Technical SEO | Patrozen')->assertSee('rel="canonical"', false);
        $this->get('/services/unknown-service')->assertNotFound();
        $this->get('/industries/retail-ecommerce')->assertOk();
        $this->get('/blog/website-launch-checklist')->assertOk();
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->assertSee('/services/technical-seo')->assertDontSee('/admin/')->assertDontSee('/privacy-policy');
    }

    public function test_admin_service_is_public_only_while_active(): void
    {
        $service = Service::create(['name' => 'Integration Consulting', 'slug' => 'integration-consulting', 'description' => 'Plan integration between your existing tools.', 'is_active' => true]);
        $this->get('/services/integration-consulting')->assertOk()->assertSee('Integration Consulting');
        $this->get('/sitemap.xml')->assertSee('/services/integration-consulting');
        $service->update(['is_active' => false]);
        $this->get('/services/integration-consulting')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/services/integration-consulting');
    }

    public function test_contact_page_and_submission(): void
    {
        $this->get('/contact')->assertOk()->assertSee('Send project enquiry')->assertSee(route('instant-contact.store'));
        $this->postJson('/instant-contact', ['name' => 'Test Customer', 'phone' => '9876543210', 'service' => 'Technical SEO'])->assertOk();
        $this->assertDatabaseHas('leads', ['first_name' => 'Test Customer', 'capture_method' => 'website']);
    }

    public function test_all_editorial_services_and_company_pages_render(): void
    {
        foreach (array_keys(config('patrozen-seo.services')) as $slug) {
            $this->get('/services/' . $slug)->assertOk();
        }
        foreach (array_keys(config('patrozen-seo.pages')) as $slug) {
            $this->get('/' . $slug)->assertOk();
        }
        $this->get('/service-categories/marketing')->assertOk();
        $this->get('/sitemap')->assertOk();
    }
    public function test_long_form_guides_have_at_least_two_thousand_words_and_a_local_hero(): void
    {
        $sets = [
            'services' => 'services',
            'groups' => 'service-categories',
            'industries' => 'industries',
            'blogs' => 'blog',
        ];

        foreach ($sets as $configKey => $prefix) {
            foreach (array_keys(config('patrozen-seo.' . $configKey)) as $slug) {
                $guide = json_decode(file_get_contents(resource_path("seo-guides/{$slug}.json")), true, 512, JSON_THROW_ON_ERROR);
                $paragraphs = collect($guide['sections'])->flatMap(fn ($section) => array_merge([$section['title']], $section['paragraphs']))->implode(' ');
                $this->assertGreaterThanOrEqual(2000, count(preg_split('/\\s+/', trim($paragraphs))));
                $this->assertFileExists(public_path('images/seo/' . $guide['group'] . '.webp'));
                $servicePhoto = 'images/agency/core-' . $slug . '.webp';
                $hero = $prefix === 'services' && is_file(public_path($servicePhoto))
                    ? $servicePhoto
                    : 'images/seo/' . $guide['group'] . '.webp';
                $this->assertFileExists(public_path($hero));
                $this->get("/{$prefix}/{$slug}")->assertOk()->assertSee('How the work connects')->assertSee('Frequently asked questions')->assertSee($hero);
            }
        }
    }

    public function test_noida_city_page_and_public_cache_headers(): void
    {
        $response = $this->get('/website-development-company-in-noida')
            ->assertOk()
            ->assertSee('Website Development Company in Noida | Patrozen')
            ->assertSee('FAQPage');
        $headers = $response->baseResponse->headers;
        $this->assertTrue($headers->hasCacheControlDirective('public'));
        $this->assertSame('0', (string) $headers->getCacheControlDirective('max-age'));
        $this->assertSame('300', (string) $headers->getCacheControlDirective('s-maxage'));
        $this->assertSame('600', (string) $headers->getCacheControlDirective('stale-while-revalidate'));
        $this->get('/sitemap.xml')->assertOk()->assertSee('/website-development-company-in-noida');
        $this->get('/about')->assertOk()->assertSee('Web Development &amp; Digital Agency in Noida | Patrozen', false);
    }
}
