@if($servicesWithPricing->contains(fn ($item) => $item->pricingPlans->isNotEmpty()))
<section hidden id="project-estimate" aria-labelledby="estimate-heading">
  <h3 id="estimate-heading">Project cost calculator</h3>
  <p>Choose one plan per service. Each billing period has its own total. Your written quote will confirm scope, third-party fees and any eligible discounts.</p>
  <div class="estimate-options">
    @foreach($servicesWithPricing as $item)
      @if($item->pricingPlans->isNotEmpty())
      <label>{{ $item->name }}
        <select data-service="{{ $item->name }}">
          <option value="">Skip this service</option>
          @foreach($item->pricingPlans as $tier)
            @continue(!is_numeric($tier->price))
            @php
              $currencyCode = strtoupper($tier->currency ?? $item->currency ?? 'INR');
              $period = \Illuminate\Support\Str::headline($tier->billing_type ?: 'one-time');
            @endphp
            <option value="{{ $tier->price }}" data-plan="{{ $tier->name }}" data-unit="{{ $currencyCode }}" data-period="{{ $period }}">{{ $tier->name }} · {{ $currencyCode === 'INR' ? '₹' : $currencyCode.' ' }}{{ number_format((float) $tier->price) }} · {{ $period }}</option>
          @endforeach
        </select>
      </label>
      @endif
    @endforeach
  </div>
  <p aria-live="polite"><strong data-total></strong></p>
  <a class="text-link" href="#project-quote" data-transfer>Request a written quote</a>
</section>
<style>
#project-estimate{margin:1.5rem 0;padding:clamp(16px,3vw,32px);background:#102831;color:#f5fffc;border:1px solid #38716c;border-radius:20px;scroll-margin-top:110px}
#project-estimate h3{color:white;font-size:clamp(22px,3vw,32px)}
#project-estimate p{color:#dbebec;line-height:1.55;margin:12px 0}
#project-estimate :is(a,strong){color:#88f6d7}
.estimate-options{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,240px),1fr));gap:16px;margin:20px 0}
.estimate-options label{min-width:0;font-weight:600}
.estimate-options select{display:block;width:100%;font:inherit;font-size:16px;background:white;color:#132d33;border-radius:8px;padding:12px;margin-top:6px}
</style>
<script defer src="{{ asset('js/estimate.js') }}?v=1"></script>
@endif
