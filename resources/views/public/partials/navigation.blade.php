@php
    $pzMenuIcons = [
        'home'=>'M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z',
        'services'=>'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'collaboration'=>'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M22 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75',
        'company'=>'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M12 11v5 M12 7h.01',
        'resources'=>'M4 3h16v18H4z M8 8h8 M8 12h8 M8 16h5',
        'industries'=>'M3 21V10l7 4V8l7 4V3h4v18z M7 17h.01 M12 17h.01 M17 17h.01',
        'work'=>'M3 7h18v13H3z M8 7V4h8v3 M3 12h18 M10 12v2h4v-2',
        'pricing'=>'M3 3h8l10 10-8 8L3 11z M7.5 7.5h.01',
        'contact'=>'M3 5h18v14H3z M3 6l9 7 9-7',
    ];
    $pzNavigation = [
        'services' => [
            'label' => 'Services', 'route' => 'services.index', 'active' => ['services.*','service-categories.*'],
            'heading' => 'Services & solutions', 'intro' => 'Explore technology, commerce, automation and digital growth.',
            'groups' => [
                ['title'=>'Web & software','image'=>'core-website-development','route'=>'service-categories.show','param'=>'development','links'=>[
                    ['Website development','services.show','website-development'],['Mobile app development','services.show','mobile-app-development'],['WordPress development','services.show','wordpress-development'],['Laravel development','services.show','laravel-development'],['Custom software development','services.show','custom-software-development']]],
                ['title'=>'Ecommerce','image'=>'core-shopify-development','route'=>'service-categories.show','param'=>'commerce','links'=>[
                    ['Shopify development','services.show','shopify-development'],['Ecommerce development','services.show','ecommerce-development'],['Ecommerce SEO','services.show','ecommerce-seo']]],
                ['title'=>'Automation & AI','image'=>'core-crm-solutions','route'=>'service-categories.show','param'=>'automation','links'=>[
                    ['CRM solutions','services.show','crm-solutions'],['Workflow automation','services.show','workflow-automation'],['AI integration','services.show','ai-integration'],['Project management','services.show','project-management-solutions'],['Business operations','services.show','business-operations-management']]],
                ['title'=>'SEO & digital marketing','image'=>'core-seo-services','route'=>'service-categories.show','param'=>'marketing','links'=>[
                    ['SEO services','services.show','seo-services'],['Digital marketing','services.show','digital-marketing'],['Technical SEO','services.show','technical-seo'],['Local SEO','services.show','local-seo'],['Social media marketing','services.show','social-media-marketing']]],
            ],
        ],
        'industries' => [
            'label'=>'Industries','route'=>'industries.index','active'=>['industries.*'],'heading'=>'Built around your industry','intro'=>'Find relevant digital solutions for the way your business operates.',
            'groups'=>[
                ['title'=>'Retail & ecommerce','image'=>'commerce-platforms','route'=>'industries.show','param'=>'retail-ecommerce','links'=>[['Online stores','services.show','ecommerce-development'],['Shopify development','services.show','shopify-development']]],
                ['title'=>'Professional services','image'=>'crm-pipelines','route'=>'industries.show','param'=>'professional-services','links'=>[['CRM solutions','services.show','crm-solutions'],['Workflow automation','services.show','workflow-automation']]],
                ['title'=>'Education & training','image'=>'mobile-product','route'=>'industries.show','param'=>'education','links'=>[['Web development','services.show','website-development'],['Mobile apps','services.show','mobile-app-development']]],
                ['title'=>'Small businesses','image'=>'delivery-models','route'=>'industries.show','param'=>'small-business','links'=>[['Business automation','services.show','workflow-automation'],['Local SEO','services.show','local-seo']]],
            ],
        ],
        'work'=>[
            'label'=>'Our work','route'=>'portfolio','active'=>['portfolio','case-studies.*','testimonials'],'heading'=>'Explore possible project types','intro'=>'Discover example solutions and our delivery approach.',
            'groups'=>[
                ['title'=>'Digital products','image'=>'showcase-development','route'=>'portfolio','links'=>[['Custom web applications','services.show','custom-software-development'],['Sample project briefs','portfolio']]],
                ['title'=>'Commerce experiences','image'=>'showcase-commerce','route'=>'services.show','param'=>'ecommerce-development','links'=>[['Ecommerce solutions','services.show','ecommerce-development'],['Shopify development','services.show','shopify-development']]],
                ['title'=>'Connected workflows','image'=>'showcase-automation','route'=>'services.show','param'=>'crm-solutions','links'=>[['CRM software','services.show','crm-solutions'],['How we work','how-we-work']]],
            ],
        ],
        'resources'=>[
            'label'=>'Resources','route'=>'blog.index','active'=>['blog.*','faq','project-guides.*'],'heading'=>'Ideas, guidance and answers','intro'=>'Practical resources for planning your next digital project.',
            'groups'=>[
                ['title'=>'Development insights','image'=>'insight-website-launch-checklist','route'=>'blog.index','links'=>[['Website launch checklist','blog.show','website-launch-checklist'],['Map your business workflow','blog.show','map-your-workflow']]],
                ['title'=>'Digital growth','image'=>'insight-seo-audit-priorities','route'=>'blog.index','links'=>[['SEO audit priorities','blog.show','seo-audit-priorities'],['All articles','blog.index'],['Project planning guides','project-guides.index']]],
                ['title'=>'Plan your project','image'=>'handover','route'=>'pricing','links'=>[['Pricing & plans','pricing'],['Frequently asked questions','faq'],['Contact our team','contact']]],
            ],
        ],
        'company'=>[
            'label'=>'Company','route'=>'about','active'=>['about','team.*','careers','how-we-work'],'heading'=>'Get to know Patrozen','intro'=>'Learn about our approach, services and opportunities.',
            'groups'=>[
                ['title'=>'About Patrozen','image'=>'team','route'=>'about','links'=>[['About us','about'],['Our team','team.index'],['Careers','careers']]],
                ['title'=>'Working together','image'=>'office','route'=>'how-we-work','links'=>[['Our delivery process','how-we-work'],['Contact us','contact'],['Client workspace','login']]],
            ],
        ],
    ];
    $pzNavigation['collaboration'] = [
        'label'=>'Collaboration','route'=>'contact','active'=>['how-we-work'],'heading'=>'Start a project','intro'=>'',
        'groups'=>[
            ['title'=>'Start together','route'=>'contact','links'=>[['Start a project','contact'],['Request a consultation','contact'],['Discuss a budget','pricing'],['Our process','how-we-work']]],
            ['title'=>'Work with us','route'=>'portfolio','links'=>[['Project examples','portfolio'],['Planning guides','project-guides.index'],['Meet our team','team.index'],['Partnership enquiry','contact']]],
        ],
    ];
    $pzNavigation['company']['label'] = 'About Us';
    $pzNavigation['resources']['label'] = 'Blogs';
    $pzNavigation['work']['label'] = 'Project examples';
    $pzServiceDescriptions = [
        'website-development'=>'Business websites & marketing sites','mobile-app-development'=>'iOS, Android & cross-platform apps','wordpress-development'=>'Flexible content management','laravel-development'=>'Custom web apps & APIs','custom-software-development'=>'Business tools & SaaS platforms',
        'shopify-development'=>'Store setup & custom themes','ecommerce-development'=>'Online stores & checkout experiences','ecommerce-seo'=>'Product visibility & organic traffic',
        'crm-solutions'=>'Connected sales & client data','workflow-automation'=>'Streamline repetitive tasks','ai-integration'=>'AI assistants & integrations','project-management-solutions'=>'Teams, projects & tasks','business-operations-management'=>'Connected business processes',
        'seo-services'=>'Organic search growth','digital-marketing'=>'Digital campaigns & strategy','technical-seo'=>'Site speed & crawlability','local-seo'=>'Local search visibility','social-media-marketing'=>'Social content & engagement',
    ];
    $pzNavigation = collect(['services','collaboration','company','resources','industries','work'])->mapWithKeys(fn ($key) => [$key => $pzNavigation[$key]])->all();
    $pzSearchLinks = collect($pzNavigation)->flatMap(fn ($entry) => collect($entry['groups'])->flatMap(fn ($group) => $group['links']))
        ->concat([['Home','home'],['All services','services.index'],['Pricing','pricing'],['Contact','contact'],['Blog','blog.index']])
        ->unique(fn ($item) => $item[1].':'.($item[2] ?? ''))->sortBy(fn ($item) => $item[0])->values();
@endphp
<header class="pz-global-header" id="patrozen-navigation" data-pz-navigation>
    <div class="pz-nav-width pz-nav-shell">
        <a class="pz-nav-brand" href="{{ route('home') }}" aria-label="Patrozen home"><img src="{{ asset('images/patrozen-logo.svg') }}" alt="Patrozen" width="620" height="121"></a>
        <button type="button" class="pz-nav-toggle" data-pz-nav-toggle aria-haspopup="dialog" aria-controls="primary-navigation" aria-expanded="false" aria-label="Open menu"><span></span><span></span><span></span></button>
        <nav class="pz-main-nav" id="primary-navigation" aria-label="Primary navigation">
            <a class="pz-nav-link{{ request()->routeIs('home') ? ' is-current' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif><svg class="pz-nav-item-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $pzMenuIcons['home'] }}"/></svg><span>Home</span></a>
            @foreach($pzNavigation as $navKey=>$navEntry)
                <details class="pz-nav-group{{ request()->routeIs(...$navEntry['active']) ? ' is-current' : '' }}" data-pz-nav-group>
                    <summary aria-controls="pz-nav-{{ $navKey }}"><svg class="pz-nav-item-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $pzMenuIcons[$navKey] }}"/></svg><span>{{ $navEntry['label'] }}</span></summary>
                    <div class="pz-mega{{ $navKey === 'services' ? ' pz-mega-services' : '' }}" id="pz-nav-{{ $navKey }}">
                        <div class="pz-mega-header">
                            <span class="pz-mega-heading">{{ $navEntry['heading'] }}</span>
                            <a class="pz-mega-all" href="{{ route($navEntry['route']) }}">Explore {{ strtolower($navEntry['label']) }} <span aria-hidden="true">→</span></a>
                        </div>
                        <div class="pz-mega-content">
                        <div class="pz-mega-columns pz-mega-columns-{{ count($navEntry['groups']) }}">
                            @foreach($navEntry['groups'] as $navGroup)
                                <section class="pz-mega-category pz-mega-tone-{{ $loop->index % 4 }}">
                                    <a class="pz-mega-category-link" href="{{ route($navGroup['route'], isset($navGroup['param']) ? [$navGroup['param']] : []) }}">
                                        <span class="pz-mega-category-icon" aria-hidden="true">{{ ['⌘','◇','✳','↗'][$loop->index % 4] }}</span>
                                        <span class="pz-mega-category-title">{{ $navGroup['title'] }}</span>
                                    </a>
                                    <ul>
                                        @foreach($navGroup['links'] as $navItem)
                                            <li><a href="{{ route($navItem[1], isset($navItem[2]) ? [$navItem[2]] : []) }}" @if(request()->routeIs($navItem[1]) && (!isset($navItem[2]) || request()->route('slug') === $navItem[2])) aria-current="page" @endif><span>{{ $navItem[0] }}</span>@if($navKey === 'services' && isset($pzServiceDescriptions[$navItem[2] ?? '']))<small>{{ $pzServiceDescriptions[$navItem[2]] }}</small>@endif</a></li>
                                        @endforeach
                                    </ul>
                                </section>
                            @endforeach
                        </div>
                        @if($navKey === 'services')
                            <aside class="pz-mega-project">
                                <div class="pz-mega-project-art" aria-hidden="true"><span></span><span></span><span></span></div>
                                <h3>Ready to build?</h3>
                                <p>Tell us what you need. We'll help plan the right solution.</p>
                                <a class="pz-mega-project-button" href="{{ route('contact') }}">Start a project <span aria-hidden="true">→</span></a>
                                <a class="pz-mega-consult" href="{{ route('contact') }}">Request a consultation</a>
                            </aside>
                        @endif
                        </div>
                        @if($navKey === 'services')
                            <div class="pz-mega-footer"><a href="{{ route('how-we-work') }}">How we work</a><a href="{{ route('pricing') }}">Explore pricing</a><a href="{{ route('login') }}">Client workspace</a></div>
                        @endif
                    </div>
                </details>
            @endforeach
            <a class="pz-nav-link{{ request()->routeIs('pricing') ? ' is-current' : '' }}" href="{{ route('pricing') }}" @if(request()->routeIs('pricing')) aria-current="page" @endif><svg class="pz-nav-item-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $pzMenuIcons['pricing'] }}"/></svg><span>Pricing</span></a>
            <a class="pz-nav-link{{ request()->routeIs('contact') ? ' is-current' : '' }}" href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif><svg class="pz-nav-item-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $pzMenuIcons['contact'] }}"/></svg><span>Contact</span></a>
            <div class="pz-mobile-nav-actions">
                @auth <a class="pz-nav-start" href="{{ route('dashboard') }}">Dashboard</a> @else <a href="{{ route('login') }}">Sign in</a><a class="pz-nav-start" href="{{ route('register') }}">Get started</a> @endauth
            </div>
        </nav>
        <div class="pz-nav-actions">
            <details class="pz-nav-search" data-pz-nav-search>
                <summary aria-label="Search Patrozen" aria-controls="pz-navigation-search"><span class="pz-nav-search-icon" aria-hidden="true"></span></summary>
                <div class="pz-nav-search-panel" id="pz-navigation-search">
                    <label for="pz-navigation-query">Search services and pages</label>
                    <input id="pz-navigation-query" type="search" placeholder="Search…" autocomplete="off" data-pz-nav-query>
                    <ul data-pz-nav-results>
                        @foreach($pzSearchLinks as $searchItem)
                            <li><a href="{{ route($searchItem[1], isset($searchItem[2]) ? [$searchItem[2]] : []) }}">{{ $searchItem[0] }}</a></li>
                        @endforeach
                    </ul>
                    <p data-pz-nav-empty hidden>No matching pages.</p>
                </div>
            </details>
            @auth <a class="pz-nav-start" href="{{ route('dashboard') }}">Dashboard <span aria-hidden="true">→</span></a> @else <a class="pz-nav-login" href="{{ route('login') }}">Sign in</a><a class="pz-nav-start" href="{{ route('register') }}">Get started <span aria-hidden="true">→</span></a> @endauth
        </div>
    </div>
    <dialog class="pz-mobile-drawer" id="pz-mobile-drawer" data-pz-nav-drawer aria-labelledby="pz-drawer-title">
        <div class="pz-drawer-heading">
            <a href="{{ route('home') }}" class="pz-drawer-brand" aria-label="Patrozen home"><img src="{{ asset('images/patrozen-logo.svg') }}" width="620" height="121" alt="Patrozen"></a>
            <span id="pz-drawer-title" class="sr-only">Navigation</span>
            <button class="pz-drawer-close" type="button" data-pz-drawer-close aria-label="Close menu" autofocus><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </div>
        <div class="pz-drawer-content" data-pz-drawer-content></div>
    </dialog>
</header>
