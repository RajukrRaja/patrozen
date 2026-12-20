@php
    $motionName = $motionName ?? '';
    $motionClass = $motionClass ?? '';
    $motionAlt = $motionAlt ?? config('patrozen-motion.assets.'.$motionName, '');
    $motionPriority = $motionPriority ?? false;
    $motionAvailable = config('patrozen-motion.enabled') && array_key_exists($motionName, config('patrozen-motion.assets', []));
@endphp
@if($motionAvailable)
<img @if($motionClass !== '')class="{{ $motionClass }}"@endif src="{{ asset('images/motion/'.$motionName.'.webp').'?v=2' }}" data-pz-motion-poster="{{ asset('images/motion/'.$motionName.'.webp').'?v=2' }}" data-pz-motion-gif="{{ asset('images/motion/'.$motionName.'.gif').'?v=2' }}" @if($motionPriority)data-pz-motion-priority="true" fetchpriority="high"@else loading="lazy"@endif width="520" height="340" alt="{{ $motionAlt }}" decoding="async">
@elseif(!empty($motionFallback))
<img @if($motionClass !== '')class="{{ $motionClass }}"@endif src="{{ $motionFallback }}" alt="{{ $motionAlt }}" width="{{ $motionFallbackWidth ?? 1200 }}" height="{{ $motionFallbackHeight ?? 800 }}" @if($motionPriority)fetchpriority="high"@else loading="lazy"@endif decoding="async">
@endif
