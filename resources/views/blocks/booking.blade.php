<!--- booking -->

@if (!empty($block->preview))
@include('blocks.previews.preview-booking')
@else

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-booking relative -smt overflow-hidden',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  @if (!empty($g_booking['image']))
    <x-picture :image="$g_booking['image']" figureClass="absolute inset-0 z-0 m-0" class="h-full w-full object-cover object-right" />
  @endif
  <div class="__overlay pointer-events-none absolute inset-0 z-1" aria-hidden="true"></div>

  <div class="__wrapper c-main relative z-10 grid grid-cols-1 items-center gap-12 py-20 md:py-32 lg:grid-cols-2 lg:gap-20">
    <div class="__content">
      @if (!empty($g_booking['subheader']))
        <x-eyebrow data-gsap-element="header">{{ $g_booking['subheader'] }}</x-eyebrow>
      @endif

      @if (!empty($g_booking['header']))
        <h2 data-gsap-element="header" class="text-h2 mt-2 text-white">
          {{ $g_booking['header'] }}
          @if (!empty($g_booking['header_accent']))
            <span class="__accent block">{{ $g_booking['header_accent'] }}</span>
          @endif
        </h2>
      @endif

      @if (!empty($g_booking['text']))
        <div data-gsap-element="txt" class="__txt m-header text-white">{!! $g_booking['text'] !!}</div>
      @endif

      @if (!empty($r_booking))
        <ul class="mt-6 space-y-6">
          @foreach ($r_booking as $item)
            <li data-gsap-element="stagger" class="__promise flex items-start gap-4">
              <span class="__icon flex size-7 shrink-0 items-center justify-center rounded-full border border-primary/40 bg-primary/10 text-primary" aria-hidden="true">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
              </span>
              <div>
                @if (!empty($item['header']))
                  <div class="font-header font-semibold text-white">{{ $item['header'] }}</div>
                @endif
                @if (!empty($item['text']))
                  <div class="__txt mt-1 text-sm text-white/80">{!! $item['text'] !!}</div>
                @endif
              </div>
            </li>
          @endforeach
        </ul>
      @endif

      @if (!empty($phone) || !empty($mail))
        <div data-gsap-element="data" class="__contact contact-info m-btn grid gap-3 border-t border-white/15 pt-8">
          @if (!empty($phone))
            <a class="__phone flex w-max items-center !text-xl" href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>
          @endif
          @if (!empty($mail))
            <a class="__mail flex w-max items-center !text-xl" href="mailto:{{ $mail }}">{{ $mail }}</a>
          @endif
        </div>
      @endif
    </div>

    @if (!empty($g_booking['shortcode']))
      <div data-gsap-element="form" class="__form relative">
        {{-- „wiszące” zdjęcie: na mobile nad tytułem, od lg po prawej stronie tytułu --}}
        <x-face-ring :image="$g_booking['face'] ?? null" :name="$g_booking['face_name'] ?? null" class="relative mb-8 ml-3 size-16 text-primary lg:absolute lg:-right-12 lg:-top-20 lg:m-0 lg:size-24" />

        @if (!empty($g_booking['form_title']))
          <h3 class="text-h4 mb-4 !text-primary">{{ $g_booking['form_title'] }}</h3>
        @endif

        {!! do_shortcode($g_booking['shortcode']) !!}

        @if (!empty($g_booking['note']))
          <div class="mt-4 text-sm text-white/60">{{ $g_booking['note'] }}</div>
        @endif
      </div>
    @endif
  </div>
</section>

@endif
