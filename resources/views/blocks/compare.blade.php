<!--- compare -->

@if (!empty($block->preview))
@include('blocks.previews.preview-compare')
@else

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
      <div data-compare-table class="__table relative mt-10 md:mt-14">
        {{-- nagłówki kolumn i panel „po” pod wierszami: widoczne od md, na mobile etykieta jest w każdej komórce --}}
        <div data-gsap-element="card" class="__panels absolute inset-0 isolate hidden grid-cols-[minmax(0,3fr)_minmax(0,4fr)_minmax(0,4fr)] md:grid" aria-hidden="true">
          <div class="__head __head--minus col-start-2 flex h-20 items-center px-5 lg:px-8">
            <span class="__label inline-flex items-center gap-2.5 rounded-full border px-4 py-2 font-header font-semibold">
              <svg class="__mark size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12" /></svg>
              {{ $labelMinus }}
            </span>
          </div>

          <div data-compare-glow class="__panel relative col-start-3 radius">
            <div class="__head __head--plus relative flex h-20 items-center px-5 lg:px-8">
              <span class="__label inline-flex items-center gap-2.5 rounded-full border px-4 py-2 font-header font-semibold">
                <svg class="__mark size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                {{ $labelPlus }}
              </span>
            </div>
          </div>
        </div>

        <div class="__rows relative z-10 space-y-4 md:space-y-0 md:pt-20 md:pb-6">
          @foreach ($r_compare as $item)
            <div data-gsap-element="stagger" class="__row grid grid-cols-1 gap-6 p-6 md:grid-cols-[minmax(0,3fr)_minmax(0,4fr)_minmax(0,4fr)] md:gap-0 md:p-0">
              <div class="__area flex items-center gap-4 md:border-t md:border-white/8 md:py-7">
                <span class="__num font-header text-h4 font-semibold">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                @if (!empty($item['header']))
                  <span class="font-header text-h6 font-semibold text-white">{{ $item['header'] }}</span>
                @endif
              </div>

              <div class="__cell __cell--minus flex items-start gap-4 md:items-center md:border-t md:border-white/8 md:px-5 md:py-7 lg:px-8">
                <svg class="__mark size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12" /></svg>
                <div>
                  <div class="mb-1 text-xs font-semibold text-white/40 md:sr-only">{{ $labelMinus }}</div>
                  <div class="__txt text-white/55">{!! $item['minus'] ?? '' !!}</div>
                </div>
              </div>

              <div class="__cell __cell--plus flex items-start gap-4 md:items-center md:border-t md:border-white/8 md:px-5 md:py-7 lg:px-8">
                <svg class="__mark size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>
                <div>
                  <div class="mb-1 text-xs font-semibold text-emerald-400 md:sr-only">{{ $labelPlus }}</div>
                  <div class="__txt text-white">{!! $item['plus'] ?? '' !!}</div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>

@endif
