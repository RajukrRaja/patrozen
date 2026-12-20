@php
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
                ['title'=>'Digital products','image'=>'showcase-development','route'=>'portfolio','links'=>[['Custom web applications','services.show','custom-software-development'],['Case studies','case-studies.index']]],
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
            ['title'=>'Work with us','route'=>'portfolio','links'=>[['Case studies','case-studies.index'],['Our portfolio','portfolio'],['Client feedback','testimonials'],['Meet our team','team.index'],['Partnership enquiry','contact']]],
        ],
    ];
    $pzNavigation['company']['label'] = 'About Us';
    $pzNavigation['resources']['label'] = 'Blogs';
    $pzNavigation['work']['label'] = 'Portfolio';
    $pzNavigation = collect(['services','collaboration','company','resources','industries','work'])->mapWithKeys(fn ($key) => [$key => $pzNavigation[$key]])->all();
@endphp
<header class="pz-global-header" id="patrozen-navigation" data-pz-navigation>
    <div class="pz-nav-width pz-nav-shell">
        <a class="pz-nav-brand" href="{{ route('home') }}" aria-label="Patrozen home"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="620" height="121"></a>
        <button type="button" class="pz-nav-toggle" data-pz-nav-toggle aria-controls="primary-navigation" aria-expanded="false" aria-label="Open menu"><span></span><span></span><span></span></button>
        <nav class="pz-main-nav" id="primary-navigation" aria-label="Primary navigation">
            <a class="pz-nav-link{{ request()->routeIs('home') ? ' is-current' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            @foreach($pzNavigation as $navKey=>$navEntry)
                <details class="pz-nav-group{{ request()->routeIs(...$navEntry['active']) ? ' is-current' : '' }}" data-pz-nav-group>
                    <summary aria-controls="pz-nav-{{ $navKey }}">{{ $navEntry['label'] }} <span class="pz-nav-chevron" aria-hidden="true"></span></summary>
                    <div class="pz-mega" id="pz-nav-{{ $navKey }}">
                        <div class="pz-mega-header"><a class="pz-mega-all" href="{{ route($navEntry['route']) }}">Explore {{ strtolower($navEntry['label']) }}</a></div>
                        <div class="pz-mega-columns pz-mega-columns-{{ count($navEntry['groups']) }}">
                            @foreach($navEntry['groups'] as $navGroup)
                                <section class="pz-mega-category">
                                    <a class="pz-mega-category-link" href="{{ route($navGroup['route'], isset($navGroup['param']) ? [$navGroup['param']] : []) }}">
                                        <span class="pz-mega-category-title">{{ $navGroup['title'] }}</span>
                                    </a>
                                    <ul>
                                        @foreach($navGroup['links'] as $navItem)
                                            <li><a href="{{ route($navItem[1], isset($navItem[2]) ? [$navItem[2]] : []) }}" @if(request()->routeIs($navItem[1]) && (!isset($navItem[2]) || request()->route('slug') === $navItem[2])) aria-current="page" @endif>{{ $navItem[0] }}</a></li>
                                        @endforeach
                                    </ul>
                                </section>
                            @endforeach
                        </div>
                        
                    </div>
                </details>
            @endforeach
            <a class="pz-nav-link{{ request()->routeIs('pricing') ? ' is-current' : '' }}" href="{{ route('pricing') }}" @if(request()->routeIs('pricing')) aria-current="page" @endif>Pricing</a>
            <a class="pz-nav-link{{ request()->routeIs('contact') ? ' is-current' : '' }}" href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
            <div class="pz-mobile-nav-actions">
                @auth <a class="pz-nav-start" href="{{ route('dashboard') }}">Dashboard</a> @else <a href="{{ route('login') }}">Sign in</a><a class="pz-nav-start" href="{{ route('register') }}">Get started</a> @endauth
            </div>
        </nav>
        <div class="pz-nav-actions">
            @auth <a class="pz-nav-start" href="{{ route('dashboard') }}">Dashboard</a> @else <a class="pz-nav-login" href="{{ route('login') }}">Sign in</a><a class="pz-nav-start" href="{{ route('register') }}">Get started</a> @endauth
        </div>
    </div>
</header>
