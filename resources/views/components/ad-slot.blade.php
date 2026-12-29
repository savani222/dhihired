@props(['slotKey' => 'top'])

@php
    $publisherId = config('dhihired.adsense.publisher_id');
    $slotId = config("dhihired.adsense.slots.{$slotKey}");
@endphp

@if(!empty($publisherId) && !empty($slotId))
    <div class="ad-container" aria-label="Advertisement">
        <span class="ad-label">Advertisement</span>
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="{{ $publisherId }}"
             data-ad-slot="{{ $slotId }}"
             data-ad-format="auto"
             data-full-width-responsive="true"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    </div>
@endif
