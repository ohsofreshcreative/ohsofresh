<!--- compare -->

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-compare relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  @php
    $labelMinus = ($g_compare['label_minus'] ?? '') ?: 'Bez zmian';
    $labelPlus = ($g_compare['label_plus'] ?? '') ?: 'Po transformacji';
  @endphp

  <div class="__wrapper c-main">
    <div class="__top lg:w-8/12">
      @if (!empty($g_compare['subheader']))
        <x-eyebrow data-gsap-element="header">{{ $g_compare['subheader'] }}</x-eyebrow>
      @endif

      @if (!empty($g_compare['header']))
        <h2 data-gsap-element="header" class="text-h2 mt-2">{{ $g_compare['header'] }}</h2>
      @endif

      @if (!empty($g_compare['text']))
        <div data-gsap-element="txt" class="__intro m-header text-white/70">{!! $g_compare['text'] !!}</div>
      @endif
    </div>

    @if (!empty($r_compare))
      {{-- nagłówki kolumn: widoczne od md, na mobile etykieta jest w każdej komórce --}}
      <div class="__heads mt-12 hidden grid-cols-[minmax(0,3fr)_minmax(0,4fr)_minmax(0,4fr)] gap-6 px-8 md:grid lg:px-10">
        <div></div>
        <div class="flex items-center gap-3 font-header text-sm font-semibold text-white/60">
          <span class="size-2.5 rounded-full bg-secondary" aria-hidden="true"></span>
          {{ $labelMinus }}
        </div>
        <div class="flex items-center gap-3 pl-10 font-header text-sm font-semibold text-white">
          <span class="size-2.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
          {{ $labelPlus }}
        </div>
      </div>

      <div class="__rows mt-8 space-y-4 md:mt-5">
        @foreach ($r_compare as $item)
          <div data-gsap-element="stagger" class="__row grid grid-cols-1 gap-6 radius p-6 md:grid-cols-[minmax(0,3fr)_minmax(0,4fr)_minmax(0,4fr)] md:items-center md:p-8 lg:px-10">
            <div class="__area flex items-center gap-4">
              <span class="__num font-header text-h4 font-semibold text-primary">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              @if (!empty($item['header']))
                <span class="font-header text-h6 font-semibold text-white">{{ $item['header'] }}</span>
              @endif
            </div>

            <div class="__cell flex items-start gap-4">
              <span class="__mark __mark--minus flex size-9 shrink-0 items-center justify-center rounded-full" aria-hidden="true">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12" /></svg>
              </span>
              <div>
                <div class="mb-1 text-xs font-semibold text-white/40 md:sr-only">{{ $labelMinus }}</div>
                <div class="__txt text-white/55">{!! $item['minus'] ?? '' !!}</div>
              </div>
            </div>

            <div class="__cell __cell--plus relative flex items-start gap-4 md:pl-10">
              <span class="__mark __mark--plus flex size-9 shrink-0 items-center justify-center rounded-full" aria-hidden="true">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
              </span>
              <div>
                <div class="mb-1 text-xs font-semibold text-emerald-400 md:sr-only">{{ $labelPlus }}</div>
                <div class="__txt text-white">{!! $item['plus'] ?? '' !!}</div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
