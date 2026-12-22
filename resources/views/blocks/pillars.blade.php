<!--- pillars -->

@if (!empty($block->preview))
@include('blocks.previews.preview-pillars')
@else

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-pillars relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  {{-- bariery: nagłówek obok kart; zasady: nagłówek nad wspólnym panelem --}}
  <div @class([
    '__wrapper c-main',
    'grid grid-cols-1 items-start gap-12 lg:grid-cols-3 lg:gap-20' => $blockers,
  ])>
    @if (!empty($g_pillars['header']) || !empty($g_pillars['text']))
      <div @class([
        '__content',
        'grid grid-cols-1 lg:grid-cols-2 lg:items-end lg:gap-20' => !$blockers,
      ])>
        <div>
          @if (!empty($g_pillars['subheader']))
            <x-eyebrow data-gsap-element="header">{{ $g_pillars['subheader'] }}</x-eyebrow>
          @endif

          @if (!empty($g_pillars['header']))
            <h2 data-gsap-element="header" class="{{ $blockers ? 'text-h3' : 'text-h2' }} mt-2">
              {{ $g_pillars['header'] }}
              @if (!empty($g_pillars['header_accent']))
                <span class="__accent block">{{ $g_pillars['header_accent'] }}</span>
              @endif
            </h2>
          @endif
        </div>

        @if (!empty($g_pillars['text']))
          <div data-gsap-element="txt" class="__intro m-header">{!! $g_pillars['text'] !!}</div>
        @endif
      </div>
    @endif

    @if (!empty($r_pillars))
      {{-- cztery karty w jednym rzędzie zamiast 3 + 1 --}}
      <div
        @if (!$blockers) data-pillars-grid @endif
        @class([
          '__cards grid grid-cols-1 gap-8 sm:grid-cols-2 lg:col-span-2' => $blockers,
          '__grid mt-12 grid grid-cols-1 overflow-hidden radius-img sm:grid-cols-2 lg:mt-16' => !$blockers,
          'lg:grid-cols-3' => !$blockers && count($r_pillars) !== 4,
          'xl:grid-cols-4' => !$blockers && count($r_pillars) === 4,
        ])>
        @foreach ($r_pillars as $item)
          <article
            data-gsap-element="stagger"
            @class([
              '__card relative overflow-hidden radius p-8 pt-10' => $blockers,
              '__cell relative p-8 lg:p-10' => !$blockers,
            ])>
            @if (!empty($item['icon']))
              <span class="__icon relative flex size-14 items-center justify-center rounded-full">
                {!! wp_get_attachment_image($item['icon']['ID'], 'thumbnail', false, ['class' => 'size-7 object-contain', 'alt' => '']) !!}
              </span>
            @elseif ($blockers)
              <span class="__icon __icon--cross relative flex size-14 items-center justify-center rounded-full" aria-hidden="true">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12" /></svg>
              </span>
            @endif

            @if (!empty($item['header']))
              <h3 class="__title text-h6 relative mt-6 text-white">{{ $item['header'] }}</h3>
            @endif

            @if (!empty($item['text']))
              <div class="__txt relative mt-3">{!! $item['text'] !!}</div>
            @endif
          </article>
        @endforeach
      </div>
    @endif
  </div>
</section>

@endif
