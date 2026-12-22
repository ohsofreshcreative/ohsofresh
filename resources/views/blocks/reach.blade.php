<!--- reach --->

@if (!empty($block->preview))
@include('blocks.previews.preview-reach')
@else

<section
  data-gsap-anim="section"
  @if(!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-reach relative -smt' ,
  $sectionClass=> filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  <div class="__wrapper c-main">
    <div class="__card relative isolate overflow-hidden radius-img bg-background-dark px-6 py-16 sm:px-10 lg:px-16 lg:py-24">
      @if (!empty($g_reach['image']))
        <figure class="absolute inset-0 -z-10 m-0" aria-hidden="true">
          {!! wp_get_attachment_image($g_reach['image']['ID'], 'full', false, ['class' => 'absolute inset-0 h-full w-full object-cover object-right', 'alt' => '', 'loading' => 'lazy', 'sizes' => '(min-width: 1376px) 1376px, 100vw']) !!}
        </figure>
      @endif

      <div class="__overlay pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

      <div class="__content max-w-xl">
        @if (!empty($g_reach['header']))
          <h2 data-gsap-element="header" class="text-h2 text-white">{{ $g_reach['header'] }}</h2>
        @endif

        @if (!empty($g_reach['text']))
          <div data-gsap-element="txt" class="__txt mt-6 text-white/75">{!! $g_reach['text'] !!}</div>
        @endif

        @if (!empty($g_reach['button']))
          <div class="inline-buttons m-btn">
            <x-button :href="$g_reach['button']['url']" variant="primary" data-gsap-element="btn">
              {{ $g_reach['button']['title'] }}
            </x-button>
          </div>
        @endif
      </div>
    </div>
  </div>
</section>

@endif
