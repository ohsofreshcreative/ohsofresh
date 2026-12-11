<!--- pillars -->

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-pillars relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  <div class="__wrapper c-main grid grid-cols-1 items-start gap-12 lg:grid-cols-3 lg:gap-20">
    @if (!empty($g_pillars['header']) || !empty($g_pillars['text']))
      <div class="__content lg:sticky lg:top-32">
        @if (!empty($g_pillars['subheader']))
          <x-eyebrow data-gsap-element="header">{{ $g_pillars['subheader'] }}</x-eyebrow>
        @endif

        @if (!empty($g_pillars['header']))
          <h2 data-gsap-element="header" class="text-h3 mt-2">
            {{ $g_pillars['header'] }}
            @if (!empty($g_pillars['header_accent']))
              <span class="__accent block">{{ $g_pillars['header_accent'] }}</span>
            @endif
          </h2>
        @endif

        @if (!empty($g_pillars['text']))
          <div data-gsap-element="txt" class="__intro m-header">{!! $g_pillars['text'] !!}</div>
        @endif
      </div>
    @endif

    @if (!empty($r_pillars))
      <div class="__cards grid grid-cols-1 gap-8 sm:grid-cols-2 lg:col-span-2">
        @foreach ($r_pillars as $item)
          <article data-gsap-element="stagger" class="__card relative overflow-hidden radius p-8 pt-10">
            @if ($blockers)
              <span class="__icon __icon--cross relative flex size-14 items-center justify-center rounded-full" aria-hidden="true">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12" /></svg>
              </span>
            @elseif (!empty($item['icon']))
              <span class="__icon relative flex size-14 items-center justify-center rounded-full">
                {!! wp_get_attachment_image($item['icon']['ID'], 'thumbnail', false, ['class' => 'size-7 object-contain', 'alt' => '']) !!}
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
