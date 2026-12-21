<!doctype html>
<html lang="en">
<head>
<script>document.documentElement.classList.add('pz-js');window.addEventListener('load',function(){if(!document.querySelector('.pz-nav-enhanced'))document.documentElement.classList.remove('pz-js');if(!document.documentElement.classList.contains('pz-interactive-ready'))document.documentElement.classList.remove('pz-js')},{once:true});</script>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@php
    $googleAnalyticsId = trim((string) config('services.google_analytics.measurement_id'));
    $googleAdsId = trim((string) config('services.google_ads.conversion_id'));
    $googleAdsConversionLabel = trim((string) config('services.google_ads.conversion_label'));
    $googleTagId = $googleAnalyticsId ?: $googleAdsId;
@endphp
@include('public.partials.measurement')
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<meta name="robots" content="{{ $noindex ? 'noindex,follow' : 'index,follow,max-image-preview:large' }}">
<link rel="canonical" href="{{ $canonical }}">
<link rel="icon" type="image/png" href="{{ asset('apple-touch-icon.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="{{ isset($blogArticle) ? 'article' : 'website' }}">
<meta property="og:site_name" content="Patrozen">
@if($heroImage)
<meta property="og:image" content="{{ $heroImage }}">
<meta property="og:image:alt" content="{{ $heroAlt }}">
<meta name="twitter:image" content="{{ $heroImage }}">
<meta name="twitter:card" content="summary_large_image">
@else
<meta name="twitter:card" content="summary">
@endif
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
@if($schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
@unless($noindex)
@php
$breadcrumbItems = [['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>route('home')]];
if(isset($parent)) $breadcrumbItems[] = ['@type'=>'ListItem','position'=>count($breadcrumbItems)+1,'name'=>$parent['title'],'item'=>$parent['url']];
$breadcrumbItems[] = ['@type'=>'ListItem','position'=>count($breadcrumbItems)+1,'name'=>$title,'item'=>$canonical];
@endphp
<script type="application/ld+json">{!! json_encode(['@'.'context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$breadcrumbItems], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
@endunless
<link rel="stylesheet" href="{{ asset('css/public-seo.css') }}">
<link rel="stylesheet" href="{{ asset('css/site-resilience.css') }}?v=2"><script defer src="{{ asset('js/site-resilience.js') }}?v=2"></script>
<link rel="stylesheet" href="{{ asset('css/blog.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('vendor/aos/aos.css') }}?v=2.3.4" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{ asset('css/agency-public.css') }}?v=20261220-10">
<link rel="stylesheet" href="{{ asset('css/aos-presets.css') }}?v=3" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{ asset('css/patrozen-navigation.css') }}?v=13">
<link rel="stylesheet" href="{{ asset('css/public-engagement.css') }}?v=1">
@include('public.partials.motion-assets')
<link rel="stylesheet" href="{{ asset('css/public-responsive.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/pz-3d.css') }}?v=1" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{ asset('css/pz-ui-fixes.css') }}?v=3">
</head>
<body class="patrozen-public pz-page pz-route-{{ str_replace('.', '-', request()->route()?->getName() ?? 'page') }}{{ request()->routeIs('services.show') ? ' pz-service-detail' : '' }}">
<a class="pz-nav-skip" href="#main">Skip to content</a>
@include('public.partials.navigation')
<main class="wrap" id="main">
  <nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Home</a>
    @isset($parent)
      <span aria-hidden="true">/</span><a href="{{ $parent['url'] }}">{{ $parent['title'] }}</a>
    @endisset
    <span aria-hidden="true">/</span><span aria-current="page">{{ $title }}</span>
  </nav>
  @php
    $motionSegments = request()->segments();
    $motionKey = $motionSegments[0] ?? 'home';
    if (in_array($motionKey, ['services','service-categories','industries','blog'], true) && count($motionSegments) === 2) {
        $motionCandidate = $motionSegments[1];
        if (array_key_exists($motionCandidate, config('patrozen-motion.assets', []))) {
            $motionKey = $motionCandidate;
        }
    }
    if ($motionKey === 'project-guides' && isset($motionSegments[1]) && array_key_exists($motionSegments[1], config('patrozen-motion.assets', []))) {
        $motionKey = $motionSegments[1];
    }
    $workSceneKey = config('patrozen-motion.enabled') && array_key_exists($motionKey, config('patrozen-motion.scenes', [])) ? $motionKey : null;
    $workSceneRendered = false;
    $hasMotionHero = config('patrozen-motion.enabled') && array_key_exists($motionKey, config('patrozen-motion.assets', []));
    if (isset($blogArticle) && request()->routeIs('blog.show') && !array_key_exists($motionSegments[1] ?? '', config('patrozen-motion.assets', [])) && $heroImage) {
        $hasMotionHero = false;
    }
  @endphp
  <section class="intro {{ $hasMotionHero ? 'intro-visual pz-motion-intro' : (request()->routeIs('services.index', 'contact', 'portfolio', 'testimonials') ? 'pz-banner pz-motion-scene' : ($heroImage ? 'intro-visual' : '')) }}">
    
    <div class="intro-copy"><h1>{{ $title }}</h1>
    <p>{{ $heroSummary ?? $description }}</p>
    @if($price)<p class="price">Starting from {{ $price }}</p>@endif
    @unless($contactForm)
      <a class="button" href="{{ route('contact') }}">Discuss your requirements</a>
    @else
      <a class="button" href="#project-enquiry">Send an enquiry</a>
    @endunless
    </div>
    @if($hasMotionHero)
      <figure class="hero-figure pz-motion-figure">
        @include('public.partials.motion-image', ['motionName' => $motionKey, 'motionAlt' => config('patrozen-motion.assets.'.$motionKey).' illustration', 'motionPriority' => true, 'motionFallback' => $heroImage])
        @include('public.partials.motion-toggle')
      </figure>
    @else
      @if(request()->routeIs('services.index','contact','portfolio','testimonials'))<div class="pz-page-motion-control"><button type="button" data-pz-motion-toggle hidden aria-pressed="false">Pause animations</button></div>@endif
      @if($heroImage)<figure class="hero-figure"><img src="{{ $heroImage }}" alt="{{ filled($heroAlt) ? $heroAlt : $title }}" width="1200" height="800" fetchpriority="high" decoding="async"></figure>@endif
    @endif
  </section>
  @if(request()->routeIs('pricing') && !empty($pricingComparison))
  <section class="section pz-price-compare" aria-labelledby="pz-price-compare-title">
    <h2 id="pz-price-compare-title">Compare starting prices</h2>
    <p>Published starting prices for our most requested builds. Your written quote confirms the final scope and total before work begins.</p>
    <div class="pz-price-grid">
      @foreach($pricingComparison as $pricedService)
      <article class="pz-price-card">
        <h3>{{ $pricedService->name }}</h3>
        <p class="pz-price-from"><span>Starting from</span><strong>{{ strtoupper($pricedService->currency ?? 'INR') === 'INR' ? '₹' : strtoupper($pricedService->currency ?? 'INR').' ' }}{{ number_format((float) $pricedService->starting_price, 0, '.', ',') === '100,000' ? '1,00,000' : number_format((float) $pricedService->starting_price, 0) }}</strong></p>
        @if($pricedService->pricingPlans->isNotEmpty())
        <ul>
          @foreach($pricedService->pricingPlans as $plan)
          <li><span>{{ $plan->name }}</span><strong>{{ strtoupper($plan->currency ?? $pricedService->currency ?? 'INR') === 'INR' ? '₹' : strtoupper($plan->currency ?? $pricedService->currency ?? 'INR').' ' }}{{ number_format((float) $plan->price, 0) === '100,000' ? '1,00,000' : number_format((float) $plan->price, 0) }}</strong></li>
          @endforeach
        </ul>
        @endif
        <a class="button" href="{{ route('contact') }}">Request a quote</a>
      </article>
      @endforeach
    </div>
  </section>
  @endif
  @if(request()->routeIs('pricing','noida') || (request()->routeIs('services.show') && request()->route('slug') === 'website-development'))
  <section class="section"><h2>Plan your website budget</h2>
    <p>For a service business, start with the pages buyers need to compare your work and request a quote. For an online store, include your product count, shipping areas and payment options in the brief.</p>
    <a class="button" href="{{ route('home') }}#pricing">Compare plans and estimate costs</a>
  </section>
  @endif
  @if($contactForm)<div class="pz-contact-options"><a href="#project-enquiry"><strong>Project quotation</strong><span>Share your requirements with our team.</span></a><a href="{{ route('services.index') }}"><strong>Explore our expertise</strong><span>Find the right solution for your business.</span></a><a href="{{ route('login') }}"><strong>Existing clients</strong><span>Access your client workspace.</span></a><a href="mailto:{{ config('patrozen.email', 'info@patrozen.com') }}"><strong>Email us</strong><span>{{ config('patrozen.email', 'info@patrozen.com') }}</span></a><a href="tel:+917903185457"><strong>Call / WhatsApp</strong><span>+91 79031 85457</span></a></div>@endif
  @if(request()->routeIs('services.index'))
  <section class="section pz-catalog-overview"><h2>Discover the right service</h2><div class="pz-catalog-grid pz-catalog-editorial">
    @foreach(['development'=>['Web & software engineering','Websites, mobile apps and custom software.'],'commerce'=>['Ecommerce','Shopify, online stores and product experiences.'],'automation'=>['Automation & AI','CRM, connected workflows and integrations.'],'marketing'=>['Digital growth','SEO, content and customer acquisition.']] as $key=>$category)
      <a href="{{ route('service-categories.show',$key) }}">@include('public.partials.motion-image', ['motionName' => $key, 'motionAlt' => 'Illustration of '.$category[0], 'motionFallback' => asset('images/seo/'.$key.'.webp')])<div><h3>{{ $category[0] }}</h3><p>{{ $category[1] }}</p><strong>Explore services</strong></div></a>
    @endforeach
  </div></section>
  @elseif(request()->routeIs('portfolio'))
  <section class="section pz-catalog-overview"><h2>Project types we can help you build</h2><p>Explore sample project scopes. Select a service to see what a build could include.</p><div class="pz-catalog-grid pz-catalog-editorial">
    @foreach(['development'=>['Custom web applications','Planning, dashboards, portals and integrations.','custom-software-development'],'commerce'=>['Online stores','Product discovery, checkout and order workflows.','ecommerce-development'],'automation'=>['Business systems','CRM, lead management and workflow automation.','crm-solutions'],'marketing'=>['Digital growth projects','Search visibility, useful content and measurement.','seo-services']] as $key=>$project)
      <a href="{{ route('services.show',$project[2]) }}">@include('public.partials.motion-image', ['motionName' => $project[2], 'motionAlt' => 'Illustration of '.$project[0], 'motionFallback' => asset('images/seo/'.$key.'.webp')])<div><h3>{{ $project[0] }}</h3><p>{{ $project[1] }}</p><strong>View service details</strong></div></a>
    @endforeach
  </div></section>
  @endif
  @php
    $pzTagLabel = static function ($tag) {
        $label = \Illuminate\Support\Str::headline((string) $tag);
        return preg_replace_callback('/\b(Aeo|Ai|Api|Crm|Css|Devtools|Geo|Html|Lcp|Php|Seo|Ui|Ux|Wordpress|Woocommerce)\b/i', static fn ($m) => ['aeo'=>'AEO','ai'=>'AI','api'=>'API','crm'=>'CRM','css'=>'CSS','devtools'=>'DevTools','geo'=>'GEO','html'=>'HTML','lcp'=>'LCP','php'=>'PHP','seo'=>'SEO','ui'=>'UI','ux'=>'UX','wordpress'=>'WordPress','woocommerce'=>'WooCommerce'][strtolower($m[1])], $label);
    };
  @endphp
  @isset($blogListing)
  <section class="section blog-tools">
    <form method="GET" action="{{ url()->current() }}" class="blog-search"><label for="blog-query">Search articles</label><input id="blog-query" name="q" value="{{ $blogQuery }}" maxlength="150" placeholder="Search resources"><button class="button">Search</button></form>
    <nav class="blog-chips" aria-label="Article categories"><a href="{{ route('blog.index') }}">All articles</a>@foreach($blogCategories as $category)<a href="{{ route('blog.category',$category->category_slug) }}">{{ $pzTagLabel($category->category) }}</a>@endforeach @foreach(array_slice($blogTags, 0, 4) as $tag)<a href="{{ route('blog.tag',$tag) }}">{{ $pzTagLabel($tag) }}</a>@endforeach @if(count($blogTags) > 4)<details class="pz-more-tags"><summary>More topics</summary><span>@foreach(array_slice($blogTags, 4) as $tag)<a href="{{ route('blog.tag',$tag) }}">{{ $pzTagLabel($tag) }}</a>@endforeach</span></details>@endif</nav>
  </section>
  @if($blogPosts)
  <div class="blog-grid pz-publication-list">@foreach($blogPosts as $post)
  <article class="pz-blog-entry{{ $post->featured_image ? ' has-image' : '' }}">@if($post->featured_image)<a href="{{ route('blog.show',$post->slug) }}"><img src="{{ asset($post->featured_image) }}" alt="{{ filled($post->image_alt) ? $post->image_alt : $post->title }}" loading="lazy" decoding="async" width="600" height="360"></a>@endif
  <div><p class="blog-meta">{{ $post->category }} · {{ $post->published_at->format('d M Y') }}</p><h2><a href="{{ route('blog.show',$post->slug) }}">{{ $post->title }}</a></h2><p>{{ $post->excerpt }}</p></div></article>
  @endforeach</div>
  @if($blogPosts->hasPages())<nav class="blog-chips" aria-label="Pagination">@if($blogPosts->previousPageUrl())<a href="{{ $blogPosts->previousPageUrl() }}">Previous page</a>@endif <span>Page {{ $blogPosts->currentPage() }} of {{ $blogPosts->lastPage() }}</span> @if($blogPosts->nextPageUrl())<a href="{{ $blogPosts->nextPageUrl() }}">Next page</a>@endif</nav>@endif
  @if($blogPosts->isEmpty() && empty($links))<p>No articles found.</p>@endif
  @endif
  @endisset
  @isset($blogArticle)
  <nav class="blog-chips" aria-label="Article topics"><a href="{{ route('blog.category',$blogArticle->category_slug) }}">{{ $pzTagLabel($blogArticle->category) }}</a>@foreach($blogArticle->tags??[] as $tag)<a href="{{ route('blog.tag',$tag) }}">{{ $pzTagLabel($tag) }}</a>@endforeach <span>{{ $blogArticle->published_at->format('d M Y') }}</span></nav>
  @php
    $articleBody = str_replace(
        'href="'.e(route('home')).'">Discuss your website project with Patrozen',
        'href="'.e(route('contact')).'#project-enquiry">Discuss your website project with Patrozen',
        $blogHtml
    );
  @endphp
  <article class="long-guide blog-content">{!! $articleBody !!}</article>
  @php
    $relatedService = match ($blogArticle->category_slug) {
        'commerce' => ['ecommerce-development', 'Explore ecommerce development'],
        'marketing' => ['seo-services', 'Explore SEO services'],
        'ai' => ['ai-integration', 'Explore AI integrations'],
        'automation' => ['workflow-automation', 'Explore workflow automation'],
        default => ['website-development', 'Explore website development'],
    };
  @endphp
  <nav class="blog-chips" aria-label="Plan a related project">
    <a href="{{ route('services.show', $relatedService[0]) }}">{{ $relatedService[1] }}</a>
    <a href="{{ route('contact') }}#project-enquiry">Request a project quote</a>
  </nav>
  @endisset
  @foreach($sections as $heading => $items)
    @if(count($items))
    @php
      $showWorkScene = $workSceneKey && !$workSceneRendered;
      if ($showWorkScene) $workSceneRendered = true;
    @endphp
    <section class="section{{ $showWorkScene ? ' pz-work-section' : '' }}">
      @if($showWorkScene)<div class="pz-work-section-copy">@endif
      @if($heading)<h2>{{ $heading }}</h2>@endif
      @if(request()->routeIs('services.show') && $heading === 'Technologies')
        @php $technologies = collect($items)->filter(fn ($item) => is_string($item) && trim($item) !== '')->map(fn ($item) => trim($item))->unique(fn ($item) => \Illuminate\Support\Str::lower($item))->values(); @endphp
        <ul class="pz-technology-list">@foreach($technologies->take(15) as $item)<li>{{ $item }}</li>@endforeach</ul>
        @if($technologies->count() > 15)<details class="pz-more-technology"><summary>View all {{ $technologies->count() }} technologies</summary><ul class="pz-technology-list">@foreach($technologies->slice(15) as $item)<li>{{ $item }}</li>@endforeach</ul></details>@endif
      @else
        <ul class="list{{ request()->routeIs('services.show') && $heading === 'What we can help with' ? ' pz-deliverable-list' : '' }}">@foreach($items as $item)<li>{{ $item }}</li>@endforeach</ul>
      @endif
      @if($showWorkScene)</div>@include('public.partials.work-scene', ['sceneKey'=>$workSceneKey])@endif
    </section>
    @endif
  @endforeach

  @isset($projectWorksheet)
  <section class="section pz-project-worksheet">
    <h2>Project focus</h2>
    <div class="pz-worksheet-facts">
      <dl><dt>Business objective</dt><dd>{{ $projectWorksheet['context']['goal'] }}</dd>
      <dt>Technical scope</dt><dd>{{ $projectWorksheet['topic']['focus'] }}</dd>
      <dt>People to involve</dt><dd>{{ $projectWorksheet['context']['owner'] }}</dd>
      <dt>Inputs to prepare</dt><dd>{{ $projectWorksheet['context']['inputs'] }}</dd>
      <dt>Possible work products</dt><dd>{{ $projectWorksheet['topic']['deliverables'] }}</dd>
      <dt>Expected worksheet output</dt><dd>{{ $projectWorksheet['artifact']['output'] }}</dd></dl>
    </div>
    @if(count($projectWorksheet['editorial']))
      <h2>Practical guidance for this project</h2>
      @foreach($projectWorksheet['editorial'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
    @endif
    <h2>Risk and acceptance considerations</h2>
    <p>{{ $projectWorksheet['context']['constraint'] }} A risk to review for this technical scope is {{ strtolower($projectWorksheet['topic']['risk']) }}.</p>
    <p><strong>Validation:</strong> {{ $projectWorksheet['topic']['tests'] }}</p>
    <p><strong>Business acceptance:</strong> {{ $projectWorksheet['context']['check'] }}</p>
    <div data-project-worksheet>
      <h2>Interactive {{ strtolower($projectWorksheet['artifact']['title']) }}</h2>
      <p>Mark each action when the required evidence is available. Use this as a planning aid, not a certification or guarantee.</p>
      <p data-worksheet-status aria-live="polite">0 of {{ count($projectWorksheet['checks']) }} actions checked</p>
      <progress data-worksheet-progress value="0" max="{{ count($projectWorksheet['checks']) }}" aria-label="Checklist progress"></progress>
      <ul class="pz-worksheet-checks">
      @foreach($projectWorksheet['checks'] as $index=>$check)
        <li><label><input type="checkbox" data-worksheet-check> <span>{{ $check }}</span></label></li>
      @endforeach
      </ul>
      <button type="button" class="button" data-worksheet-print hidden>Print checklist</button>
    </div>
    <p>Need a tailored proposal? <a href="{{ route('contact') }}">Discuss the project with Patrozen</a>.</p>
  </section>
  @endisset
  @if(!empty($serviceDetail))
  <section class="section pz-service-overview{{ $workSceneKey && !$workSceneRendered ? ' pz-work-section' : '' }}">
      <div><h2>Service overview</h2><p>{{ $serviceDetail }}</p><a class="button" href="{{ route('contact') }}">Discuss your project</a></div>
      @if($workSceneKey && !$workSceneRendered)
        @include('public.partials.work-scene', ['sceneKey'=>$workSceneKey])
        @php $workSceneRendered = true; @endphp
      @endif
  </section>
  @endif
  @if($guide)

  <section class="section guide-flow">
    <h2>How the work connects</h2>
    <p class="guide-scenario">{{ $guide['scenario'] }}</p>
    <ol class="process-map">
      @foreach($guide['flow'] as $step)
      <li>
        <h3>{{ $step['name'] }}</h3>
        <p>{{ ucfirst($step['action']) }}.</p>
        <span class="flow-result">Output: {{ $step['output'] }}</span>
      </li>
      @endforeach
    </ol>
  </section>
  <div class="pz-guide-layout pz-guide-full">
  <article class="long-guide" aria-label="{{ $title }} detailed guide">
    @foreach($guide['sections'] as $index => $chapter)
    <section class="guide-section" id="guide-{{ $index }}">
      <h2>{{ $chapter['title'] }}</h2>
      @foreach($chapter['paragraphs'] as $paragraph)
        @if($chapter['title'] === 'Frequently asked questions' && str_contains($paragraph, '?'))
          @php
            [$question, $answer] = explode('?', $paragraph, 2);
          @endphp
          <details class="guide-faq"><summary>{{ $question }}?</summary><p>{{ trim($answer) }}</p></details>
        @else
          <p>{{ $paragraph }}</p>
        @endif
      @endforeach
    </section>
    @endforeach
  </article></div>
  @endif
  @if($contactForm)
  <section class="section contact-layout" id="project-enquiry">
    <aside class="contact-aside"><p class="pz-kicker">Start here</p><h2>Let's discuss your idea.</h2><p>Whether you need a new digital product, improvements to an existing website or help connecting your tools, tell us what matters to your business.</p><h3>What happens next?</h3><ul class="list"><li>We review your requirements.</li><li>We discuss scope, priorities and timeline.</li><li>We prepare a proposal for your review.</li></ul><p><a href="{{ route('services.index') }}">Explore our services</a> · <a href="{{ route('faq') }}">Read FAQs</a></p></aside>
    @include('public.partials.project-enquiry', ['quoteTitle'=>'Send us your requirements'])
  </section>
  @endif
  @if(count($links))
  <section class="section">
    <h2>{{ request()->routeIs('services.index') ? 'Explore our services' : 'Explore further' }}</h2>
    @if(request()->routeIs('services.index'))<div class="pz-filter" data-pz-filter="service-directory" hidden aria-label="Filter services"><button type="button" data-value="all" aria-pressed="true">All</button>@foreach(['development'=>'Development','commerce'=>'Ecommerce','automation'=>'Automation & AI','marketing'=>'Marketing'] as $group=>$label)<button type="button" data-value="{{ $group }}" aria-pressed="false">{{ $label }}</button>@endforeach</div>@endif
    <div class="link-list pz-directory" id="service-directory">
    @foreach($links as $link)
      <article data-pz-category="{{ $link['group'] ?? 'other' }}">
        <h3><a href="{{ $link['url'] }}">{{ $link['title'] }}</a></h3>
        @if(!empty($link['description']))<p>{{ str_replace(['Wordpress','Woocommerce'], ['WordPress','WooCommerce'], request()->routeIs('services.show','services.index') ? \Illuminate\Support\Str::limit($link['description'], 170, '…') : $link['description']) }}</p>@endif
        @if(!empty($link['price']))<p class="price">From {{ $link['price'] }}</p>@endif
      </article>
    @endforeach
    </div>
  </section>
  @endif
  <section class="final-cta{{ $workSceneKey && !$workSceneRendered ? ' pz-work-section' : '' }}">
    @if($workSceneKey && !$workSceneRendered)
      @include('public.partials.work-scene', ['sceneKey'=>$workSceneKey])
      @php $workSceneRendered = true; @endphp
    @endif
    <div>
    <h2>Have a project in mind?</h2>
    <a class="button" href="{{ route('contact') }}">Talk to Patrozen</a>
  </div></section>
</main>
<footer class="wrap footer">
  <div><a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo.svg') }}" alt="Patrozen" width="620" height="121" loading="lazy"></a><p>Technology for ambitious businesses.</p><address class="pz-footer-contact"><a href="mailto:{{ config('patrozen.email', 'info@patrozen.com') }}">{{ config('patrozen.email', 'info@patrozen.com') }}</a><a href="tel:+917903185457">+91 79031 85457</a></address><span>© {{ now()->year }} Patrozen</span>@include('public.partials.social-links')</div>
  <nav aria-label="Footer"><a href="{{ route('portfolio') }}">Project examples</a><a href="{{ route('blog.index') }}">Blog</a><a href="{{ route('about') }}">About</a><a href="{{ route('services.index') }}">Services</a><a href="{{ route('pricing') }}">Pricing</a><a href="{{ route('faq') }}">FAQs</a><a href="{{ route('contact') }}">Contact</a><a href="{{ route('sitemap') }}">Sitemap</a><a href="{{ route('privacy') }}">Privacy</a><a href="{{ route('terms') }}">Terms</a><a href="{{ route('cookies') }}">Cookies</a><a href="{{ route('refund') }}">Refunds</a><a href="{{ route('delivery') }}">Delivery</a><a href="{{ route('payment') }}">Payments</a></nav>
</footer>
@include('public.partials.engagement')
<script defer src="{{ asset('js/public-navigation.js') }}?v=8"></script>
<script defer src="{{ asset('js/public-engagement.js') }}?v=2"></script>
<script defer src="{{ asset('vendor/aos/aos.js') }}?v=2.3.4"></script>
<script defer src="{{ asset('js/agency-public.js') }}?v=20261221-1"></script>
<script defer src="{{ asset('js/agency-motion.js') }}?v=7"></script>
@isset($projectWorksheet)<script defer src="{{ asset('js/project-worksheet.js') }}?v=1"></script>@endisset
<script defer src="{{ asset('js/pz-3d.js') }}?v=1"></script>
</body>
</html>
