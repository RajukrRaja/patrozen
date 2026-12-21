<!doctype html>
<html lang="en" data-theme="dark">
<head>
<script>document.documentElement.classList.add('pz-js');window.addEventListener('load',function(){if(!document.querySelector('.pz-nav-enhanced'))document.documentElement.classList.remove('pz-js');if(!document.documentElement.classList.contains('pz-interactive-ready'))document.documentElement.classList.remove('pz-js')},{once:true});</script>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#080912">
<title>Patrozen | Web Development, Ecommerce &amp; AI Automation</title>
<meta name="description" content="Build a website or online store with Patrozen. Connect enquiries to your CRM, automate follow-ups and compare project plans for businesses in India.">
<meta name="robots" content="index,follow,max-image-preview:large">
<link rel="canonical" href="{{ route('home') }}">
<link rel="icon" type="image/png" href="{{ asset('apple-touch-icon.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Patrozen">
<meta property="og:title" content="Patrozen | Web Development, Ecommerce &amp; AI Automation">
<meta property="og:description" content="Build a website or online store with Patrozen. Connect enquiries to your CRM, automate follow-ups and compare project plans for businesses in India.">
<meta property="og:url" content="{{ route('home') }}">
<meta property="og:image" content="{{ asset('images/seo/automation.webp') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Patrozen | Web Development, Ecommerce &amp; AI Automation">
<meta name="twitter:description" content="Build a website or online store with Patrozen. Connect enquiries to your CRM, automate follow-ups and compare project plans for businesses in India.">
<meta name="twitter:image" content="{{ asset('images/seo/automation.webp') }}">
<script type="application/ld+json">
{!! json_encode(['@'.'context' => 'https://schema.org', '@type' => 'ProfessionalService', 'name' => 'Patrozen', 'url' => route('home'), 'logo' => asset('images/patrozen-logo-light.svg'), 'description' => 'Website development company in Noida, India offering website and software development, ecommerce, CRM, workflow automation, AI integrations and digital marketing services.', 'email' => config('patrozen.email'), 'sameAs' => config('patrozen.same_as', []), 'areaServed' => [['@type'=>'City','name'=>'Noida'],['@type'=>'AdministrativeArea','name'=>'Delhi NCR'],['@type'=>'Country','name'=>'India']]], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}
</script>
<script type="application/ld+json">{!! json_encode(['@'.'context'=>'https://schema.org','@type'=>'WebSite','name'=>'Patrozen','url'=>route('home')], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
<link rel="stylesheet" href="{{ asset('css/homepage.css') }}?v=5">
@php
    $offerings = [
        ['name'=>'Web & software development','verb'=>'Build','description'=>'Launch a website, mobile app or custom system that makes doing business simpler.','image'=>'development','alt'=>'Illustrative software design workspace','links'=>['website-development'=>'Website development','mobile-app-development'=>'Mobile apps','wordpress-development'=>'WordPress','laravel-development'=>'Laravel development','custom-software-development'=>'Custom software']],
        ['name'=>'Ecommerce development','verb'=>'Sell','description'=>'Create a store that is easy to shop, manage and grow, from product discovery to checkout.','image'=>'commerce','alt'=>'Illustrative online storefront and product workspace','links'=>['shopify-development'=>'Shopify development','ecommerce-development'=>'Ecommerce development','ecommerce-seo'=>'Ecommerce SEO']],
        ['name'=>'Business systems & automation','verb'=>'Streamline','description'=>'Connect people, processes and tools with practical AI and automation built for your workflow.','image'=>'automation','alt'=>'Illustrative team mapping a business workflow','links'=>['workflow-automation'=>'Workflow automation','ai-integration'=>'AI integration','crm-solutions'=>'CRM solutions','project-management-solutions'=>'Project management','business-operations-management'=>'Business operations']],
        ['name'=>'SEO & digital marketing','verb'=>'Grow','description'=>'Reach customers who are looking for your services with sound strategy, useful content and measurable improvements.','image'=>'marketing','alt'=>'Illustrative digital marketing analysis workspace','links'=>['seo-services'=>'SEO services','digital-marketing'=>'Digital marketing','technical-seo'=>'Technical SEO','social-media-marketing'=>'Social media marketing','local-seo'=>'Local SEO']],
    ];
    $serviceList = collect($services ?? []);
    $servicesByName = $serviceList->keyBy('name');
    $servicesWithPricing = $serviceList->filter(fn ($service) => $service->starting_price !== null || $service->pricingPlans->isNotEmpty());
    $leadOptions = collect(['Website Development','Mobile App Development','Shopify Development','WordPress Development','Laravel Development','SEO & Digital Marketing','Business Operations','Workflow Automation','AI Integration','Other'])->merge($serviceList->pluck('name'))->unique()->values();
    $faqs = [
        ['What services does Patrozen offer?', 'Website and app development, Shopify and WordPress, custom Laravel software, CRM, workflow automation, AI integrations, SEO and digital marketing. We help you choose the approach that fits your needs.'],
        ['How much will my project cost?', 'Costs depend on the deliverables, integrations, content, deployment and support you need. Available published plans are shown on this page; we confirm the final scope and quote in writing before starting.'],
        ['Can you improve an existing website or system?', 'Yes. We can review your current website or business workflow, identify issues and recommend focused changes rather than replacing everything.'],
        ['How does a new project start?', 'Share what you want to achieve and any existing tools or constraints. We discuss requirements, agree a scope and delivery plan, then build, test and hand over the work.'],
        ['Which platform should I choose for an online store?', 'Shopify can suit a managed storefront, while WordPress or a custom application may suit specialized requirements. We review your catalog, checkout and integrations before recommending a platform.'],
        ['Do you provide custom Laravel and CRM development?', 'We can discuss Laravel applications, role-based portals, CRM workflows, API integrations and data migration requirements as part of a custom software scope.'],
        ['What is included in technical SEO?', 'The scope can include crawl and indexing review, page titles, canonical links, XML sitemap checks, redirects and page experience. No specific search ranking is guaranteed.'],
        ['Can you integrate AI and automation into existing systems?', 'We review the use case, authorized data, integration options and human review requirements before selecting the right approach.'],
    ];
@endphp
@php
    $googleAnalyticsId = trim((string) config('services.google_analytics.measurement_id'));
    $googleAdsId = trim((string) config('services.google_ads.conversion_id'));
    $googleAdsConversionLabel = trim((string) config('services.google_ads.conversion_label'));
    $googleTagId = $googleAnalyticsId ?: $googleAdsId;
@endphp
@include('public.partials.measurement')

<link rel="stylesheet" href="{{ asset('vendor/aos/aos.css') }}?v=2.3.4" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{ asset('css/agency-public.css') }}?v=20261220-20">
<link rel="stylesheet" href="{{ asset('css/aos-presets.css') }}?v=3" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{ asset('css/patrozen-navigation.css') }}?v=13">
<link rel="stylesheet" href="{{ asset('css/chat-widget.css') }}?v=1">
@php $faqSchema=['@'.'context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>collect($faqs)->map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]])->all()]; @endphp
<script type="application/ld+json">{!! json_encode($faqSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
<link rel="stylesheet" href="{{ asset('css/public-engagement.css') }}?v=1">
@include('public.partials.motion-assets')
<link rel="stylesheet" href="{{ asset('css/public-responsive.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/pz-3d.css') }}?v=1" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{ asset('css/pz-ui-fixes.css') }}?v=3">
</head>
<body class="patrozen-public pz-home">
<a class="skip-link" href="#main">Skip to content</a>
<button type="button" class="pz-motion-accessible" data-pz-motion-toggle hidden aria-pressed="false">Pause animations</button>
@include('public.partials.navigation')
<main id="main">
  <section class="pz-hero pz-hero-clean pz-hero-reference" id="top" aria-labelledby="pz-hero-title">
   <div class="shell pz-hero-reference-layout">
    <div class="pz-hero-reference-visual">
     @if(config('patrozen-motion.enabled'))
        <script type="application/json" data-pz-hero-rotation>{!! json_encode(collect(config('patrozen-motion.hero_rotation', []))->map(fn ($item) => ['key'=>$item['key'],'poster'=>asset($item['poster']).'?v=3','gif'=>asset($item['gif']).'?v=3','alt'=>$item['alt']])->all(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
     @endif
     <canvas class="pz-hero-space" data-pz-hero-space aria-hidden="true"></canvas>
     <div class="pz-hero-particle-field"><canvas data-pz-hero-particles aria-hidden="true"></canvas></div>
     @include('public.partials.motion-image', ['motionName' => 'home', 'motionClass' => 'pz-hero-support-image', 'motionAlt' => 'Illustration of an entrepreneur launching a digital business', 'motionPriority' => true, 'motionFallback' => asset('images/agency/hero-support.webp'), 'motionFallbackWidth' => 900, 'motionFallbackHeight' => 850])
     @include('public.partials.motion-toggle')
    </div>
    <div class="pz-hero-reference-copy">
    <h1 id="pz-hero-title">
     <span class="pz-hero-reference-label">Web development, ecommerce &amp; AI automation</span>
     Your business,<br>
     <span class="pz-hero-reference-line">finally <span class="pz-hero-type-stage"><span class="pz-hero-type-size" aria-hidden="true">ready to grow.</span><span class="pz-hero-type" aria-hidden="true" data-pz-hero-words="in sync.|in focus.|in motion.|ready to grow.">in sync.<span class="pz-hero-cursor"></span></span><span class="sr-only">in sync.</span></span></span>
    </h1>
    <p class="pz-hero-reference-sub">Build a website or store that captures enquiries, sends them to your team and keeps follow-ups on track. Serving businesses in Noida and across India.</p>
    <div class="pz-hero-clean-actions">
     <a href="{{ route('contact') }}" class="btn btn-primary" data-open-lead data-lead-purpose="Website Development">Discuss your project <span aria-hidden="true">↗</span></a>
     <a href="{{ route('services.index') }}" class="btn btn-outline">Explore services</a>
     <a href="#pricing" class="pz-hero-start">Estimate project cost</a>
    </div>
    </div>

   </div>
   <div class="shell pz-hero-services">
    <ul class="pz-hero-clean-points" aria-label="Explore Patrozen services">
      <li><a href="{{ route('services.show','website-development') }}">Website development</a></li>
      <li><a href="{{ route('services.show','mobile-app-development') }}">Mobile apps</a></li>
      <li><a href="{{ route('services.show','shopify-development') }}">Shopify stores</a></li>
      <li><a href="{{ route('services.show','seo-services') }}">SEO &amp; marketing</a></li>
      <li><a href="{{ route('noida') }}">Patrozen in Noida</a></li>
    </ul>
   </div>
  </section>
  @include('public.partials.engagement-strip')
  <section class="shell pz-discovery" id="solution-finder"><div class="pz-scene-layout" data-pz-scene-region><div class="pz-scene-content">
 <div class="pz-center"><h2>Explore <em>our development services</em></h2><p>Choose a capability to discover the right solution.</p></div>
 <div class="pz-filter" data-pz-filter="solution-panels" hidden aria-label="Development service categories">@foreach($offerings as $offering)<button type="button" data-value="{{ $offering['image'] }}" aria-pressed="false"><span aria-hidden="true">{{ ['development'=>'⌘','commerce'=>'◈','automation'=>'✦','marketing'=>'◎'][$offering['image']] }}</span>{{ ['development'=>'Web & apps','commerce'=>'Ecommerce','automation'=>'Automation & AI','marketing'=>'Digital marketing'][$offering['image']] }}</button>@endforeach</div>
 <div id="solution-panels">@foreach($offerings as $offering)<article class="pz-service-panel" data-pz-category="{{ $offering['image'] }}"><div><h3>{{ $offering['name'] }}</h3><p>{{ $offering['description'] }}</p><a class="text-link" href="{{ route('service-categories.show',$offering['image']) }}">{{ $offering['name'] }} category</a></div><div class="pz-choices">@foreach($offering['links'] as $slug=>$label)<a href="{{ route('services.show',$slug) }}">{{ $label }}</a>@endforeach</div></article>@endforeach</div>
 </div>@include('public.partials.work-scene', ['sceneKey'=>'section-service-explorer'])</div></section>
 @include('public.partials.home-expansion',['expansionPart'=>'discover'])
 <section class="pz-quote" id="project-quote"><div class="shell pz-quote-grid" data-pz-scene-region>
 <div data-pz-scene-region><div class="pz-quote-scene"><div><p class="pz-kicker">Start a conversation</p><h2>Tell us what your business needs.</h2><p>Share a brief and receive a proposal based on your requirements, not a one-size-fits-all package.</p></div>@include('public.partials.work-scene', ['sceneKey'=>'section-business-enquiry'])</div><div class="pz-quote-benefits"><div><strong>Website &amp; app projects</strong><p>New builds, redesigns and integrations.</p></div><div><strong>Automation &amp; AI</strong><p>Reduce repetitive work and connect your systems.</p></div><div><strong>Ecommerce</strong><p>Launch or improve your online store.</p></div><div><strong>Search &amp; marketing</strong><p>Improve discovery and digital engagement.</p></div></div><a class="text-link" href="{{ route('how-we-work') }}">See our delivery process</a></div>
 @include('public.partials.project-enquiry', ['quoteTitle'=>'Get your project quotation'])
 </div></section><section class="pz-tech pz-motion-scene"><div class="shell"><h2>Technologies we build with</h2><p>Modern tools, chosen around the work.</p>
<div class="pz-marquee" data-pz-marquee><div class="pz-marquee-track">
 @for($copy=0;$copy<2;$copy++)
 <div class="pz-marquee-group" @if($copy) aria-hidden="true" @endif>
 @foreach(['laravel'=>'Laravel','react'=>'React','nodejs'=>'Node.js','wordpress'=>'WordPress','shopify'=>'Shopify','php'=>'PHP','mysql'=>'MySQL','javascript'=>'JavaScript'] as $key=>$label)
 <div class="pz-logo-tile"><svg viewBox="0 0 128 128" aria-hidden="true"><use href="{{ asset('images/technology-marks.svg') }}#tech-{{ $key }}"></use></svg><span class="pz-tech-name">{{ $label }}</span></div>
 @endforeach
 </div>
 @endfor
</div></div>
</div></section><section class="shell section" id="services">
    <div class="pz-center"><h2>Our <em>core services</em></h2><p>Development, automation and digital growth — all in one place.</p></div>
    <div class="pz-service-editorial">
      @foreach([
        ['website-development','Website development','development','Custom, responsive websites built for your customers.','Web'],
        ['shopify-development','Shopify development','commerce','Flexible online stores, product pages and checkout experiences.','Commerce'],
        ['mobile-app-development','App development','development','Mobile applications and connected business experiences.','Mobile'],
        ['crm-solutions','CRM & business systems','automation','Manage enquiries, customer relationships and day-to-day workflows.','Business'],
        ['ai-integration','AI & automation','automation','Connect tools and automate repetitive processes.','AI'],
        ['seo-services','SEO and digital marketing services','marketing','Improve search visibility and reach relevant customers.','Growth']
      ] as $serviceEntry)
      <article class="pz-service-row">
        <figure class="pz-service-row-image">@include('public.partials.motion-image', ['motionName' => $serviceEntry[0], 'motionAlt' => 'Illustration of '.$serviceEntry[1], 'motionFallback' => asset('images/agency/core-'.$serviceEntry[0].'.webp')])</figure>
        <div class="pz-service-row-copy"><p class="pz-kicker">{{ $serviceEntry[4] }}</p><h3><a href="{{ route('services.show',$serviceEntry[0]) }}">{{ $serviceEntry[1] }}</a></h3><p>{{ $serviceEntry[3] }}</p></div>
        <a class="pz-service-row-link" href="{{ route('services.show',$serviceEntry[0]) }}">Explore {{ strtolower($serviceEntry[1]) }}</a>
      </article>
      @endforeach
    </div>
    <div class="pz-section-action"><a class="btn btn-outline" href="{{ route('services.index') }}">View every service</a></div>
  </section>

  @include('public.partials.home-expansion',['expansionPart'=>'build'])
 <section class="pz-feature pz-motion-scene" id="solution-showcase"><div class="shell">
 <div class="pz-center"><h2>See what <em>we can build together</em></h2><p>Explore three solution paths based on your business needs.</p></div>
 <div class="pz-showcase-nav pz-filter" data-pz-filter="showcase-panels" hidden aria-label="Explore project types">
 <button type="button" data-value="commerce" aria-pressed="false">Commerce experiences</button><button type="button" data-value="automation" aria-pressed="false">Connected workflows</button><button type="button" data-value="development" aria-pressed="false">Custom applications</button>
 </div>
 <div id="showcase-panels" class="pz-showcase-panels">
 @foreach([
 ['commerce','ecommerce-development','An online store built around your customers.','Product discovery, checkout and order workflows.',['Catalog','Checkout','Orders']],
 ['automation','crm-solutions','Your business, connected.','Lead capture, customer records and reporting in one connected workflow.',['Enquiry','CRM','Reporting']],
 ['development','custom-software-development','Software built for your exact process.','Purpose-built workflows, portals and integrations.',['Plan','Build','Launch']]
 ] as $demo)
 <article class="pz-showcase-panel" data-pz-category="{{ $demo[0] }}"><div class="pz-showcase-copy"><h3>{{ $demo[2] }}</h3><p>{{ $demo[3] }}</p><div class="pz-workflow" aria-label="Example workflow">@foreach($demo[4] as $step)<span>{{ $step }}</span>@endforeach</div><svg class="pz-workflow-path" viewBox="0 0 240 30" aria-hidden="true"><path data-pz-path d="M 5 15 C 55 15 65 4 120 15 S 185 26 235 15" fill="none" stroke="#65b7ff" stroke-width="2"/><circle data-pz-path-dot cx="5" cy="15" r="4" fill="#ff914d"/></svg><a class="btn btn-primary" href="{{ route('services.show',$demo[1]) }}">Explore {{ ['commerce'=>'online store development','automation'=>'CRM workflows','development'=>'custom software'][$demo[0]] }}</a></div><figure class="pz-showcase-picture" data-pz-tilt>@include('public.partials.motion-image', ['motionName' => ['commerce'=>'commerce','automation'=>'project-management-solutions','development'=>'custom-software-development'][$demo[0]], 'motionAlt' => 'Illustrative workspace for '.$demo[0].' projects', 'motionFallback' => asset('images/agency/showcase-'.$demo[0].'.webp')])<figcaption>Illustrative project concept</figcaption></figure></article>
 @endforeach
 </div><a class="text-link pz-showcase-link" href="{{ route('portfolio') }}">Explore our project types</a></div></section><section class="section approach" id="workflow-map">
    <div class="shell approach-layout">
      <div><p class="eyebrow">How we work</p><h2>Clarity first.<br>Better results next.</h2><p class="section-intro">No need to arrive with a perfect brief. We turn your goals and the things slowing you down into a practical plan.</p><a class="text-link" href="{{ route('how-we-work') }}">Our delivery process</a></div>
      <ol class="process-list">
        <li><span class="step">01</span><div><h3>Understand</h3><p>Define the problem, audience, existing tools and the result that matters.</p></div></li>
        <li><span class="step">02</span><div><h3>Plan &amp; design</h3><p>Agree on scope, user journeys, delivery stages and a written proposal.</p></div></li>
        <li><span class="step">03</span><div><h3>Build &amp; validate</h3><p>Develop the solution, test key workflows and review its usability with you.</p></div></li>
        <li><span class="step">04</span><div><h3>Launch &amp; support</h3><p>Prepare for release, hand over the work and agree on ongoing support.</p></div></li>
      </ol>
    </div>
  </section>

  <section class="pz-workplace pz-expanded-section" id="our-approach"><div class="shell">
 <div class="pz-workplace-grid">
 <div class="pz-workplace-copy"><p class="pz-kicker">How we collaborate</p><h2>Good software begins with people.</h2><p>We approach each engagement as a collaboration: discuss requirements, define a practical scope, then build, test and review the solution together.</p><ul><li>Clear project milestones and deliverables</li><li>Purposeful design and engineering</li><li>Communication throughout delivery</li></ul><a class="btn btn-primary" href="{{ route('contact') }}">Talk through your requirements</a></div>
 <div class="pz-workplace-photos"><figure><img src="{{ asset('images/agency/team.webp') }}" alt="Stock photograph of people collaborating around a desk" width="900" height="600" loading="lazy" decoding="async"></figure><figure><img src="{{ asset('images/agency/office.webp') }}" alt="Stock photograph of a modern office meeting space" width="900" height="675" loading="lazy" decoding="async"></figure></div>
 </div><p class="pz-image-disclosure">Illustrative workplace photography; not photographs of Patrozen personnel or premises.</p></div></section>
  <section class="shell pz-expanded-section pz-motion-gallery" id="project-gallery">
    <div class="section-heading"><div><p class="eyebrow">Digital possibilities</p><h2>Explore what we can build.</h2></div><p>Sample projects show how a store, a website and an automated workflow could fit your business.</p></div>
    <div class="pz-gallery-controls"><button type="button" data-pz-gallery-prev aria-label="Previous project" hidden>Previous</button><button type="button" data-pz-gallery-next aria-label="Next project" hidden>Next</button></div>
    <div class="pz-gallery-viewport" tabindex="0" aria-label="Project gallery"><div class="pz-gallery-track">
    @foreach([['showcase-development','Custom applications','custom-software-development'],['showcase-commerce','Commerce experiences','ecommerce-development'],['showcase-automation','Connected workflows','crm-solutions'],['core-seo-services','Digital visibility','seo-services']] as $galleryItem)
      <article class="pz-gallery-slide"><a href="{{ route('services.show',$galleryItem[2]) }}">@include('public.partials.motion-image', ['motionName' => ['showcase-development'=>'portfolio','showcase-commerce'=>'retail-ecommerce','showcase-automation'=>'project-guides','core-seo-services'=>'marketing'][$galleryItem[0]], 'motionAlt' => 'Illustration of '.$galleryItem[1], 'motionFallback' => asset('images/agency/'.$galleryItem[0].'.webp')])<span class="pz-gallery-title">{{ $galleryItem[1] }}</span></a></article>
    @endforeach
    </div></div>
  </section>
  <section class="shell pz-expanded-section pz-comparison-section" id="workspace-comparison"><div class="pz-expanded-heading"><h2>Explore two collaborative workspaces</h2><p>Drag the slider to compare illustrative workspace photographs.</p></div>
    <div class="pz-image-comparison" data-pz-comparison><img src="{{ asset('images/agency/office.webp') }}" alt="Illustrative office meeting space" width="900" height="600" loading="lazy"><img class="pz-comparison-overlay" src="{{ asset('images/agency/team.webp') }}" alt="Illustrative team collaboration" width="900" height="600" loading="lazy"><div class="pz-comparison-divider" aria-hidden="true"></div></div>
    <label class="pz-comparison-label">Compare workspaces <input type="range" min="0" max="100" value="50" data-pz-compare-range aria-controls="workspace-comparison"></label>
  </section>
  @include('public.partials.home-expansion',['expansionPart'=>'growth'])
 <section class="section pricing" id="pricing"><div class="shell">
    <div class="section-heading"><div><p class="eyebrow">Pricing &amp; plans</p><h2>Clear scope.<br>Transparent pricing.</h2></div><div><p>Choose an available plan or ask us to prepare a quote that fits your actual requirements.</p><a class="text-link" href="{{ route('pricing') }}">Pricing information</a></div></div>
    @if($servicesWithPricing->isNotEmpty())
    @include('public.partials.estimate')
    <div class="pricing-list">
    @foreach($servicesWithPricing as $service)
      <details class="pricing-item">
        <summary><strong>{{ $service->name }}</strong><span class="pricing-from">@php $starting = $service->starting_price ?? $service->pricingPlans->min('price'); @endphp @if($starting !== null)From {{ strtoupper($service->currency ?? 'INR') === 'INR' ? '₹' : strtoupper($service->currency ?? 'INR').' ' }}{{ number_format((float) $starting, 0) }}@else Request pricing @endif</span><span class="plus" aria-hidden="true"></span></summary>
        <div class="pricing-body">
          @if($service->pricingPlans->isNotEmpty())
          <div class="plan-grid">
          @foreach($service->pricingPlans as $plan)
          <article class="plan"><h3>{{ $service->name }} — {{ $plan->name }}</h3>
          <strong class="plan-price">{{ strtoupper($plan->currency ?? $service->currency ?? 'INR') === 'INR' ? '₹' : strtoupper($plan->currency ?? $service->currency ?? 'INR').' ' }}{{ number_format((float) $plan->price, 0) }}</strong>
          <p>{{ \Illuminate\Support\Str::headline($plan->billing_type ?? 'one-time') }}</p>
          <p>Delivery: {{ $plan->delivery_days ? $plan->delivery_days . ' days estimated' : 'To be agreed' }}<br>Revisions: {{ $plan->unlimited_revisions ? 'Unlimited' : ($plan->revision_limit ?? 'To be agreed') }}</p>
          @if($plan->description)<p>{{ $plan->description }}</p>@endif
          @if(is_array($plan->features) && count($plan->features))
            <ul>@foreach($plan->features as $feature)
              @php $featureText = is_array($feature) ? ($feature['name'] ?? $feature['title'] ?? '') : $feature; @endphp
              @if(is_scalar($featureText) && filled($featureText))<li>{{ $featureText }}</li>@endif
            @endforeach</ul>
          @endif
          <a class="btn btn-outline" href="{{ route('contact') }}" data-open-lead data-lead-purpose="{{ $service->name }}">Enquire about {{ $service->name }} {{ $plan->name }}</a></article>
          @endforeach
          </div>
          @else
          <p>Contact us to confirm the deliverables and final quote for {{ $service->name }}.</p>
          @endif
          <a class="text-link" href="{{ route('services.show',$service->slug) }}">View {{ $service->name }} details</a>
        </div>
      </details>
    @endforeach
    </div>
    @else
    <div class="pricing-empty"><p>Tell us what you need to build. We'll clarify the scope, delivery schedule and cost before work begins.</p><a class="btn btn-primary" href="{{ route('contact') }}" data-open-lead>Request a quote</a></div>
    @endif
    @php $otherServices = $serviceList->reject(fn ($s) => $servicesWithPricing->contains('id', $s->id)); @endphp
    @if($otherServices->isNotEmpty())
    <div class="other-services"><h3>More services</h3><div>@foreach($otherServices as $service)<a href="{{ route('services.show',$service->slug) }}">{{ $service->name }}</a>@endforeach</div></div>
    @endif
  </div></section>

  @include('public.partials.home-expansion',['expansionPart'=>'launch'])
 <section class="section shell" id="insights">
    <div class="section-heading"><div><p class="eyebrow">Insights</p><h2>Ideas you can<br>put to work.</h2></div><a class="text-link" href="{{ route('blog.index') }}">Read all articles</a></div>
    <div class="pz-editorial-publications">
      @foreach([['website-launch-checklist','development','Development','A practical website launch checklist'],['map-your-workflow','automation','Automation','How to map your business workflow'],['seo-audit-priorities','marketing','SEO','What to prioritize in an SEO audit']] as $article)
      <article class="pz-publication"><a href="{{ route('blog.show',$article[0]) }}">@include('public.partials.motion-image', ['motionName' => $article[0], 'motionAlt' => 'Illustration for '.$article[3], 'motionFallback' => asset('images/agency/insight-'.$article[0].'.webp')])<div><span>{{ $article[2] }}</span><h3>{{ $article[3] }}</h3><span class="pz-publication-action">Read article</span></div></a></article>
      @endforeach
    </div>
  </section>

  <section class="section faq-section" id="questions"><div class="shell faq-layout">
    <div><p class="eyebrow">Have questions?</p><h2>Let's clear things up.</h2><p class="section-intro">Not sure where to start? Find answers to common questions, or get in touch for a conversation.</p><a class="text-link" href="{{ route('faq') }}">More FAQs</a></div>
    <div class="faq-list">@foreach($faqs as $faq)<details><summary>{{ $faq[0] }}<span class="plus" aria-hidden="true"></span></summary><p>{{ $faq[1] }}</p></details>@endforeach</div>
  </div></section>

  <section class="contact-section shell" id="contact">
    <div class="contact-inner"><div><p class="eyebrow">Your next step</p><h2>Let's make<br>something work.</h2><p>Tell us what you're trying to accomplish. We'll help you decide where to begin.</p></div><div class="contact-actions"><a class="btn btn-primary" href="{{ route('contact') }}" data-open-lead>Discuss your project</a><a class="btn btn-ghost" href="{{ route('contact') }}">Visit contact page</a></div></div>
  </section>
</main>
<footer class="home-footer"><div class="shell">
  <div class="footer-grid">
    <div class="footer-brand"><a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo.svg') }}" alt="Patrozen" width="620" height="121" loading="lazy"></a><p>Technology, automation and digital growth for ambitious businesses.</p><a class="text-link" href="{{ route('contact') }}">Get in touch</a><address class="pz-footer-contact"><a href="mailto:{{ config('patrozen.email', 'info@patrozen.com') }}">{{ config('patrozen.email', 'info@patrozen.com') }}</a><a href="tel:+917903185457">+91 79031 85457</a></address>@include('public.partials.social-links')</div>
    @foreach([
      'Explore services'=>['services.index'=>'All services','service-categories.index'=>'Service categories','industries.index'=>'Industries','pricing'=>'Pricing & plans','how-we-work'=>'How we work'],
      'About Patrozen'=>['about'=>'About us','portfolio'=>'Project examples','how-we-work'=>'How we work','team.index'=>'Our team','project-guides.index'=>'Project guides','careers'=>'Careers'],
      'Resources & account'=>['blog.index'=>'Blog & insights','faq'=>'FAQs','contact'=>'Contact','login'=>'Client login','register'=>'Create account','dashboard'=>'Dashboard'],
    ] as $heading=>$links)
    <div class="footer-column"><h2>{{ $heading }}</h2>@foreach($links as $routeName=>$label)<a href="{{ route($routeName) }}">{{ $label }}</a>@endforeach</div>
    @endforeach
  </div>
  <div class="footer-bottom"><span>© {{ now()->year }} Patrozen. All rights reserved.</span><div>@foreach(['privacy'=>'Privacy','terms'=>'Terms','cookies'=>'Cookies','refund'=>'Refund','delivery'=>'Delivery','payment'=>'Payment','sitemap'=>'Sitemap'] as $routeName=>$label)<a href="{{ route($routeName) }}">{{ $label }}</a>@endforeach</div></div>
</div></footer>

<div class="lead-modal-backdrop" id="leadModalBackdrop" aria-hidden="true">
  <section class="lead-modal" role="dialog" aria-modal="true" aria-labelledby="leadModalTitle">
    <button class="close-button" id="leadModalClose" type="button" aria-label="Close enquiry form">×</button>
    <h2 id="leadModalTitle">Tell us about your project.</h2><p>Leave your details and we'll get in touch to discuss the next steps.</p>
    <form class="lead-form" id="leadCaptureForm" action="{{ route('instant-contact.store') }}" method="POST" data-google-ads="{{ $googleAdsId }}" data-google-ads-label="{{ $googleAdsConversionLabel }}" data-google-analytics="{{ $googleAnalyticsId }}">
      @csrf
      <label for="leadName">Full name <span aria-hidden="true">*</span></label><input id="leadName" name="name" autocomplete="name" maxlength="100" required>
      <label for="leadPhone">Phone number <span aria-hidden="true">*</span></label><input id="leadPhone" name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="20" placeholder="+91" required>
      <label for="leadEmail">Email address</label><input id="leadEmail" name="email" type="email" autocomplete="email" maxlength="150">
      <label for="leadPurpose">Interested in <span aria-hidden="true">*</span></label><select id="leadPurpose" name="service" required><option value="">Select a service</option>@foreach($leadOptions as $option)<option value="{{ $option }}">{{ $option }}</option>@endforeach</select>
      <div id="leadFormSuccess" class="lead-form-success" role="status" aria-live="polite"></div>
      <button class="btn btn-primary" id="leadSubmitButton" type="submit">Request a callback</button>
      <small>We use these details to respond to your enquiry. <a href="{{ route('privacy') }}">Privacy policy</a>.</small>
    </form>
  </section>
</div>
<button class="chat-fab" id="panChatFab" aria-controls="panChatPanel" aria-expanded="false" type="button"><span class="chat-icon" aria-hidden="true"></span> Chat with us</button>
<section class="chat-panel" id="panChatPanel" aria-hidden="true" role="dialog" aria-labelledby="panChatTitle" data-endpoint="{{ route('ai.chat') }}">
  <header class="chat-header">
    <div class="chat-identity">
      <span class="chat-avatar" aria-hidden="true">P</span>
      <div>
        <strong id="panChatTitle">Patrozen AI</strong>
        <small>Your AI project consultant</small>
      </div>
    </div>
    <button class="close-button" id="panChatClose" type="button" aria-label="Close chat">×</button>
  </header>
  <div id="panChatMessages" role="log" aria-live="off" aria-label="Chat conversation">
    <p class="chat-message assistant">Hey! 👋 I’m here to help you plan your next digital project. What are you looking to build or improve?</p>
  </div>
  <div id="panChatStatus" class="sr-only" role="status" aria-live="polite" aria-atomic="true"></div>
  <div class="chat-actions">
    <div id="panChatSuggestions" class="chat-suggestions" role="group" aria-label="Suggested replies" hidden></div>
    <button id="panChatSkip" class="chat-skip" type="button" hidden>Show full reply</button>
    <a class="chat-contact-link" href="{{ route('contact') }}">Contact the team <span aria-hidden="true">↗</span></a>
  </div>
  <form id="panChatForm">
    <label class="sr-only" for="panChatInput">Your message</label>
    <textarea id="panChatInput" rows="2" maxlength="4000" required placeholder="Tell me about your project…"></textarea>
    <button class="btn btn-primary" type="submit" id="panChatSend">Send <span aria-hidden="true">↑</span></button>
  </form>
  <small class="chat-disclaimer">Messages processed by Google Gemini. AI can make mistakes. Don’t share sensitive information.</small>
</section>
@include('public.partials.engagement')
<script defer src="{{ asset('js/public-navigation.js') }}?v=8"></script>
<script defer src="{{ asset('js/public-engagement.js') }}?v=2"></script>
<script defer src="{{ asset('js/patrozen-hero.js') }}?v=3"></script>
@php
    // A stale/missing Vite build must not break the public homepage.
    $heroThreeAsset = null;
    try {
        $heroThreeAsset = \Illuminate\Support\Facades\Vite::asset('resources/js/patrozen-three-hero.js');
    } catch (\Illuminate\Foundation\ViteException $exception) {
        // The existing Canvas 2D hero remains available until the new build is deployed.
    }
@endphp
@if($heroThreeAsset)
<script type="module" src="{{ $heroThreeAsset }}" data-pz-three-module></script>
@endif
<script type="module" src="{{ asset('js/homepage.js') }}?v=3"></script>
<script defer src="{{ asset('js/lead-form.js') }}?v=5"></script>
<script defer src="{{ asset('vendor/aos/aos.js') }}?v=2.3.4"></script>
<script defer src="{{ asset('js/agency-public.js') }}?v=20261221-1"></script>
<script defer src="{{ asset('js/agency-motion.js') }}?v=7"></script>
<script defer src="{{ asset('js/pz-3d.js') }}?v=1"></script>
</body>
</html>
