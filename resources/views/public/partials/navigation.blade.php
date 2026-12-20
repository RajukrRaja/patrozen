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
@endphp
<header class="pz-global-header" id="patrozen-navigation" data-pz-navigation>
    <div class="pz-nav-utility" aria-label="Announcement and social links">
        @php
            $pzShareUrl = rawurlencode(route('home'));
            $pzSocials = [
                ['facebook','Facebook','https://www.facebook.com/sharer/sharer.php?u='.$pzShareUrl],
                ['instagram','Instagram',null],
                ['linkedin','LinkedIn','https://www.linkedin.com/sharing/share-offsite/?url='.$pzShareUrl],
                ['youtube','YouTube',null],
                ['whatsapp','WhatsApp','https://wa.me/?text='.rawurlencode('Explore Patrozen: '.route('home'))],
            ];
        @endphp
        <div class="pz-nav-width pz-utility-layout">
            <div class="pz-utility-announcement"><span class="pz-utility-dot" aria-hidden="true"></span><span>Planning a website or app?</span><a class="pz-utility-planner" href="{{ route('home') }}#project-planner">Plan your project</a></div>
            <div class="pz-utility-socials" aria-label="Social media">
                @foreach($pzSocials as [$network,$label,$shareUrl])
                    @php
                        $profile = config('patrozen-navigation.social.'.$network);
                        $profile = is_string($profile) && filter_var($profile,FILTER_VALIDATE_URL) && parse_url($profile,PHP_URL_SCHEME)==='https' ? $profile : null;
                        $socialHref = $profile ?: $shareUrl;
                        $socialTitle = $profile ? 'Patrozen on '.$label : ($shareUrl ? 'Share Patrozen on '.$label : $label.' (demo — profile not configured)');
                    @endphp
                    @if($socialHref)
                    <a class="pz-social-button pz-social-{{ $network }}" href="{{ $socialHref }}" target="_blank" rel="noopener noreferrer" title="{{ $socialTitle }}" aria-label="{{ $socialTitle }}">
                    @else
                    <span class="pz-social-button pz-social-{{ $network }} pz-social-demo" role="img" title="{{ $socialTitle }}" aria-label="{{ $socialTitle }}">
                    @endif
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            @switch($network)
                            @case('facebook')<path fill="currentColor" d="M14 21v-8h2.8l.5-3.2H14V7.7c0-.9.3-1.5 1.6-1.5h1.8V3.3a24 24 0 0 0-2.6-.3C12.2 3 10.4 4.6 10.4 7.5v2.3H8V13h2.4v8z"/>@break
                            @case('instagram')<rect x="3.4" y="3.4" width="17.2" height="17.2" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.2" cy="6.9" r="1.1" fill="currentColor"/>@break
                            @case('linkedin')<path fill="currentColor" d="M5 8h3v12H5zM6.5 3.5a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6M10.4 8h3v1.8c.7-1.2 1.8-2 3.5-2 3.3 0 4.1 2.1 4.1 5.2v7h-3.2v-6.1c0-1.5-.3-3-2-3-1.8 0-2.3 1.4-2.3 3V20h-3.1z"/>@break
                            @case('youtube')<rect x="2.5" y="5.5" width="19" height="13" rx="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m10 9 6 3-6 3z" fill="currentColor"/>@break
                            @case('whatsapp')<path d="M4.4 19.6 5.5 16A8.4 8.4 0 1 1 8 18.5z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path fill="currentColor" d="M9.3 7.3c-.3-.6-1-.7-1.4-.2-.8.8-.9 1.9-.3 3.1 1.1 2.4 3.1 4.3 5.6 5 1.2.3 2.1.1 2.7-.8.3-.5.3-.9-.2-1.2l-2-1c-.4-.2-.6 0-.8.3l-.5.7c-1.7-.7-2.6-1.5-3.3-3.1l.7-.6c.3-.2.4-.5.2-.9z"/>@break
                            @endswitch
                        </svg>
                    @if($socialHref)</a>@else</span>@endif
                @endforeach
            </div>
            <div class="pz-utility-actions">
                @if(request()->routeIs('home'))<button type="button" class="pz-utility-motion" data-pz-motion-toggle hidden aria-pressed="false">Pause animations</button>@endif
                <a class="pz-utility-search" href="{{ route('home') }}#service-directory" aria-label="Find a service"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><span>Find a service</span></a>
            </div>
        </div>
    </div>
    <div class="pz-nav-width pz-nav-shell">
        <a class="pz-nav-brand" href="{{ route('home') }}" aria-label="Patrozen home"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="620" height="121"></a>
        <button type="button" class="pz-nav-toggle" data-pz-nav-toggle aria-controls="primary-navigation" aria-expanded="false" aria-label="Open menu"><span></span><span></span><span></span></button>
        <nav class="pz-main-nav" id="primary-navigation" aria-label="Primary navigation">
            <a class="pz-nav-link{{ request()->routeIs('home') ? ' is-current' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            @foreach($pzNavigation as $navKey=>$navEntry)
                @if($navKey === 'resources')
                    <a class="pz-nav-link{{ request()->routeIs('pricing') ? ' is-current' : '' }}" href="{{ route('pricing') }}" @if(request()->routeIs('pricing')) aria-current="page" @endif>Pricing</a>
                @endif
                <details class="pz-nav-group{{ request()->routeIs(...$navEntry['active']) ? ' is-current' : '' }}" data-pz-nav-group>
                    <summary aria-controls="pz-nav-{{ $navKey }}">{{ $navEntry['label'] }} <span class="pz-nav-chevron" aria-hidden="true"></span></summary>
                    <div class="pz-mega" id="pz-nav-{{ $navKey }}">
                        <div class="pz-mega-header"><div><h2>{{ $navEntry['heading'] }}</h2><p>{{ $navEntry['intro'] }}</p></div><a class="pz-mega-all" href="{{ route($navEntry['route']) }}">Explore {{ strtolower($navEntry['label']) }}</a></div>
                        <div class="pz-mega-columns pz-mega-columns-{{ count($navEntry['groups']) }}">
                            @foreach($navEntry['groups'] as $navGroup)
                                <section class="pz-mega-category">
                                    <a class="pz-mega-category-link" href="{{ route($navGroup['route'], isset($navGroup['param']) ? [$navGroup['param']] : []) }}">
                                        <img src="{{ asset('images/agency/'.$navGroup['image'].'.webp') }}" alt="Illustrative setting for {{ strtolower($navGroup['title']) }}" width="900" height="600" loading="lazy" fetchpriority="low" decoding="async">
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
                        <div class="pz-mega-footer"><a href="{{ route('contact') }}">Ask about {{ strtolower($navEntry['label']) }}</a>@if($navKey === 'company')<small>Illustrative workplace photography</small>@endif</div>
                    </div>
                </details>
            @endforeach
            <div class="pz-mobile-nav-actions">
                @auth <a href="{{ route('dashboard') }}">Dashboard</a> @else <a href="{{ route('login') }}">Client login</a> @endauth
                <a class="pz-nav-cta" href="{{ route('contact') }}" @if(request()->routeIs('home')) data-open-lead @endif>Let's talk</a>
            </div>
        </nav>
        <div class="pz-nav-actions">
            @auth <a class="pz-nav-login" href="{{ route('dashboard') }}">Dashboard</a> @else <a class="pz-nav-login" href="{{ route('login') }}">Client login</a> @endauth
            <a class="pz-nav-cta" href="{{ route('contact') }}" @if(request()->routeIs('home')) data-open-lead @endif>Let's talk</a>
        </div>
    </div>
</header>
