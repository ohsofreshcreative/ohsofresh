<!--- calc -->

@if (!empty($block->preview))
@include('blocks.previews.preview-calc')
@else

@php($calcUid = wp_unique_id('calc-'))

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-calc relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  <div class="__wrapper c-main">
    <div class="__top lg:w-9/12">
      @if (!empty($g_calc['subheader']))
        <x-eyebrow data-gsap-element="header">{{ $g_calc['subheader'] }}</x-eyebrow>
      @endif

      @if (!empty($g_calc['header']))
        <h2 data-gsap-element="header" class="text-h1 mt-2">
          {{ $g_calc['header'] }}
          @if (!empty($g_calc['header_accent']))
            <span class="__accent block">{{ $g_calc['header_accent'] }}</span>
          @endif
        </h2>
      @endif

      @if (!empty($g_calc['text']))
        <div data-gsap-element="txt" class="__intro m-header">{!! $g_calc['text'] !!}</div>
      @endif
    </div>

    <div
      data-calc
      data-weeks="{{ $weeks }}"
      data-full-time="{{ $fullTime }}"
      data-min-saving="{{ $minSaving }}"
      data-gsap-element="card"
      class="__panel mt-12 grid grid-cols-1 overflow-hidden radius-img lg:mt-16 lg:grid-cols-2">
      <div class="__sliders flex flex-col justify-center gap-10 p-6 sm:p-10 lg:gap-12 lg:p-14">
        @foreach ($sliders as $slider)
          <div>
            <div class="flex items-end justify-between gap-6">
              <label for="{{ $calcUid }}-{{ $slider['name'] }}" class="text-white">{{ $slider['label'] }}</label>
              <div class="text-h4 shrink-0 whitespace-nowrap" aria-hidden="true">
                <span data-calc-value="{{ $slider['name'] }}" class="__value">{{ $slider['value'] }}</span>
                {{ $slider['unit'] }}
              </div>
            </div>
            <input
              type="range"
              id="{{ $calcUid }}-{{ $slider['name'] }}"
              data-calc-input="{{ $slider['name'] }}"
              class="__range mt-5 block w-full"
              style="--fill: {{ round(($slider['value'] - $slider['min']) / ($slider['max'] - $slider['min']) * 100, 2) }}%"
              min="{{ $slider['min'] }}"
              max="{{ $slider['max'] }}"
              step="{{ $slider['step'] }}"
              value="{{ $slider['value'] }}"
              autocomplete="off">
          </div>
        @endforeach
      </div>

      <div class="__result relative isolate flex flex-col justify-center overflow-hidden p-6 py-12 sm:p-10 lg:p-14">
        <div class="text-lg text-white">Ręczna praca kosztuje Cię rocznie</div>
        <div class="__cost-wrap mt-2">
          <div class="__cost whitespace-nowrap text-white" aria-hidden="true"><span data-calc-cost class="__value">{{ number_format($yearlyCost, 0, ',', "\u{00A0}") }}</span>&nbsp;zł</div>
        </div>
        <output data-calc-status class="sr-only">{{ number_format($yearlyCost, 0, ',', "\u{00A0}") }} zł</output>

        <div class="mt-6 text-white">
          To tyle, co <span data-calc-jobs class="__value">{{ rtrim(rtrim(number_format($jobs, 2, ',', ''), '0'), ',') }}</span> etatu.
          <span data-calc-verdict="high" @if ($jobs < $minSaving) hidden @endif>Warto się temu przyjrzeć.</span>
          <span data-calc-verdict="low" @if ($jobs >= $minSaving) hidden @endif>Przy takiej skali zmiana może się nie opłacić i powiemy Ci to wprost.</span>
        </div>

        @if (!empty($g_calc['button']))
          <div class="inline-buttons m-btn">
            <x-button :href="$g_calc['button']['url']" variant="outline">{{ $g_calc['button']['title'] }}</x-button>
          </div>
        @endif

        <div class="mt-8 text-sm text-white/80">Szacunek: {{ $weeks }} tygodni pracy w roku, pełny etat to {{ $fullTime }} h tygodniowo.</div>
      </div>
    </div>
  </div>
</section>

@endif
