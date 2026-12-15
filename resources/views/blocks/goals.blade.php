<!--- goals -->

@if (!empty($block->preview))
@include('blocks.previews.preview-goals')
@else

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-goals relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  <div class="__wrapper c-main">
    <div class="__top grid grid-cols-1 gap-x-16 gap-y-4 lg:grid-cols-12 lg:items-end">
      <div class="lg:col-span-7">
        @if (!empty($g_goals['subheader']))
          <x-eyebrow data-gsap-element="header">{{ $g_goals['subheader'] }}</x-eyebrow>
        @endif

        @if (!empty($g_goals['header']))
          <h2 data-gsap-element="header" class="text-h2 mt-2">{{ $g_goals['header'] }}</h2>
        @endif
      </div>

      @if (!empty($g_goals['text']))
        <div data-gsap-element="txt" class="lg:col-span-5">{!! $g_goals['text'] !!}</div>
      @endif
    </div>

    @if (!empty($r_goals))
      <ul class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:auto-cols-fr lg:grid-flow-col lg:grid-cols-none lg:gap-5">
        @foreach ($r_goals as $item)
          @continue(empty($item['link']['url']))
          <li data-gsap-element="stagger">
            <a href="{{ $item['link']['url'] }}" @if (!empty($item['link']['target'])) target="{{ $item['link']['target'] }}" @endif class="group relative isolate flex h-full min-h-[clamp(240px,27vw,380px)] flex-col justify-end overflow-hidden radius p-6">
              @if (!empty($item['image']['ID']))
                {!! wp_get_attachment_image($item['image']['ID'], 'large', false, ['class' => 'absolute inset-0 -z-20 size-full object-cover object-[64%_50%] opacity-70 transition-opacity duration-400 group-hover:opacity-100 group-focus-visible:opacity-100', 'sizes' => '(min-width: 1024px) 720px, 100vw', 'loading' => 'lazy', 'alt' => '']) !!}
              @endif
              <span class="__shade absolute inset-0 -z-10" aria-hidden="true"></span>

              <h3 class="text-h5 text-white">{{ $item['header'] }}</h3>
              <span class="mt-2 text-white/60 transition-colors duration-400 group-hover:text-primary group-focus-visible:text-primary">{{ $item['link']['title'] }}</span>
            </a>
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</section>

@endif
