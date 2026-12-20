@php
    $pzEngPhone = '+917903185457';
    $pzEngWhatsApp = 'https://wa.me/917903185457';
    $pzEngServices = ['Website Development','Mobile App Development','Shopify Development','WordPress Development','Laravel Development','SEO & Digital Marketing','CRM Solutions','Workflow Automation','AI Integration','Other'];
    $pzEngIconPaths = [
        'phone'=>'M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.2 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.8 12.8 0 0 0 .7 2.82 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.8 12.8 0 0 0 2.82.7A2 2 0 0 1 22 16.92z',
        'message'=>'M3 20l1.8-5A9 9 0 1 1 8 19.2L3 20z M8 9c0 3 4 7 7 7l2-2-3-2-1 1-3-3 1-1-2-3-1 3z',
        'gift'=>'M3 8h18v4H3z M5 12v9h14v-9 M12 8v13 M12 8H7a3 3 0 1 1 3-3l2 3z M12 8h5a3 3 0 1 0-3-3l-2 3z',
        'plan'=>'M8 4h8 M8 2h8v4H8z M8 4H5v18h14V4h-3 M8 11h8 M8 15h8 M8 19h5',
        'copy'=>'M8 8h12v13H8z M16 8V3H3v13h5',
        'arrow'=>'M5 12h14 M13 6l6 6-6 6',
        'close'=>'M6 6l12 12 M18 6 6 18',
        'web'=>'M3 4h18v16H3z M3 9h18 M8 14l-2 2 2 2 M16 14l2 2-2 2',
        'mobile'=>'M7 2h10v20H7z M10 18h4',
        'shop'=>'M3 9l2-6h14l2 6v3a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0z M5 15v6h14v-6',
        'ai'=>'M12 2v4 M12 18v4 M2 12h4 M18 12h4 M7 7h10v10H7z M10 10h4v4h-4z',
        'growth'=>'M3 20h18 M5 16l5-5 4 3 6-8 M15 6h5v5',
    ];
@endphp
<svg class="pz-eng-symbols" aria-hidden="true" focusable="false" width="0" height="0">
    @foreach($pzEngIconPaths as $pzEngName=>$pzEngPath)
        <symbol id="pz-eng-icon-{{ $pzEngName }}" viewBox="0 0 24 24"><path d="{{ $pzEngPath }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    @endforeach
</svg>
@unless(request()->routeIs('home'))
<div class="pz-eng-strip-actions pz-eng-footer-actions"><button type="button" data-pz-eng-open-planner><svg aria-hidden="true"><use href="#pz-eng-icon-plan"/></svg> Plan your project</button><button type="button" class="pz-eng-offer-trigger" data-pz-eng-open-offer><svg aria-hidden="true"><use href="#pz-eng-icon-gift"/></svg> New Year · 30% off</button></div>
@endunless
<div class="pz-contact-dock" aria-label="Contact Patrozen">
    <a class="pz-dock-call" data-pz-eng-contact href="tel:{{ $pzEngPhone }}" aria-label="Call Patrozen at 7903185457"><svg aria-hidden="true"><use href="#pz-eng-icon-phone"/></svg><span>Call now</span></a>
    <a class="pz-dock-whatsapp" data-pz-eng-contact href="{{ $pzEngWhatsApp }}?text={{ rawurlencode('Hello Patrozen, I would like to discuss a project.') }}" target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#pz-eng-icon-message"/></svg><span>WhatsApp</span></a>
</div>
<dialog id="pz-new-year-offer" class="pz-eng-dialog pz-offer-dialog" aria-labelledby="pz-offer-title" data-pz-offer>
    <button class="pz-eng-close" type="button" data-pz-eng-close aria-label="Close New Year offer"><svg aria-hidden="true"><use href="#pz-eng-icon-close"/></svg></button>
    <div class="pz-offer-top"><svg aria-hidden="true"><use href="#pz-eng-icon-gift"/></svg><span>New Year offer</span></div>
    <h2 id="pz-offer-title">Start the year with <strong>30% OFF</strong></h2>
    <p>Planning a new website, app or digital project? Speak with Patrozen about your New Year discount.</p>
    <div class="pz-offer-actions">
        <a class="pz-eng-primary" data-pz-eng-contact href="{{ $pzEngWhatsApp }}?text={{ rawurlencode('Hello Patrozen, I am interested in your New Year 30% offer. Please share the project eligibility and quote.') }}" target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#pz-eng-icon-message"/></svg> Claim offer on WhatsApp</a>
        <a class="pz-eng-secondary" data-pz-eng-enquiry data-open-lead href="{{ route('contact') }}">Request a project quote <svg aria-hidden="true"><use href="#pz-eng-icon-arrow"/></svg></a>
    </div>
    <details class="pz-offer-terms"><summary>Offer details</summary><p>Ask us to confirm eligible services, project scope and the discount in your written quote.</p></details>
    <div class="pz-offer-dismiss"><button type="button" data-pz-eng-close>Maybe later</button><button type="button" data-pz-offer-stop>Don't remind me on this page</button></div>
</dialog>
<dialog id="pz-project-planner" class="pz-eng-dialog pz-planner-dialog" aria-labelledby="pz-planner-title" data-pz-planner>
    <button class="pz-eng-close" type="button" data-pz-eng-close aria-label="Close project planner"><svg aria-hidden="true"><use href="#pz-eng-icon-close"/></svg></button>
    <h2 id="pz-planner-title">Plan your project</h2>
    <p>Build a short brief to share with our team.</p>
    <form data-pz-plan-form>
        <label for="pz-plan-service">Service</label><select id="pz-plan-service" name="service" required><option value="">Choose a service</option>@foreach($pzEngServices as $pzEngService)<option>{{ $pzEngService }}</option>@endforeach</select>
        <div class="pz-plan-fields">
            <div><label for="pz-plan-budget">Estimated budget</label><select id="pz-plan-budget" name="budget"><option>Not decided</option><option>Under ₹15,000</option><option>₹15,000–₹35,000</option><option>₹35,000–₹75,000</option><option>₹75,000–₹1,50,000</option><option>₹1,50,000+</option></select></div>
            <div><label for="pz-plan-timeline">Target timeline</label><select id="pz-plan-timeline" name="timeline"><option>Flexible</option><option>Within 2 weeks</option><option>Within 1 month</option><option>Within 3 months</option></select></div>
        </div>
        <label for="pz-plan-goal">What do you want to achieve?</label><textarea id="pz-plan-goal" name="goal" rows="3" maxlength="500" placeholder="Your requirements or project idea…"></textarea>
        <span class="pz-plan-count"><span data-pz-plan-count>0</span>/500</span>
        <details class="pz-plan-preview"><summary>Preview your brief</summary><pre data-pz-plan-summary></pre></details>
        <button class="pz-eng-primary" type="submit"><svg aria-hidden="true"><use href="#pz-eng-icon-message"/></svg> Share brief on WhatsApp</button>
        <div class="pz-plan-controls"><button class="pz-eng-secondary" type="button" data-pz-plan-copy><svg aria-hidden="true"><use href="#pz-eng-icon-copy"/></svg> Copy brief</button><button type="reset" class="pz-eng-secondary">Reset</button></div>
        <a class="pz-eng-secondary" data-pz-eng-enquiry data-open-lead href="{{ route('contact') }}">Request a callback <svg aria-hidden="true"><use href="#pz-eng-icon-arrow"/></svg></a>
        <p class="pz-plan-status" data-pz-plan-status role="status" aria-live="polite"></p>
    </form>
    <div class="pz-plan-links"><a href="{{ route('pricing') }}">View pricing</a><a href="{{ route('portfolio') }}">Portfolio</a><a href="{{ route('faq') }}">FAQs</a></div>
</dialog>
