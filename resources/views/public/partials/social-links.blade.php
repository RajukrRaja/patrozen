@php
    $pzShareUrl = rawurlencode(route('home'));
    $pzSocials = [
        ['facebook', 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u='.$pzShareUrl],
        ['instagram', 'Instagram', null],
        ['linkedin', 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url='.$pzShareUrl],
        ['youtube', 'YouTube', null],
        ['whatsapp', 'WhatsApp', 'https://wa.me/?text='.rawurlencode('Explore Patrozen: '.route('home'))],
    ];
@endphp
<div class="pz-footer-socials" aria-label="Social media and sharing links">
    @foreach($pzSocials as [$network,$label,$shareUrl])
        @php
            $profile = config('patrozen-navigation.social.'.$network);
            $profile = is_string($profile) && filter_var($profile, FILTER_VALIDATE_URL) && parse_url($profile, PHP_URL_SCHEME) === 'https' ? $profile : null;
            $socialHref = $profile ?: $shareUrl;
            $socialTitle = $profile ? 'Patrozen on '.$label : 'Share Patrozen on '.$label;
        @endphp
        @if($socialHref)
            <a class="pz-social-button pz-social-{{ $network }}" href="{{ $socialHref }}" target="_blank" rel="noopener noreferrer" title="{{ $socialTitle }}" aria-label="{{ $socialTitle }}">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            @switch($network)
                            @case('facebook')<path fill="currentColor" d="M14 21v-8h2.8l.5-3.2H14V7.7c0-.9.3-1.5 1.6-1.5h1.8V3.3a24 24 0 0 0-2.6-.3C12.2 3 10.4 4.6 10.4 7.5v2.3H8V13h2.4v8z"/>@break
                            @case('instagram')<rect x="3.4" y="3.4" width="17.2" height="17.2" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.2" cy="6.9" r="1.1" fill="currentColor"/>@break
                            @case('linkedin')<path fill="currentColor" d="M5 8h3v12H5zM6.5 3.5a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6M10.4 8h3v1.8c.7-1.2 1.8-2 3.5-2 3.3 0 4.1 2.1 4.1 5.2v7h-3.2v-6.1c0-1.5-.3-3-2-3-1.8 0-2.3 1.4-2.3 3V20h-3.1z"/>@break
                            @case('youtube')<rect x="2.5" y="5.5" width="19" height="13" rx="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m10 9 6 3-6 3z" fill="currentColor"/>@break
                            @case('whatsapp')<path d="M4.4 19.6 5.5 16A8.4 8.4 0 1 1 8 18.5z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path fill="currentColor" d="M9.3 7.3c-.3-.6-1-.7-1.4-.2-.8.8-.9 1.9-.3 3.1 1.1 2.4 3.1 4.3 5.6 5 1.2.3 2.1.1 2.7-.8.3-.5.3-.9-.2-1.2l-2-1c-.4-.2-.6 0-.8.3l-.5.7c-1.7-.7-2.6-1.5-3.3-3.1l.7-.6c.3-.2.4-.5.2-.9z"/>@break
                            @endswitch
                        </svg>
            </a>
        @endif
    @endforeach
</div>
