@php
    static $evoEmbeddedAssetsRendered = false;
    static $evoEmbeddedLivewireRendered = false;

    $assetDir = trim((string) config('evo-ui.assets.path', 'assets/modules/evo-ui'), '/');
    $assetBase = rtrim(EVO_SITE_URL, '/') . '/' . $assetDir . '/';
    $assetPath = rtrim(EVO_BASE_PATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $assetDir) . DIRECTORY_SEPARATOR;
    $cssVersion = is_file($assetPath . 'evo-ui-embedded.css') ? filemtime($assetPath . 'evo-ui-embedded.css') : time();
    $jsVersion = is_file($assetPath . 'evo-ui-embedded.js') ? filemtime($assetPath . 'evo-ui-embedded.js') : time();
    $includeLivewire = (bool) ($includeLivewire ?? true);
@endphp

@if(!$evoEmbeddedAssetsRendered)
    @php($evoEmbeddedAssetsRendered = true)
    <link href="{{ $assetBase }}evo-ui-embedded.css?v={{ $cssVersion }}" rel="stylesheet" data-evo-resource-embedded-assets>
    <script src="{{ $assetBase }}evo-ui-embedded.js?v={{ $jsVersion }}" defer data-evo-resource-embedded-assets></script>
@endif

@if($includeLivewire && !$evoEmbeddedLivewireRendered)
    @php($evoEmbeddedLivewireRendered = true)
    @if(class_exists(\Livewire\Livewire::class))
        @livewireStyles
    @endif
    @if(class_exists(\EvoUI\Support\LivewireAssets::class))
        {!! \EvoUI\Support\LivewireAssets::scripts() !!}
    @endif
@endif
