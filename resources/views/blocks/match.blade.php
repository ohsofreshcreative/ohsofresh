<!--- match -->

@if (!empty($block->preview))
@include('blocks.previews.preview-match')
@else

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-match relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  <div class="__wrapper c-main">
    @if (!empty($g_match['header']) || !empty($g_match['text']))
      <div class="__top c-narrow text-center">
        @if (!empty($g_match['subheader']))
          <x-eyebrow data-gsap-element="header">{{ $g_match['subheader'] }}</x-eyebrow>
        @endif

        @if (!empty($g_match['header']))
          <h2 data-gsap-element="header" class="text-h2 mt-2">
            {{ $g_match['header'] }}
            @if (!empty($g_match['header_accent']))
              <span class="__accent block">{{ $g_match['header_accent'] }}</span>
            @endif
          </h2>
        @endif

        @if (!empty($g_match['text']))
          <div data-gsap-element="txt" class="__intro m-header">{!! $g_match['text'] !!}</div>
        @endif
      </div>
    @endif

    @if (!empty($r_match))
      @php($matchUid = wp_unique_id('match-'))

      <div class="js-match mt-14 grid grid-cols-1 items-start gap-10 lg:grid-cols-2 lg:gap-16">
        <div data-gsap-element="card">
          @if (!empty($g_match['question']))
            <div class="text-h6 mb-6 font-header font-semibold text-white">{{ $g_match['question'] }}</div>
          @endif

          <div class="border-t border-white/10" role="tablist" aria-orientation="vertical" aria-label="{{ $g_match['question'] ?? 'Twoja sytuacja' }}">
            @foreach ($r_match as $item)
              <button
                type="button"
                id="{{ $matchUid }}-tab-{{ $loop->index }}"
                @class(['__opt flex w-full items-center gap-5 border-b border-white/10 py-6 text-left', 'is-active' => $loop->first])
                role="tab"
                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                aria-controls="{{ $matchUid }}-panel-{{ $loop->index }}"
                tabindex="{{ $loop->first ? '0' : '-1' }}">
                <span class="__num w-6 shrink-0 text-sm">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="__quote flex-1 font-header text-lg font-semibold">„{{ $item['header'] }}”</span>
                <svg class="__arrow size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
              </button>
            @endforeach
          </div>
        </div>

        <div data-gsap-element="card" class="__stage radius-img">
          @foreach ($r_match as $item)
            <div
              id="{{ $matchUid }}-panel-{{ $loop->index }}"
              class="__card p-8 sm:p-10 lg:p-12"
              role="tabpanel"
              aria-labelledby="{{ $matchUid }}-tab-{{ $loop->index }}"
              tabindex="0"
              @if (!$loop->first) hidden @endif>
              @if (!empty($g_match['match_label']))
                <div class="text-sm font-semibold text-primary">{{ $g_match['match_label'] }}</div>
              @endif

              @if (!empty($item['title']))
                <h3 class="text-h3 mt-2 text-white">{{ $item['title'] }}</h3>
              @endif

              @if (!empty($item['text']))
                <div class="__txt m-header">{!! $item['text'] !!}</div>
              @endif

              @if (!empty($item['keep']))
                <div class="m-btn border-t border-white/10 pt-6">
                  @if (!empty($g_match['keep_label']))
                    <div class="text-sm font-semibold text-primary">{{ $g_match['keep_label'] }}</div>
                  @endif
                  <div class="__txt mt-1 font-semibold text-white">{!! $item['keep'] !!}</div>
                </div>
              @endif

              @if (!empty($item['button']))
                <div class="inline-buttons m-btn">
                  <x-button :href="$item['button']['url']" variant="primary">{{ $item['button']['title'] }}</x-button>
                </div>

                @if (!empty($g_match['note']))
                  <div class="mt-4 text-sm text-white/60">{{ $g_match['note'] }}</div>
                @endif
              @endif
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>

@endif
