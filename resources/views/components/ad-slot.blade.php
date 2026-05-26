@php
    $adsenseEnabled = \App\Models\AdSetting::get('ads_enabled', '0') === '1';
    $adsenseClient = \App\Models\AdSetting::get('adsense_client_id', '');
    $admobEnabled = \App\Models\AdSetting::get('admob_enabled', '0') === '1';
    $admobAppId = \App\Models\AdSetting::get('admob_app_id', '');
    $ads = \App\Models\AdPlacement::position($position ?? '')->get();
@endphp

@foreach($ads as $ad)
    @if($ad->provider === 'adsense' && $adsenseEnabled && $adsenseClient)
        <div class="sa-ad-slot sa-ad-{{ $ad->format }}" data-position="{{ $ad->position }}" data-provider="adsense">
            <ins class="adsbygoogle"
                 style="{{ $ad->format === 'horizontal' ? 'display:block;' : ($ad->format === 'rectangle' ? 'display:inline-block;width:300px;height:250px;' : ($ad->format === 'vertical' ? 'display:inline-block;width:160px;height:600px;' : 'display:block;')) }}"
                 data-ad-client="{{ $adsenseClient }}"
                 data-ad-slot="{{ $ad->slot_id }}"
                 @if($ad->format === 'auto') data-ad-format="auto" data-full-width-responsive="true" @endif
            ></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
    @elseif($ad->provider === 'admob' && $admobEnabled)
        @php
            $customCode = (string) ($ad->custom_code ?? '');
            $looksLikeLegacyMobiCode = str_contains(strtolower($customCode), 'mobi.co.za')
                || str_contains(strtolower($customCode), 'ads.mobi');
            $adUnitId = trim((string) ($ad->slot_id ?? ''));
            $looksLikeAdMobUnit = str_starts_with($adUnitId, 'ca-app-pub-');
        @endphp

        <div class="sa-ad-slot sa-ad-{{ $ad->format }}" data-position="{{ $ad->position }}" data-provider="admob">
            @if($customCode !== '' && ! $looksLikeLegacyMobiCode)
                {!! $ad->custom_code !!}
            @elseif($looksLikeAdMobUnit && $admobAppId)
                <div
                    id="admob-ad-{{ $ad->id }}"
                    data-admob-app-id="{{ $admobAppId }}"
                    data-admob-unit-id="{{ $adUnitId }}"
                    data-admob-format="{{ $ad->format }}"
                ></div>
                <script>
                    (function () {
                        var detail = @js([
                            'containerId' => 'admob-ad-' . $ad->id,
                            'placementId' => $ad->id,
                            'appId' => $admobAppId,
                            'unitId' => $adUnitId,
                            'format' => $ad->format,
                            'position' => $ad->position,
                        ]);

                        if (window.SouthAppAdMob && typeof window.SouthAppAdMob.render === 'function') {
                            window.SouthAppAdMob.render(detail);
                            return;
                        }

                        window.dispatchEvent(new CustomEvent('southapp:admob-request', {
                            detail: detail
                        }));
                    })();
                </script>
            @endif
        </div>
    @endif
@endforeach
