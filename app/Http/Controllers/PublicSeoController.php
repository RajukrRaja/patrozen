<?php

namespace App\Http\Controllers;

use App\Support\ProjectGuideLibrary;
use App\Models\BlogPost;
use App\Models\Service;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PublicSeoController extends Controller
{
    private const NOINDEX = ['careers', 'portfolio', 'testimonials', 'privacy-policy', 'terms-and-conditions', 'cookie-policy', 'refund-policy', 'delivery-policy', 'payment-policy', 'case-studies', 'team'];

    private function catalog(): array
    {
        return \App\Support\SeoCatalog::services();
    }

    private function editorialGuide(string $key): ?array
    {
        // Detail guides are pre-authored local JSON, not generated per request.
        if (!preg_match('/^[a-z0-9-]+$/', $key)) {
            return null;
        }
        $path = resource_path('seo-guides/' . $key . '.json');
        if (!is_file($path)) {
            return null;
        }
        return json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    }

    private function renderPage(string $title, string $description, string $canonical, array $options = [])
    {
        $guide = $options['guide'] ?? null;
        $group = $guide['group'] ?? ($options['imageGroup'] ?? null);
        $imageDescriptions = [
            'development' => 'A software development workspace with laptops and application interfaces',
            'automation' => 'Two professionals reviewing a digital business workflow and process notes',
            'commerce' => 'An ecommerce workspace showing an online product catalogue and packaged goods',
            'marketing' => 'A marketing analyst reviewing search performance and campaign planning notes',
        ];
        $heroImage = isset($imageDescriptions[$group]) ? asset('images/seo/' . $group . '.webp') : null;
        return view('public.seo-page', array_merge([
            'guide' => $guide,
            'heroImage' => $heroImage,
            'heroAlt' => $imageDescriptions[$group] ?? '',
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'metaTitle' => $title . ' | Patrozen',
            'metaDescription' => Str::limit($description, 155, ''),
            'sections' => [],
            'links' => [],
            'noindex' => false,
            'schema' => null,
            'price' => null,
            'contactForm' => false,
        ], $options));
    }

    private function links(array $entries, string $route): array
    {
        return collect($entries)->map(fn ($entry, $slug) => [
            'title' => $entry['title'] ?? $entry[0],
            'group' => $entry['group'] ?? null,
            'description' => $entry['description'] ?? $entry[1],
            'url' => route($route, $slug),
            'price' => isset($entry['price']) ? ((strtoupper((string) ($entry['currency'] ?? 'INR')) === 'INR' ? '₹' : strtoupper((string) $entry['currency']) . ' ') . number_format((float) $entry['price'])) : null,
        ])->values()->all();
    }

    public function services()
    {
        return $this->renderPage('Web Development & Digital Marketing Services', 'Explore website development, ecommerce, business automation and digital marketing services in Noida and across India for your business.', route('services.index'), [
            'imageGroup' => 'development',
            'links' => $this->links($this->catalog(), 'services.show'),
        ]);
    }

    public function service(string $slug)
    {
        $catalog = $this->catalog();
        abort_unless(isset($catalog[$slug]), 404);
        $entry = $catalog[$slug];
        $related = array_filter($catalog, fn ($item, $key) => $key !== $slug && $item['group'] === $entry['group'], ARRAY_FILTER_USE_BOTH);
        $canonical = route('services.show', $slug);
        $group = config('patrozen-seo.groups.' . $entry['group']);
        // Keep the complete admin description for SEO and detail reading, but do not put it all in the hero.
        $editorial = config('patrozen-seo.services', [])[$slug] ?? [];
        $heroSummary = $editorial['description'] ?? Str::limit($entry['description'], 240, '…');
        $photoServices = ['website-development', 'shopify-development', 'mobile-app-development', 'crm-solutions', 'ai-integration', 'seo-services'];
        $photoOptions = in_array($slug, $photoServices, true) ? [
            'heroImage' => asset('images/agency/core-' . $slug . '.webp'),
            'heroAlt' => 'Illustrative workspace related to ' . $entry['title'],
        ] : [];
        return $this->renderPage($entry['title'], $entry['description'], $canonical, array_merge([
            'heroSummary' => $heroSummary,
            'serviceDetail' => $entry['description'] !== $heroSummary ? $entry['description'] : null,
            'guide' => array_key_exists($slug, config('patrozen-seo.services')) ? $this->editorialGuide($slug) : null,
            'imageGroup' => $entry['group'],
            'metaTitle' => ($entry['meta_title'] ?? null) ?: ($entry['title'] . ' | Patrozen'),
            'metaDescription' => Str::limit($entry['meta_description'] ?? $entry['description'], 155, ''),
            'noindex' => $entry['noindex'] ?? false,
            'sections' => array_filter([
                'What we can help with' => $entry['items'],
                'Technologies' => $entry['technologies'] ?? [],
                'Working together' => ['Share your current requirements and intended outcome.', 'Agree the scope, delivery milestones and acceptance criteria before work begins.'],
            ]),
            'links' => array_slice($this->links($related, 'services.show'), 0, 6),
            'price' => isset($entry['price']) ? (strtoupper((string) ($entry['currency'] ?? 'INR')) === 'INR' ? '₹' : strtoupper((string) $entry['currency']) . ' ') . number_format((float) $entry['price']) : null,
            'schema' => ['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $entry['title'], 'description' => $entry['description'], 'url' => $canonical, 'provider' => ['@type' => 'ProfessionalService', 'name' => 'Patrozen', 'url' => route('home')], 'areaServed' => [['@type'=>'City','name'=>'Noida'],['@type'=>'AdministrativeArea','name'=>'Delhi NCR'],['@type'=>'Country','name'=>'India']]],
            'parent' => ['title' => 'Services', 'url' => route('services.index')],
        ], $photoOptions));
    }

    private function categoryCatalog(): array
    {
        return \App\Support\SeoCatalog::categories();
    }

    public function categories()
    {
        return $this->renderPage('Service Categories', 'Explore services by area of expertise and find the right fit for your project.', route('service-categories.index'), [
            'imageGroup' => 'automation',
            'links' => $this->links($this->categoryCatalog(), 'service-categories.show'),
        ]);
    }

    public function byCategory(string $slug)
    {
        $groups = $this->categoryCatalog();
        abort_unless(isset($groups[$slug]), 404);
        $entries = array_filter($this->catalog(), fn ($item) => $item['group'] === $slug || ($item['category'] ?? null) === $slug);
        return $this->renderPage($groups[$slug][0], $groups[$slug][1], route('service-categories.show', $slug), [
            'guide' => $this->editorialGuide($slug),
            'links' => $this->links($entries, 'services.show'),
            'noindex' => empty($entries),
            'parent' => ['title' => 'Service categories', 'url' => route('service-categories.index')],
        ]);
    }

    public function industries()
    {
        return $this->renderPage('Industry Solutions', 'Explore practical digital solutions for different business environments.', route('industries.index'), [
            'imageGroup' => 'commerce',
            'links' => $this->links(config('patrozen-seo.industries'), 'industries.show'),
        ]);
    }

    public function industry(string $slug)
    {
        $entry = config('patrozen-seo.industries')[$slug] ?? null;
        abort_unless($entry, 404);
        $services = array_intersect_key($this->catalog(), array_flip(array_slice($entry, 2)));
        return $this->renderPage($entry[0], $entry[1], route('industries.show', $slug), [
            'guide' => $this->editorialGuide($slug),
            'links' => $this->links($services, 'services.show'),
            'parent' => ['title' => 'Industries', 'url' => route('industries.index')],
        ]);
    }

    private function blogTableReady(): bool
    {
        return Schema::hasTable('blog_posts');
    }

    private function legacyBlogs(): array
    {
        $legacy=config('patrozen-seo.blogs',[]);
        if (!$this->blogTableReady()) return $legacy;
        return array_diff_key($legacy,array_flip(BlogPost::whereIn('slug',array_keys($legacy))->pluck('slug')->all()));
    }

    private function blogListing(?string $category=null, ?string $tag=null)
    {
        $q=trim(substr((string)request()->query('q',''),0,150));
        $legacy=$this->legacyBlogs();
        if($category) $legacy=array_filter($legacy,fn($entry)=>$entry[3]===$category);
        if($tag) $legacy=[];
        if($q!=='') $legacy=array_filter($legacy,fn($entry)=>Str::contains(Str::lower($entry[0].' '.$entry[1]),Str::lower($q)));
        $posts=null; $categories=[]; $tags=[];
        if($this->blogTableReady()) {
            $query=BlogPost::published()->select('id','slug','title','excerpt','category','category_slug','tags','featured_image','image_alt','published_at');
            if($category) $query->where('category_slug',$category);
            if($tag) $query->whereJsonContains('tags',$tag);
            if($q!=='') $query->where(fn($p)=>$p->where('title','like','%'.$q.'%')->orWhere('excerpt','like','%'.$q.'%'));
            $posts=$query->latest('published_at')->latest('id')->paginate(12)->withQueryString();
            $categories=BlogPost::published()->select('category_slug','category')->distinct()->orderBy('category')->get();
            $tags=collect($posts->items())->flatMap(fn($post)=>$post->tags??[])->unique()->sort()->values()->all();
        }
        if(($category||$tag)&&!$legacy&&(!$posts||$posts->total()===0)&&$q==='') abort(404);
        $title=$category?Str::headline($category).' Resources':($tag?Str::headline($tag).' Articles':'Website Development & SEO Blog');
        $canonical=$category?route('blog.category',$category):($tag?route('blog.tag',$tag):route('blog.index'));
        if($posts&&$posts->currentPage()>1) $canonical.='?page='.$posts->currentPage();
        return $this->renderPage($title,'Practical guides for business technology, websites, automation and organic search visibility.',$canonical,[
            'imageGroup'=>'marketing','noindex'=>$q!==''||$category!==null||$tag!==null,
            'links'=>(!$posts||$posts->currentPage()===1)?$this->links($legacy,'blog.show'):[],
            'blogListing'=>true,'blogPosts'=>$posts,'blogCategories'=>$categories,'blogTags'=>$tags,'blogQuery'=>$q,
        ]);
    }

    public function blog() { return $this->blogListing(); }

    public function article(string $slug)
    {
        if($this->blogTableReady() && ($post=BlogPost::where('slug',$slug)->first())) {
            abort_unless($post->status==='published' && $post->published_at && !$post->published_at->isFuture(),404);
            $canonical=route('blog.show',$post->slug);
            $related=BlogPost::published()->where('category_slug',$post->category_slug)->whereKeyNot($post->id)->latest('published_at')->limit(5)->get();
            $schema=['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>$post->title,'description'=>$post->excerpt,'datePublished'=>$post->published_at->toAtomString(),'dateModified'=>$post->updated_at->toAtomString(),'mainEntityOfPage'=>$canonical,'publisher'=>['@type'=>'Organization','name'=>'Patrozen','url'=>route('home')]];
            if($post->featured_image) $schema['image']=asset($post->featured_image);
            return $this->renderPage($post->title,$post->excerpt,$canonical,[
                'heroImage'=>$post->featured_image?asset($post->featured_image):null,'heroAlt'=>$post->image_alt??'',
                'metaTitle'=>$post->meta_title?:$post->title.' | Patrozen','metaDescription'=>Str::limit($post->meta_description?:$post->excerpt,155,''),
                'noindex'=>$post->noindex,'schema'=>$schema,'blogArticle'=>$post,'blogHtml'=>$post->renderedContent(),
                'links'=>$related->map(fn($item)=>['title'=>$item->title,'description'=>$item->excerpt,'url'=>route('blog.show',$item->slug)])->all(),
                'parent'=>['title'=>'Blog','url'=>route('blog.index')],
            ]);
        }
        $entry=config('patrozen-seo.blogs')[$slug]??null;
        abort_unless($entry,404);
        return $this->renderPage($entry[0],$entry[1],route('blog.show',$slug),[
            'guide'=>$this->editorialGuide($slug),'sections'=>['Practical steps'=>explode('|',$entry[2])],
            'parent'=>['title'=>'Blog','url'=>route('blog.index')],
        ]);
    }

    public function blogCategory(string $category) { return $this->blogListing($category); }
    public function blogTag(string $tag)
    {
        if ((!$this->blogTableReady()||!BlogPost::published()->whereJsonContains('tags',$tag)->exists()) && isset(config('patrozen-seo.groups',[])[$tag])) return redirect()->route('blog.category',$tag,301);
        return $this->blogListing(null,$tag);
    }


    public function noida()
    {
        $faqs = [
            ['How much does a website cost in Noida?', 'Website cost depends on pages, design, integrations and support. Patrozen publishes starting prices on the pricing page and confirms the final scope and quote in writing before starting.'],
            ['Do you work with businesses outside Noida?', 'Yes. Patrozen serves clients across Delhi NCR and India remotely, with scope, milestones and handover agreed in writing.'],
            ['Which services does Patrozen offer in Noida?', 'Website development, mobile apps, Shopify and WordPress stores, Laravel software, CRM, workflow automation, AI integration, SEO and digital marketing.'],
        ];
        return $this->renderPage('Website Development Company in Noida', 'Patrozen is a website development company and digital marketing agency in Noida, India building websites, apps, Shopify stores, CRM and SEO for growing businesses.', route('noida'), [
            'imageGroup' => 'development',
            'metaTitle' => 'Website Development Company in Noida | Patrozen',
            'sections' => [
                'Website development in Noida' => ['Business websites, ecommerce stores and custom web applications designed for enquiries, bookings and online sales.', 'Responsive mobile-first design, contact and WhatsApp integration, basic on-page SEO and speed optimisation included in published plans.'],
                'Digital marketing agency in Noida' => ['SEO, local SEO and digital marketing that helps Noida and Delhi NCR customers find your business on Google.', 'Technical SEO, content and measurable campaign improvements without ranking guarantees.'],
                'Apps, CRM and automation' => ['Mobile apps, Laravel software, CRM workflows and AI automation connected to how your team already works.'],
                'Frequently asked questions' => collect($faqs)->map(fn ($f) => $f[0] . ' ' . $f[1])->all(),
            ],
            'links' => $this->links(array_intersect_key($this->catalog(), array_flip(['website-development','mobile-app-development','shopify-development','wordpress-development','seo-services','digital-marketing'])), 'services.show'),
            'schema' => ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faqs)->map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]])->all()],
        ]);
    }

    public function unavailable(string $slug)
    {
        abort(404);
    }

    public function page()
    {
        $slug = request()->path();
        $entry = config('patrozen-seo.pages')[$slug] ?? null;
        abort_unless($entry, 404);
        $options = [
            'sections' => ['' => explode('|', $entry[2])],
            'noindex' => in_array($slug, self::NOINDEX, true),
            'contactForm' => $slug === 'contact',
            'imageGroup' => in_array($slug, self::NOINDEX, true) ? null : 'development',
        ];
        if ($slug === 'pricing') {
            $options['links'] = $this->links($this->catalog(), 'services.show');
            $options['pricingComparison'] = Service::query()
                ->whereIn('slug', ['website-development', 'app-development', 'shopify-development', 'wordpress-development'])
                ->where('is_active', true)
                ->with(['pricingPlans' => fn ($query) => $query->orderBy('price')])
                ->orderBy('sort_order')
                ->get();
        }
        return $this->renderPage($entry[0], $entry[1], url('/' . $slug), $options);
    }


    public function projectGuideIndex()
    {
        $links = [];
        foreach (ProjectGuideLibrary::topics() as $key => $topic) {
            $links[] = ['title' => $topic['title'], 'description' => $topic['focus'], 'url' => route('project-guides.topic', $key)];
        }
        return $this->renderPage('Project planning guides & checklists',
            'Explore practical project worksheets by service, industry and delivery stage. Choose a topic to plan requirements, validation, delivery, measurement or handover.',
            route('project-guides.index'), [
                'sections' => ['How to use the library' => [
                    'Choose the service closest to the work you need, then the business context and work product.',
                    'Use the checklist to identify scope, owners, inputs and acceptance evidence. These are planning resources rather than claims of completed client projects.',
                    'Start with a small scope, agree what is out of scope and record the criteria used to accept work.',
                ]],
                'links' => array_merge($links, ProjectGuideLibrary::publishedLinks()),
                'parent' => ['title' => 'Resources', 'url' => route('blog.index')],
            ]);
    }

    public function projectGuideTopic(string $topic)
    {
        $entry = ProjectGuideLibrary::topics()[$topic] ?? null;
        abort_unless($entry, 404);
        $links = [];
        foreach (ProjectGuideLibrary::contexts() as $key => $context) {
            $links[] = ['title' => $entry['title'].' for '.$context['title'], 'description' => $context['goal'], 'url' => route('project-guides.context', [$topic, $key])];
        }
        return $this->renderPage($entry['title'].' project guides', $entry['focus'].'. Select the business context to find the appropriate planning resources.',
            route('project-guides.topic', $topic), [
                'noindex' => true, 'imageGroup' => $entry['group'], 'links' => $links,
                'parent' => ['title' => 'Project guides', 'url' => route('project-guides.index')],
            ]);
    }

    public function projectGuideContext(string $topic, string $context)
    {
        $entry = ProjectGuideLibrary::topics()[$topic] ?? null;
        $industry = ProjectGuideLibrary::contexts()[$context] ?? null;
        abort_unless($entry && $industry, 404);
        $links = [];
        foreach (ProjectGuideLibrary::artifacts() as $key => $artifact) {
            $links[] = ['title' => $artifact['title'], 'description' => $artifact['purpose'], 'url' => route('project-guides.show', [$topic, $context, $key])];
        }
        return $this->renderPage($entry['title'].' for '.$industry['title'],
            $industry['goal'].'. Choose a project worksheet for requirements, design, delivery, validation, measurement or handover.',
            route('project-guides.context', [$topic, $context]), [
                'noindex' => true, 'links' => $links, 'imageGroup' => $entry['group'],
                'parent' => ['title' => $entry['title'].' guides', 'url' => route('project-guides.topic', $topic)],
            ]);
    }

    public function projectGuide(string $topic, string $context, string $artifact)
    {
        $page = ProjectGuideLibrary::resolve($topic, $context, $artifact);
        abort_unless($page, 404);
        $siblings = [];
        foreach (ProjectGuideLibrary::artifacts() as $key => $item) {
            if ($key !== $artifact) {
                $siblings[] = ['title' => $item['title'], 'description' => $item['purpose'], 'url' => route('project-guides.show', [$topic, $context, $key])];
            }
        }
        return $this->renderPage($page['title'], $page['description'], $page['url'], [
            'projectWorksheet' => $page,
            'noindex' => !$page['indexable'],
            'imageGroup' => $page['topic']['group'],
            'links' => $siblings,
            'parent' => ['title' => $page['topic']['title'].' for '.$page['context']['title'], 'url' => route('project-guides.context', [$topic, $context])],
            'schema' => ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => $page['title'], 'description' => $page['description'], 'url' => $page['url']],
        ]);
    }

    public function projectGuideSitemap(string $page)
    {
        $number = (int) $page;
        $max = (int) ceil(ProjectGuideLibrary::count() / 100);
        abort_unless($number >= 1 && $number <= $max && (string) $number === $page, 404);
        $links = ProjectGuideLibrary::inventory($number);
        if ($number > 1) {
            $links[] = ['title' => 'Previous inventory page', 'url' => route('sitemap.project-guides', $number - 1)];
        }
        if ($number < $max) {
            $links[] = ['title' => 'Next inventory page', 'url' => route('sitemap.project-guides', $number + 1)];
        }
        return $this->renderPage('Project guide sitemap - page '.$number,
            'Browse project worksheets by their individual URL. Some resources remain excluded from search until editorial review.',
            route('sitemap.project-guides', $number), [
                'noindex' => true, 'links' => $links,
                'parent' => ['title' => 'Website sitemap', 'url' => route('sitemap')],
            ]);
    }

    private function sitemapLinks(): array
    {
        $links = [['title' => 'Home', 'url' => route('home')], ['title' => 'Website Development Company in Noida', 'url' => route('noida')]];
        foreach (['services.index', 'service-categories.index', 'industries.index', 'blog.index', 'project-guides.index'] as $name) {
            $links[] = ['title' => Str::headline(str_replace('.index', '', $name)), 'url' => route($name)];
        }
        foreach (config('patrozen-seo.pages') as $slug => $entry) {
            if (!in_array($slug, self::NOINDEX, true)) {
                $links[] = ['title' => $entry[0], 'url' => url('/' . $slug)];
            }
        }
        $catalog = $this->catalog();
        foreach ($catalog as $slug => $item) {
            if (!($item['noindex'] ?? false)) {
                $links[] = ['title' => $item['title'], 'url' => route('services.show', $slug), 'updated' => $item['updated'] ?? null];
            }
        }
        foreach ($this->categoryCatalog() as $slug => $group) {
            if (collect($catalog)->contains(fn ($item) => $item['group'] === $slug || ($item['category'] ?? null) === $slug)) {
                $links[] = ['title' => $group[0], 'url' => route('service-categories.show', $slug)];
            }
        }
        if ($this->blogTableReady()) {
            $posts = BlogPost::published();
            if (Schema::hasColumn('blog_posts', 'noindex')) {
                $posts->where(fn ($query) => $query->where('noindex', false)->orWhereNull('noindex'));
            }
            foreach($posts->select('slug','title','updated_at')->cursor() as $post) {
                $links[]=['title'=>$post->title,'url'=>route('blog.show',$post->slug),'updated'=>$post->updated_at?->toAtomString()];
            }
        }
        return collect(array_merge($links, $this->links(config('patrozen-seo.industries'), 'industries.show'), $this->links($this->legacyBlogs(), 'blog.show'), ProjectGuideLibrary::publishedLinks()))
            ->filter(fn ($link) => !empty($link['url']))->unique('url')->values()->all();
    }

    public function sitemap()
    {
        $links = $this->sitemapLinks();
        for ($page = 1; $page <= (int) ceil(ProjectGuideLibrary::count() / 100); $page++) {
            $links[] = ['title' => 'Project guide inventory: page '.$page, 'description' => 'Browse individual project worksheet URLs.', 'url' => route('sitemap.project-guides', $page)];
        }
        return $this->renderPage('Website Sitemap', 'Find public pages and resources across the Patrozen website.', route('sitemap'), ['links' => $links]);
    }

    public function xmlSitemap()
    {
        // Build XML directly: no Blade compilation or HTML view middleware is needed.
        $escape = static fn ($value) => htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        // XML declaration is optional for UTF-8. Omitting it also prevents a parser error if the hosting stack emits leading whitespace.
        $xml = ['<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'];
        foreach ($this->sitemapLinks() as $link) {
            $xml[] = '<url><loc>' . $escape($link['url']) . '</loc>'
                . (!empty($link['updated']) ? '<lastmod>' . $escape($link['updated']) . '</lastmod>' : '')
                . '</url>';
        }
        $xml[] = '</urlset>';
        return response(implode("\n", $xml), 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
