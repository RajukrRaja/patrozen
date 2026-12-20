<div class="crm-studio-tabs" data-studio-tablist aria-label="{{ $label }}">
    @foreach($tabs as $id => $tab)
        <button type="button" data-studio-tab="{{ $id }}">
            @if(isset($tab['icon']))<i class="bi bi-{{ $tab['icon'] }}" aria-hidden="true"></i>@endif
            <span>{{ $tab['label'] }}</span>
            @if(isset($tab['count']))<span class="crm-studio-tab-count">{{ number_format($tab['count']) }}</span>@endif
        </button>
    @endforeach
</div>
