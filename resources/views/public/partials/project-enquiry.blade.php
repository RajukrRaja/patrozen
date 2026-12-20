@php $quoteId = $quoteId ?? 'project'; @endphp
<form class="pz-form" data-pz-enquiry method="POST" action="{{ route('instant-contact.store') }}" data-google-ads="{{ $googleAdsId ?? '' }}" data-google-ads-label="{{ $googleAdsConversionLabel ?? '' }}" data-google-analytics="{{ $googleAnalyticsId ?? '' }}">
 @csrf
 <h3>{{ $quoteTitle ?? 'Request a project quote' }}</h3>
 <p>Share your requirements and contact details.</p>
 @if(session('success'))<p class="pz-form-status" role="status">{{ session('success') }}</p>@else<p class="pz-form-status" role="status" aria-live="polite"></p>@endif
 @if($errors->any())<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
 <div class="pz-form-fields">
 <label>Full name<input name="name" autocomplete="name" value="{{ old('name') }}" maxlength="100" required placeholder="Your name"></label>
 <label>Phone / WhatsApp<input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="20" required placeholder="+91"></label>
 <label class="pz-wide">Email (optional)<input name="email" type="email" autocomplete="email" value="{{ old('email') }}" maxlength="150" placeholder="you@company.com"></label>
 <label>Service<select name="service" required><option value="">Select a service</option>@foreach(collect($leadOptions ?? ['Website Development','Mobile App Development','Shopify Development','WordPress Development','Laravel Development','SEO & Digital Marketing','CRM Solutions','Workflow Automation','AI Integration','Other']) as $option)<option value="{{ $option }}" @selected(old('service') === $option)>{{ $option }}</option>@endforeach</select></label>
 <label>Estimated budget<select name="budget"><option value="">Not decided</option>@foreach(['Under ₹15,000','₹15,000–₹35,000','₹35,000–₹75,000','₹75,000–₹1,50,000','₹1,50,000+'] as $budget)<option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>@endforeach</select></label>
 <label class="pz-wide">Project details (optional)<textarea name="message" maxlength="2000" rows="4" placeholder="What would you like to build or improve?">{{ old('message') }}</textarea></label>
 </div>
 <button type="submit" class="button">Send project enquiry</button>
 <small>We use your details to respond to your request. <a href="{{ route('privacy') }}">Privacy policy</a>.</small>
</form>
