<!--- statement -->

@if (!empty($block->preview))
@include('blocks.previews.preview-statement')
@else

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-statement relative overflow-hidden -smt -smb',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  @if (!empty($g_statement['image']))
    <div class="__scene absolute inset-0" data-statement-scene aria-hidden="true">
      {!! wp_get_attachment_image($g_statement['image']['ID'], 'full', false, ['class' => 'absolute inset-0 h-full w-full object-cover max-lg:object-[84%_50%]', 'alt' => '', 'sizes' => '(max-aspect-ratio: 16/9) 180vh, 100vw']) !!}
      {{-- bez canvasu statement.js nie startuje --}}
      @unless ($noglass)
        <canvas class="absolute inset-0 h-full w-full opacity-0 transition-opacity duration-700"></canvas>
      @endunless
      <div class="__overlay absolute inset-0"></div>
    </div>
  @endif

  <div class="__wrapper c-main relative pb-14 pt-24 lg:pb-20 lg:pt-44">
    <div class="__content max-w-4xl">
      @if (!empty($g_statement['subheader']))
        <x-eyebrow data-gsap-element="text" class="!text-[19px]">{{ $g_statement['subheader'] }}</x-eyebrow>
      @endif

      @if (!empty($g_statement['header']))
        <h2 data-gsap-element="header" class="mt-4 !text-[clamp(27px,3.7vw,54px)] !leading-[1.1] !tracking-[-0.03em] text-white">
          {{ $g_statement['header'] }}
          @if (!empty($g_statement['header_accent']))
            <span class="__accent block !font-semibold text-primary">{{ $g_statement['header_accent'] }}</span>
          @endif
        </h2>
      @endif

      @if (!empty($g_statement['text']))
        <div data-gsap-element="txt" class="mt-6 max-w-xl text-white/75 [&>:last-child]:!mb-0">{!! $g_statement['text'] !!}</div>
      @endif

      @if (!empty($g_statement['button']))
        <div data-gsap-element="btn" class="inline-buttons m-btn">
          <x-button :href="$g_statement['button']['url']" variant="primary">{{ $g_statement['button']['title'] }}</x-button>
        </div>
      @endif
    </div>

    @if (!empty($r_statement))
      <ul class="__points mt-16 grid grid-cols-1 gap-8 border-t border-white/15 pt-8 sm:grid-cols-2 lg:mt-28 lg:grid-cols-4 lg:gap-12 lg:pt-10">
        @foreach ($r_statement as $item)
          <li data-gsap-element="stagger">
            {{-- problem mały i przekreślony, korzyść jako nagłówek --}}
            @if (!empty($item['header']))
              <div class="text-sm text-white/45 line-through decoration-primary/70">{{ $item['header'] }}</div>
            @endif
            @if (!empty($item['note']))
              <h3 class="text-h6 mt-2 text-white">{{ $item['note'] }}</h3>
            @endif
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</section>

@endif
