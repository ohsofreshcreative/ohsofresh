<!--- timeline -->

@if (!empty($block->preview))
@include('blocks.previews.preview-timeline')
@else

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-timeline relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  <div class="__wrapper c-main">
    @if (!empty($g_timeline['header']) || !empty($g_timeline['text']))
      <div class="__top c-narrow text-center">
        @if (!empty($g_timeline['subheader']))
          <x-eyebrow data-gsap-element="header">{{ $g_timeline['subheader'] }}</x-eyebrow>
        @endif

        @if (!empty($g_timeline['header']))
          <h2 data-gsap-element="header" class="text-h2 mt-2">{{ $g_timeline['header'] }}</h2>
        @endif

        @if (!empty($g_timeline['text']))
          <div data-gsap-element="txt" class="__intro m-header mx-auto lg:w-8/12">{!! $g_timeline['text'] !!}</div>
        @endif
      </div>
    @endif

    @if (!empty($r_timeline))
      <div class="__list relative mt-14 space-y-8 lg:space-y-6">
        {{-- linia zaczyna się w środku pierwszego kółka --}}
        <div data-timeline-line class="__line absolute top-12 bottom-0 left-6 w-0.5 -translate-x-1/2 lg:left-1/2" aria-hidden="true">
          <div class="__fill h-full w-full" style="background-image: linear-gradient(180deg, {{ $lineColors }})"></div>
        </div>

        @foreach ($r_timeline as $item)
          <div data-timeline-item @class([
            '__item is-' . (($item['color'] ?? '') ?: 'yellow') . ' relative pl-18 lg:grid lg:grid-cols-2 lg:gap-32 lg:pl-0',
            'is-featured' => !empty($item['featured']),
          ])>
            <span data-timeline-dot @class([
              '__dot absolute top-6 left-0 z-10 flex size-12 items-center justify-center rounded-full font-header font-semibold lg:left-1/2 lg:-translate-x-1/2',
              'text-base' => empty($item['featured']),
              'text-h6' => !empty($item['featured']),
            ]) aria-hidden="true">
              {{-- wyróżniony krok trwa dalej, więc zamiast numeru nieskończoność --}}
              {{ !empty($item['featured']) ? '∞' : str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
            </span>

            {{-- karty na zmianę po obu stronach osi, „Odwrotna kolejność” zaczyna od prawej --}}
            <article
              data-gsap-element="card"
              @class([
                '__card relative min-h-24 radius p-6 md:p-8',
                '__card--right lg:col-start-2' => $flip ? $loop->odd : $loop->even,
              ])>
              @if (!empty($item['icon']))
                <span class="__icon mb-5 flex size-14 items-center justify-center rounded-full">
                  {!! wp_get_attachment_image($item['icon']['ID'], 'thumbnail', false, ['class' => 'size-7 object-contain', 'alt' => '']) !!}
                </span>
              @endif

              @if (!empty($item['header']))
                <h3 class="text-h6 text-white">{{ $item['header'] }}</h3>
              @endif

              @if (!empty($item['text']))
                <div class="__txt mt-3">{!! $item['text'] !!}</div>
              @endif
            </article>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>

@endif
