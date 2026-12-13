@if (!empty($block->preview))
@include('blocks.previews.preview-stages')
@else

@php
$stagesTotal = count($r_stages ?? []);
$navGrid = match ($stagesTotal) {
  2 => 'grid-cols-2',
  4 => 'grid-cols-4',
  default => 'grid-cols-3',
};
// kolory marki kolejnych etapów; linia przechodzi przez te same kolory
$stageTones = ['yellow', 'jasmine', 'second', 'purple'];
$stageTone = fn ($index) => $stageTones[$index % count($stageTones)];
$lineColors = implode(', ', array_map(fn ($index) => "var(--brand-{$stageTone($index)})", range(0, max(1, $stagesTotal - 1))));
@endphp

<!--- stages -->

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-stages relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  <div class="__wrapper c-main">
    @if (!empty($g_stages['header']) || !empty($g_stages['text']))
      <div class="__top c-narrow text-center">
        @if (!empty($g_stages['subheader']))
          <x-eyebrow data-gsap-element="header">{{ $g_stages['subheader'] }}</x-eyebrow>
        @endif

        @if (!empty($g_stages['header']))
          <h2 data-gsap-element="header" class="text-h2 mt-2">
            {{ $g_stages['header'] }}
            @if (!empty($g_stages['header_accent']))
              <span class="__accent block">{{ $g_stages['header_accent'] }}</span>
            @endif
          </h2>
        @endif

        @if (!empty($g_stages['text']))
          <div data-gsap-element="txt" class="__intro m-header">{!! $g_stages['text'] !!}</div>
        @endif
      </div>
    @endif

    @if (!empty($r_stages))
      @php($stagesUid = wp_unique_id('stages-'))

      <div class="js-stages mt-14">
        <div data-gsap-element="card" class="__nav relative grid {{ $navGrid }}" role="tablist" aria-label="Etapy współpracy">
          <div class="__line absolute" aria-hidden="true">
            <div class="__line-fill h-full w-full" style="background-image: linear-gradient(90deg, {{ $lineColors }})"></div>
          </div>

          @foreach ($r_stages as $item)
            <button
              type="button"
              id="{{ $stagesUid }}-tab-{{ $loop->index }}"
              @class(['is-' . $stageTone($loop->index), '__tab relative z-10 flex flex-col items-center px-2 text-center', 'is-active' => $loop->first])
              role="tab"
              aria-selected="{{ $loop->first ? 'true' : 'false' }}"
              aria-controls="{{ $stagesUid }}-panel-{{ $loop->index }}"
              tabindex="{{ $loop->first ? '0' : '-1' }}">
              <span class="__dot flex size-16 items-center justify-center rounded-full font-header text-xl font-semibold text-white">
                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
              </span>
              @if (!empty($item['label']))
                <span class="__label mt-5 text-sm text-white/50">{{ $item['label'] }}</span>
              @endif
              <span class="__name mt-1 font-header text-base font-semibold text-white lg:text-lg">{{ $item['header'] }}</span>
            </button>
          @endforeach
        </div>

        @foreach ($r_stages as $item)
          <div
            id="{{ $stagesUid }}-panel-{{ $loop->index }}"
            @class([
              'is-' . $stageTone($loop->index),
              '__panel mt-10 grid grid-cols-1 items-center gap-10 radius-img p-6 sm:p-10 lg:gap-16 lg:p-12',
              'lg:grid-cols-2' => !empty($item['image']),
            ])
            role="tabpanel"
            aria-labelledby="{{ $stagesUid }}-tab-{{ $loop->index }}"
            tabindex="0"
            @if (!$loop->first) hidden @endif>
            @if (!empty($item['image']))
              <x-picture :image="$item['image']" figureClass="__img relative m-0 overflow-hidden radius-img" class="aspect-[4/3] w-full object-cover" />
            @endif

            <div class="__content">
              @if (!empty($item['timing']))
                <span class="__timing inline-flex rounded-full border border-white/10 px-4 py-2 text-sm text-white/70">{{ $item['timing'] }}</span>
              @endif

              @if (!empty($item['header']))
                <h3 class="text-h3 m-header text-white">{{ $item['header'] }}</h3>
              @endif

              @if (!empty($item['text']))
                <div class="__txt m-header">{!! $item['text'] !!}</div>
              @endif

              @if (!empty($item['keep']))
                <div class="__keep m-btn border-t border-white/10 pt-6">
                  <div class="text-sm text-primary">Co dostajesz</div>
                  <div class="__txt mt-1 font-semibold text-white">{!! $item['keep'] !!}</div>
                </div>
              @endif

              <div class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-6">
                @if (!empty($item['button']))
                  <x-button :href="$item['button']['url']" variant="primary">{{ $item['button']['title'] }}</x-button>
                @endif

                <div class="__depth flex-1">
                  <div class="flex gap-2" aria-hidden="true">
                    @for ($bar = 1; $bar <= $stagesTotal; $bar++)
                      <span @class(['__bar h-1.5 w-10 rounded-full', 'is-filled' => $bar <= $loop->iteration])></span>
                    @endfor
                  </div>
                  @if (!empty($item['depth']))
                    <div class="mt-2 text-sm">{{ $item['depth'] }}</div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif

    @if (!empty($g_destination['header']))
      <div data-gsap-element="card" class="__dest relative mt-10 overflow-hidden radius-img">
        @if (!empty($g_destination['image']))
          <x-picture :image="$g_destination['image']" figureClass="absolute inset-0 m-0" class="h-full w-full object-cover" />
        @endif
        <div class="__dest-overlay absolute inset-0" aria-hidden="true"></div>

        <div class="relative z-10 grid grid-cols-1 items-center gap-8 p-8 sm:p-12 lg:grid-cols-3 lg:p-16">
          <div class="lg:col-span-2">
            @if (!empty($g_destination['subheader']))
              <x-eyebrow>{{ $g_destination['subheader'] }}</x-eyebrow>
            @endif
            <h3 class="text-h2 mt-2 text-white">{{ $g_destination['header'] }}</h3>
            @if (!empty($g_destination['text']))
              <div class="__txt m-header text-white lg:w-10/12">{!! $g_destination['text'] !!}</div>
            @endif
          </div>

          @if (!empty($g_destination['button']))
            <div class="lg:justify-self-end">
              <x-button :href="$g_destination['button']['url']" variant="primary">{{ $g_destination['button']['title'] }}</x-button>
            </div>
          @endif
        </div>
      </div>
    @endif
  </div>
</section>

@endif
