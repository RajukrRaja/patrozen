<div class="pz-eng-strip" aria-label="Explore services and get in touch">
    <div class="shell pz-eng-strip-inner">
        <div class="pz-eng-badges">
            @foreach([['web','Custom websites','website-development'],['mobile','Mobile apps','mobile-app-development'],['shop','Ecommerce','ecommerce-development'],['ai','AI & automation','ai-integration'],['growth','SEO & growth','seo-services']] as [$pzBadgeIcon,$pzBadgeLabel,$pzBadgeSlug])
                <a href="{{ route('services.show',$pzBadgeSlug) }}"><svg aria-hidden="true"><use href="#pz-eng-icon-{{ $pzBadgeIcon }}"/></svg>{{ $pzBadgeLabel }}</a>
            @endforeach
        </div>
        <div class="pz-eng-strip-actions">
            <button type="button" data-pz-eng-open-planner><svg aria-hidden="true"><use href="#pz-eng-icon-plan"/></svg> Plan your project</button>
            <button type="button" class="pz-eng-offer-trigger" data-pz-eng-open-offer><svg aria-hidden="true"><use href="#pz-eng-icon-gift"/></svg> New Year · 30% off</button>
        </div>
    </div>
</div>