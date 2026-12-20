<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Support\HomepageCatalog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LightDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_source_is_saved_once_per_enquiry(): void
    {
        $payload = [
            'name' => 'Example Buyer', 'phone' => '9999999999', 'service' => 'Website Development',
            'utm_source' => 'linkedin', 'landing_path' => '/blog/demo', 'enquiry_path' => '/contact',
        ];
        $this->postJson('/instant-contact', $payload)->assertOk()->assertJsonPath('created', true);
        $this->postJson('/instant-contact', $payload)->assertOk()->assertJsonPath('created', false);
        $lead = \App\Models\Lead::where('phone', $payload['phone'])->sole();
        $this->assertSame('linkedin', $lead->metadata['attribution']['utm_source']);
        $this->assertSame('/blog/demo', $lead->metadata['attribution']['landing_path']);
    }

    public function test_public_homepage_design_and_contact_paths_render(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-theme="dark"', false)
            ->assertSee('Patrozen | Web Development, Ecommerce & AI Automation')
            ->assertSee('pz-hero-clean', false)
            ->assertSee('patrozen-logo-light.svg')
            ->assertSee('images/patrozen-logo.svg')
            ->assertSee('images/seo/automation.webp')
            ->assertSee('css/homepage.css')
            ->assertSee('js/homepage.js')
            ->assertSee('Discuss your project')
            ->assertSee('leadCaptureForm')
            ->assertSee('panChatForm')
            ->assertSee(route('services.show', 'laravel-development'))
            ->assertSee(route('services.show', 'technical-seo'))
            ->assertSee(route('blog.show', 'website-launch-checklist'))
            ->assertDontSee('three.min.js') // Three.js is bundled locally through Vite, never as an unversioned CDN script.
            ->assertDontSee('brand-light.css')
            ->assertDontSee('This demo form needs a Laravel endpoint');

        $this->get('/services')->assertOk()->assertSee('images/patrozen-logo.svg')->assertSee('Contact us');
        $this->get('/contact')->assertOk()->assertSee('Send project enquiry')->assertSee('Privacy policy');
        $this->get('/login')->assertOk()->assertSee('patrozen-logo-light.svg');
        $this->get('/register')->assertOk()->assertSee('patrozen-logo-light.svg');
    }

    public function test_public_scroll_motion_uses_aos_with_one_hundred_distinct_profiles(): void
    {
        foreach (['/', '/services', '/contact'] as $path) {
            $this->get($path)->assertOk()
                ->assertSee('vendor/aos/aos.js', false)
                ->assertSee('css/aos-presets.css', false)
                ->assertSee('js/agency-motion.js', false)
                ->assertDontSee('vendor/gsap/', false)
                ->assertDontSee('agency-gsap.js', false);
        }

        $this->assertFileDoesNotExist(public_path('js/agency-gsap.js'));
        $this->assertDirectoryDoesNotExist(public_path('vendor/gsap'));

        $controller = file_get_contents(public_path('js/agency-motion.js'));
        $this->assertSame(1, preg_match('/const presets = (\[[\s\S]*?\]);/', $controller, $matches));
        $presets = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);
        $this->assertCount(100, $presets);
        $this->assertCount(100, array_unique(array_column($presets, 'name')));
        $signatures = array_map(static function (array $preset): string {
            unset($preset['name']);
            return json_encode($preset, JSON_THROW_ON_ERROR);
        }, $presets);
        $this->assertCount(100, array_unique($signatures));
        $this->assertStringContainsString('AOS.init(', $controller);
        $this->assertStringNotContainsString('window.gsap', $controller);
        $this->assertStringNotContainsString('window.gsap', file_get_contents(public_path('js/agency-public.js')));
        $this->assertStringNotContainsString('window.Flip', file_get_contents(public_path('js/agency-public.js')));
        $this->assertStringContainsString('prefers-reduced-motion', file_get_contents(public_path('css/aos-presets.css')));
    }

    public function test_homepage_omits_removed_home_sections_and_header_buttons(): void
    {
        $response = $this->get('/')->assertOk();
        $document = new \DOMDocument();
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        $this->assertSame(0, $xpath->query('//*[@id="industries" or @id="launch-checklist"]')->length);
        foreach (['capability-strip', 'pz-service-marquee', 'pz-nav-utility', 'pz-utility-actions', 'pz-nav-cta'] as $class) {
            $this->assertSame(0, $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " '.$class.' ")]')->length);
        }
        $this->assertSame(0, $xpath->query('//*[@data-pz-hero-slide]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="project-quote"]')->length);
        $this->assertSame(1, $xpath->query('//*[@data-pz-motion-toggle and contains(concat(" ", normalize-space(@class), " "), " pz-motion-accessible ")]')->length);
        $this->get('/industries/retail-ecommerce')->assertOk();
        $this->get('/blog/website-launch-checklist')->assertOk();
    }

    public function test_social_links_are_in_footer_and_not_in_the_header(): void
    {
        config(['patrozen-navigation.social.instagram' => 'https://example.com/instagram-test']);
        foreach (['/', '/services'] as $path) {
            $document = new \DOMDocument();
            $document->loadHTML($this->get($path)->assertOk()->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new \DOMXPath($document);
            $this->assertSame(0, $xpath->query('//header//*[contains(concat(" ", normalize-space(@class), " "), " pz-social-button ")]')->length);
            $this->assertSame(0, $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " pz-nav-utility ")]')->length);
            $this->assertGreaterThanOrEqual(4, $xpath->query('//footer//*[contains(concat(" ", normalize-space(@class), " "), " pz-social-button ")]')->length);
            $this->assertSame(1, $xpath->query('//footer//a[@href="https://example.com/instagram-test"]')->length);
        }
    }

    public function test_shared_sticky_navigation_has_service_panels_and_search(): void
    {
        foreach (['/', '/services', '/contact'] as $path) {
            $document = new \DOMDocument();
            $document->loadHTML($this->get($path)->assertOk()->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new \DOMXPath($document);
            $this->assertSame(4, $xpath->query('//*[@id="pz-nav-services"]//*[contains(concat(" ", normalize-space(@class), " "), " pz-mega-category ")]')->length);
            $this->assertSame(1, $xpath->query('//*[@id="pz-nav-services"]//*[contains(concat(" ", normalize-space(@class), " "), " pz-mega-project-button ")]')->length);
            $this->assertSame(1, $xpath->query('//*[@id="pz-navigation-query" and @type="search"]')->length);
            $this->assertSame(9, $xpath->query('//*[@id="primary-navigation"]//*[contains(concat(" ", normalize-space(@class), " "), " pz-nav-item-icon ")]')->length);
            $this->assertSame(0, $xpath->query('//*[@id="primary-navigation"]//*[contains(concat(" ", normalize-space(@class), " "), " pz-nav-chevron ")]')->length);
            $this->assertGreaterThan(10, $xpath->query('//*[@data-pz-nav-results]//a')->length);
            $this->assertSame(1, $xpath->query('//dialog[@data-pz-nav-drawer and @aria-labelledby="pz-drawer-title"]')->length);
            $this->assertSame(1, $xpath->query('//dialog//button[@data-pz-drawer-close and @aria-label="Close menu"]')->length);
            $this->assertSame(1, $xpath->query('//dialog//*[@data-pz-drawer-content]')->length);
            $this->assertSame(1, $xpath->query('//nav[@id="primary-navigation"]')->length);
            $this->assertSame(1, $xpath->query('//link[contains(@href, "css/public-responsive.css")]')->length);
        }
        $this->assertStringContainsString('position:sticky', file_get_contents(public_path('css/patrozen-navigation.css')));
    }

    public function test_public_engagement_dock_offer_and_planner_render(): void
    {
        foreach (['/', '/services', '/contact'] as $path) {
            $document = new \DOMDocument();
            $document->loadHTML($this->get($path)->assertOk()->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new \DOMXPath($document);
            $this->assertSame(1, $xpath->query('//*[@class="pz-contact-dock"]/a[@href="tel:+917903185457"]')->length);
            $this->assertSame(1, $xpath->query('//*[@class="pz-contact-dock"]/a[starts-with(@href,"https://wa.me/917903185457?")]')->length);
            $this->assertSame(1, $xpath->query('//dialog[@id="pz-new-year-offer" and not(@open)]')->length);
            $this->assertStringContainsString('30% OFF', $xpath->query('//*[@id="pz-offer-title"]')->item(0)->textContent);
            $this->assertSame(1, $xpath->query('//dialog[@id="pz-new-year-offer"]//button[@data-pz-eng-close and normalize-space(.)="Close offer"]')->length);
            $this->assertSame(1, $xpath->query('//dialog[@id="pz-project-planner"]//*[@data-pz-plan-form]')->length);
            $this->assertGreaterThanOrEqual(10, $xpath->query('//*[@id="pz-plan-service"]/option')->length);
        }
        $this->get('/')->assertOk()->assertSee('pz-eng-strip', false)->assertSee('public-engagement.js', false);
        $script = file_get_contents(public_path('js/public-engagement.js'));
        $this->assertStringContainsString('[data-pz-eng-open-offer]', $script);
        $this->assertStringNotContainsString('schedule(', $script);
    }

    public function test_homepage_uses_clean_single_hero_without_slider(): void
    {
        $response = $this->get('/')->assertOk();
        $document = new \DOMDocument();
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        $this->assertSame(0, $xpath->query('//*[@data-pz-hero-slide]')->length);
        $this->assertSame(0, $xpath->query('//*[@data-pz-hero-slider]')->length);
        $hero = $xpath->query('//section[contains(concat(" ", normalize-space(@class), " "), " pz-hero-clean ")]');
        $this->assertSame(1, $hero->length);
        $h1 = $xpath->query('.//h1', $hero->item(0));
        $this->assertSame(1, $h1->length);
        $this->assertStringContainsString('Web development, ecommerce & AI automation', $h1->item(0)->textContent);
        $this->assertStringContainsString('Serving businesses in Noida', $hero->item(0)->textContent);
        $this->assertStringContainsString('Your business,', $h1->item(0)->textContent);
        $this->assertSame(2, $xpath->query('.//canvas[@aria-hidden="true"]', $hero->item(0))->length);
        $this->assertSame(1, $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " pz-hero-reference-copy ")]//h1', $hero->item(0))->length);
        $this->assertSame(2, $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " pz-hero-reference-visual ")]//canvas', $hero->item(0))->length);
        $this->assertSame(0, $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " pz-hero-reference-copy ")]//canvas', $hero->item(0))->length);
        $this->assertSame(1, $xpath->query('.//*[@data-pz-hero-words]', $hero->item(0))->length);
        $this->assertSame(1, $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " pz-hero-reference-visual ")]/img[@class="pz-hero-support-image" and @src="'.asset('images/motion/home.webp').'?v=2'.'"]', $hero->item(0))->length);
        $this->assertSame(1, $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " pz-hero-reference-layout ")]/*[1][contains(concat(" ", normalize-space(@class), " "), " pz-hero-reference-visual ")]', $hero->item(0))->length);
        $illustrations = $xpath->query('//img[@data-pz-motion-gif]');
        $sources = [];
        foreach ($illustrations as $illustration) {
            $sources[] = $illustration->getAttribute('data-pz-motion-gif');
        }
        $this->assertCount(count($sources), array_unique($sources));
        $this->assertSame(1, $xpath->query('//*[@data-pz-hero-rotation]')->length);
        foreach (['section-service-explorer','section-project-planner','section-service-directory','section-business-enquiry'] as $scene) {
            $this->assertSame(1, $xpath->query('//img[contains(@src, "images/scenes/'.$scene.'.webp")]')->length);
        }
        $this->assertFileExists(public_path('images/agency/hero-support.webp'));
        $this->assertSame(0, $xpath->query('//link[@rel="preload" and @as="image" and @fetchpriority="high"]')->length);
        $this->assertSame(1, $xpath->query('.//a[@href="#pricing"]', $hero->item(0))->length);
        $this->assertFileExists(public_path('js/patrozen-hero.js'));
        $this->assertFileExists(resource_path('js/patrozen-three-hero.js'));
        $this->assertStringContainsString("from 'three'", file_get_contents(resource_path('js/patrozen-three-hero.js')));
        $this->assertStringContainsString('new THREE.WebGLRenderer', file_get_contents(resource_path('js/patrozen-three-hero.js')));
        $response->assertSee('js/patrozen-hero.js');
        $this->assertSame(1, $xpath->query('//header//nav[@id="primary-navigation"]')->length);
        $this->assertGreaterThanOrEqual(1, $xpath->query('//header//a[@href="'.route('register').'"]')->length);
        $this->assertGreaterThanOrEqual(1, $xpath->query('//header//a[@href="'.route('login').'"]')->length);
        $quote = $xpath->query('.//a[@data-open-lead]', $hero->item(0));
        $this->assertSame(1, $quote->length);
        $this->assertSame(route('contact'), $quote->item(0)->getAttribute('href'));
        $this->assertSame(1, $xpath->query('.//a[@href="'.route('services.index').'"]', $hero->item(0))->length);
        $this->assertSame(1, $xpath->query('.//a[@href="'.route('noida').'"]', $hero->item(0))->length);
    }

    public function test_homepage_has_search_metadata_and_descriptive_image_alts(): void
    {
        $response = $this->get('/')->assertOk();
        $document = new \DOMDocument();
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        $this->assertSame(1, $xpath->query('//h1')->length);
        $headings = [];
        foreach ($xpath->query('//h1 | //h2 | //h3 | //h4 | //h5 | //h6') as $heading) {
            $normalized = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $heading->textContent)));
            $this->assertNotContains($normalized, $headings, 'Repeated heading: '.$normalized);
            $headings[] = $normalized;
        }
        $this->assertSame(0, $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " pz-logo-tile ")]/strong')->length);
        $this->assertSame(0, $xpath->query('//img[not(@alt) or normalize-space(@alt)=""]')->length);
        $this->assertSame(1, $xpath->query('//link[@rel="apple-touch-icon"]')->length);
        $description = $xpath->query('//meta[@name="description"]')->item(0)->getAttribute('content');
        $this->assertLessThanOrEqual(150, mb_strlen($description));
        $this->assertGreaterThan(90, mb_strlen($description));
        $this->assertFileExists(public_path('apple-touch-icon.png'));
        $this->assertSame([180, 180], array_slice(getimagesize(public_path('apple-touch-icon.png')), 0, 2));
        $this->assertGreaterThan(0, $xpath->query('//*[@data-pz-service-entry]/a[@href]')->length);
    }

    public function test_homepage_catalog_cache_is_invalidated_after_service_edits(): void
    {
        config(['cache.default' => 'array']);
        $service = Service::create(['name' => 'Original service', 'slug' => 'cache-test-service', 'is_active' => true]);
        $this->get('/')->assertOk()->assertSee('Original service');
        $service->update(['name' => 'Updated service']);
        $this->get('/')->assertOk()->assertSee('Updated service')->assertDontSee('Original service');
        $service->delete();
        $this->get('/')->assertOk()->assertDontSee('Updated service');
    }

    public function test_public_catalog_uses_file_cache_when_default_is_database(): void
    {
        $directory = sys_get_temp_dir().'/patrozen-catalog-test-'.Str::uuid();
        config(['cache.default' => 'database', 'cache.stores.file.path' => $directory, 'cache.stores.file.lock_path' => $directory]);
        Cache::forgetDriver('file');

        try {
            $service = Service::create(['name' => 'Cache probe', 'slug' => 'file-cache-probe', 'is_active' => true]);
            $this->assertTrue(HomepageCatalog::services()->contains('name', 'Cache probe'));

            DB::enableQueryLog();
            DB::flushQueryLog();
            $this->assertTrue(HomepageCatalog::services()->contains('name', 'Cache probe'));
            $this->assertSame([], DB::getQueryLog());
            DB::disableQueryLog();

            $service->update(['name' => 'Fresh catalog']);
            $this->assertTrue(HomepageCatalog::services()->contains('name', 'Fresh catalog'));
            $this->assertFalse(HomepageCatalog::services()->contains('name', 'Cache probe'));
        } finally {
            DB::disableQueryLog();
            Cache::forgetDriver('file');
            File::deleteDirectory($directory);
        }
    }

    public function test_new_homepage_renders_active_catalog_and_pricing(): void
    {
        $service = Service::create([
            'name' => 'Integration Consulting',
            'slug' => 'integration-consulting',
            'description' => 'Connect existing systems.',
            'starting_price' => 15000,
            'is_active' => true,
        ]);
        $service->pricingPlans()->create([
            'name' => 'Standard Integration',
            'slug' => 'standard-integration',
            'price' => 15000,
            'features' => ['Workflow assessment', ['name' => 'API integration']],
            'is_active' => true,
        ]);
        $service->pricingPlans()->create([
            'name' => 'Inactive hidden plan',
            'slug' => 'hidden-plan',
            'price' => 1000,
            'is_active' => false,
        ]);
        Service::create(['name' => 'Inactive hidden service', 'slug' => 'inactive-hidden-service', 'is_active' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Integration Consulting')
            ->assertSee('Standard Integration')
            ->assertSee('Project cost calculator')
            ->assertSee('data-plan="Standard Integration"', false)
            ->assertSee('INR 15,000')
            ->assertSee('Workflow assessment')
            ->assertSee('API integration')
            ->assertSee(route('services.show', 'integration-consulting'))
            ->assertDontSee('Inactive hidden plan')
            ->assertDontSee('Inactive hidden service');
    }
}
