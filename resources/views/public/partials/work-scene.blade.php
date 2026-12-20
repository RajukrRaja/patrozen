@php
    $scene = config('patrozen-motion.scenes.'.$sceneKey);
@endphp
@if(config('patrozen-motion.enabled') && $scene)
    <figure class="pz-work-scene {{ $scene['portrait'] ? 'pz-work-scene-portrait' : '' }}" data-pz-work-scene>
        <img src="{{ asset('images/scenes/'.$scene['slug'].'.webp') }}?v=1" width="{{ $scene['width'] }}" height="{{ $scene['height'] }}" alt="{{ $scene['alt'] }}" loading="lazy" decoding="async" @if($scene['animated']) data-pz-motion-poster="{{ asset('images/scenes/'.$scene['slug'].'.webp') }}?v=1" data-pz-motion-gif="{{ asset('images/scenes/'.$scene['slug'].'.gif') }}?v=1" @endif>
    </figure>
@endif
