<!--- vision -->

@if (!empty($block->preview))
@include('blocks.previews.preview-vision')
@else

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-vision relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  <div class="__wrapper c-main">
    @if (!empty($g_vision['header']) || !empty($g_vision['text']))
      <div class="__top c-narrow text-center">
        @if (!empty($g_vision['subheader']))
          <x-eyebrow data-gsap-element="header">{{ $g_vision['subheader'] }}</x-eyebrow>
        @endif

        @if (!empty($g_vision['header']))
          <h2 data-gsap-element="header" class="text-h2 mt-2">
            {{ $g_vision['header'] }}
            @if (!empty($g_vision['header_accent']))
              <span class="__accent block">{{ $g_vision['header_accent'] }}</span>
            @endif
          </h2>
        @endif

        @if (!empty($g_vision['text']))
          <div data-gsap-element="txt" class="__intro m-header mx-auto lg:w-8/12">{!! $g_vision['text'] !!}</div>
        @endif
      </div>
    @endif

    @if (!empty($r_vision))
      <div class="__panels mt-12 grid grid-cols-1 gap-6 lg:mt-16 lg:grid-cols-2">
        @foreach ($r_vision as $item)
          <article data-gsap-element="stagger" class="__panel order{{ $loop->iteration }} relative flex flex-col radius-img p-8 sm:p-10 lg:p-14">
            {{-- zdjęcie na zewnętrznym rogu panelu: pierwszy panel lewy róg, drugi prawy --}}
            <x-face-ring :image="$item['image'] ?? null" :name="$item['image_name'] ?? null" @class([
              '__face absolute -top-4 z-10 size-16 lg:-top-8 lg:size-24 2xl:-top-12',
              '-left-4 lg:-left-8 2xl:-left-12' => $loop->odd,
              '-right-4 lg:-right-8 2xl:-right-12' => $loop->even,
            ]) />

            <div class="__label relative flex items-center gap-4">
              <span class="__num text-h7 flex size-12 items-center justify-center rounded-full">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              @if (!empty($item['label']))
                <x-eyebrow class="__name">{{ $item['label'] }}</x-eyebrow>
              @endif
            </div>

            @if (!empty($item['header']))
              <h3 class="text-h3 relative mt-auto pt-16 text-white">{{ $item['header'] }}</h3>
            @endif

            @if (!empty($item['text']))
              <div class="__txt relative mt-4 text-white/75">{!! $item['text'] !!}</div>
            @endif
          </article>
        @endforeach
      </div>
    @endif

    @if (!empty($r_gains))
      <div data-gsap-element="txt" class="__gains mt-6 radius-img p-8 lg:p-14">
        @if (!empty($g_vision['gains_header']))
          <h3 class="text-h6 mb-6 text-white">{{ $g_vision['gains_header'] }}</h3>
        @endif

        <ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
          @foreach ($r_gains as $item)
            @if (!empty($item['header']))
              <li class="flex items-center gap-3 text-white">
                <span class="__check flex size-8 shrink-0 items-center justify-center rounded-full" aria-hidden="true">
                  <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                </span>
                {{ $item['header'] }}
              </li>
            @endif
          @endforeach
        </ul>
      </div>
    @endif
  </div>
</section>

@endif
