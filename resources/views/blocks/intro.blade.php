@if (!empty($block->preview))
@include('blocks.previews.preview-intro')
@else

@php
$statsGrid = match (count($r_intro ?? [])) {
  1 => 'grid-cols-1',
  2 => 'grid-cols-2',
  3 => 'grid-cols-1 sm:grid-cols-3',
  default => 'grid-cols-2 lg:grid-cols-4',
};
@endphp

<!--- intro -->

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-intro relative overflow-hidden -spt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  @if (!empty($g_intro['image']))
    {{-- na mobile zdjęcie tylko u góry (jak w bloku banner), od sm na całe tło --}}
    <x-picture :image="$g_intro['image']" figureClass="absolute inset-x-0 top-0 z-0 m-0 h-[40svh] sm:inset-0 sm:h-full" class="h-full w-full object-cover object-right" />
    <div class="__overlay pointer-events-none absolute inset-x-0 top-0 z-1 h-[40svh] sm:inset-0 sm:h-full" aria-hidden="true"></div>
  @endif

  <div class="__wrapper c-main relative z-10 pt-16 pb-16 sm:pt-40 lg:pb-24">
    <div class="__content w-full md:w-10/12 lg:w-7/12">
      @if (!empty($g_intro['subheader']))
        <x-eyebrow data-gsap-element="header">{{ $g_intro['subheader'] }}</x-eyebrow>
      @endif

      @if (!empty($g_intro['header']))
        <h1 data-gsap-element="header" class="text-h2 mt-2 text-white">
          {{ $g_intro['header'] }}
          @if (!empty($g_intro['header_accent']))
            <span class="__accent block">{{ $g_intro['header_accent'] }}</span>
          @endif
        </h1>
      @endif

      @if (!empty($g_intro['text']))
        <div data-gsap-element="text" class="__txt m-header text-white lg:w-10/12">{!! $g_intro['text'] !!}</div>
      @endif

      @if (!empty($g_intro['button1']) || !empty($g_intro['button2']))
        <div class="inline-buttons m-btn">
          @if (!empty($g_intro['button1']))
            <x-button :href="$g_intro['button1']['url']" variant="primary" data-gsap-element="btn">
              {{ $g_intro['button1']['title'] }}
            </x-button>
          @endif

          @if (!empty($g_intro['button2']))
            <x-button :href="$g_intro['button2']['url']" variant="outline" data-gsap-element="btn">
              {{ $g_intro['button2']['title'] }}
            </x-button>
          @endif
        </div>
      @endif

      @if (!empty($g_intro['note']))
        <div data-gsap-element="text" class="mt-4 text-sm text-white/60">{{ $g_intro['note'] }}</div>
      @endif
    </div>

    @if (!empty($r_intro))
      <div class="__stats mt-20 grid {{ $statsGrid }} gap-y-10 lg:mt-28">
        @foreach ($r_intro as $item)
          <div data-gsap-element="stagger" class="__stat relative pr-6 even:pl-6 lg:pl-10 lg:first:pl-0">
            @if (!empty($item['header']))
              <div class="__value font-header text-h4 font-semibold text-white">{{ $item['header'] }}</div>
            @endif
            @if (!empty($item['label']))
              <div class="mt-3 text-sm font-semibold text-white">{{ $item['label'] }}</div>
            @endif
            @if (!empty($item['note']))
              <div class="mt-1 text-sm text-white/60">{{ $item['note'] }}</div>
            @endif
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>

@endif
