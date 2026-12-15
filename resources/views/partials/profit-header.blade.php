{{-- Nadtytuł i nagłówek bloku profit, wspólne dla wszystkich wariantów --}}
@if (!empty($g_profit['subheader']))
  <x-eyebrow data-gsap-element="header">{{ $g_profit['subheader'] }}</x-eyebrow>
@endif

@if (!empty($g_profit['header']))
  <h2 data-gsap-element="header" class="text-h1 mt-5">
    {{ $g_profit['header'] }}
    @if (!empty($g_profit['header_accent']))
      <span class="!font-light">{{ $g_profit['header_accent'] }}</span>
    @endif
  </h2>
@endif
