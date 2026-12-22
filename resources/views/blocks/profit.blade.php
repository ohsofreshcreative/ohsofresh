<!--- profit -->

@if (!empty($block->preview))
@include('blocks.previews.preview-profit')
@else

@php
  $countAttributes = fn ($item) => !empty($item['count'])
    ? sprintf(
        'data-count data-count-prefix="%s" data-count-value="%s" data-count-decimals="%d" data-count-separator="%s" data-count-suffix="%s"',
        e($item['count']['prefix']),
        e($item['count']['value']),
        $item['count']['decimals'],
        e($item['count']['separator']),
        e($item['count']['suffix'])
      )
    : '';
@endphp

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-profit relative overflow-clip -smt', "is-{$variant}",
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  @if ($variant === 'scroll')
    {{-- B: liczby po kolei, sekcja zatrzymuje się na ekranie (od lg, gdy animacje są włączone) --}}
    <div class="__track in-[.is-pinned]:h-[calc(var(--count)*70vh+100vh)]" style="--count: {{ count($r_profit) }}" data-profit-scroll>
      <div class="__stage relative in-[.is-pinned]:sticky in-[.is-pinned]:top-0 in-[.is-pinned]:flex in-[.is-pinned]:h-svh in-[.is-pinned]:items-center in-[.is-pinned]:pt-30 in-[.is-pinned]:pb-16">
        <div class="__wrapper c-main relative z-10 grid w-full grid-cols-1 gap-12 lg:grid-cols-12 lg:items-center lg:gap-10">
          <div class="__intro lg:col-span-5">
            @include('partials.profit-header')

            @if (count($r_profit) > 1)
              <div class="mt-12 hidden items-center gap-4 text-sm text-white/50 in-[.is-pinned]:flex" aria-hidden="true">
                <span class="font-header text-white" data-profit-current>01</span>
                <span class="relative h-px w-32 overflow-hidden bg-white/15">
                  <span class="absolute inset-0 origin-left scale-x-[var(--progress,0)] bg-primary"></span>
                </span>
                <span>{{ sprintf('%02d', count($r_profit)) }}</span>
              </div>
            @endif
          </div>

          @if (!empty($r_profit))
            <ul class="__slides relative space-y-16 lg:col-span-7 in-[.is-pinned]:min-h-[420px] in-[.is-pinned]:self-stretch">
              @foreach ($r_profit as $item)
                <li class="__slide relative" data-profit-slide>
                  <div class="__big font-header text-[clamp(88px,14vw,230px)] leading-[0.9] !font-semibold tracking-[-0.05em] tabular-nums" {!! $countAttributes($item) !!}>{{ $item['number'] }}</div>
                  @if (!empty($item['note']))
                    <div class="mt-5 max-w-md text-lg text-white/70 lg:text-xl">{{ $item['note'] }}</div>
                  @endif
                  @if (!empty($item['client']))
                    <div class="mt-3 text-sm font-semibold uppercase tracking-wider text-white/40">{{ $item['client'] }}</div>
                  @endif
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>

  @elseif ($variant === 'compare')
    {{-- C: każda liczba jako para pasków „przed / po” --}}
    <div class="__wrapper c-main relative z-10">
      <div class="lg:w-8/12">
        @include('partials.profit-header')
      </div>

      @if (!empty($r_profit))
        <ul class="__rows mt-14 border-b border-white/10 lg:mt-24">
          @foreach ($r_profit as $item)
            <li data-profit-reveal class="__row grid grid-cols-1 gap-5 border-t border-white/10 py-7 lg:grid-cols-12 lg:items-center lg:gap-10 lg:py-9">
              <div class="lg:col-span-3">
                <div class="text-white/80 lg:text-lg">{{ $item['note'] }}</div>
                @if (!empty($item['client']))
                  <div class="mt-1.5 text-xs font-semibold uppercase tracking-wider text-white/40">{{ $item['client'] }}</div>
                @endif
              </div>

              <div class="lg:col-span-6" aria-hidden="true">
                @if (!empty($item['ratio']))
                  <div class="space-y-2.5">
                    <div class="flex items-center gap-4">
                      <span class="w-10 shrink-0 text-xs text-white/40">przed</span>
                      <div class="flex-1"><div class="h-2.5 origin-left scale-x-0 transition-transform duration-1200 ease-[cubic-bezier(0.65,0,0.35,1)] in-[.is-visible]:scale-x-100 motion-reduce:transition-none rounded-full bg-white/20 delay-200" style="width: {{ round(100 / $item['ratio'], 2) }}%"></div></div>
                    </div>
                    <div class="flex items-center gap-4">
                      <span class="w-10 shrink-0 text-xs text-white/40">po</span>
                      <div class="flex-1"><div class="h-2.5 w-full origin-left scale-x-0 transition-transform duration-1200 ease-[cubic-bezier(0.65,0,0.35,1)] in-[.is-visible]:scale-x-100 motion-reduce:transition-none rounded-full bg-linear-to-r from-(--tone)/50 to-(--tone) delay-600"></div></div>
                    </div>
                  </div>
                @elseif (!empty($item['ticks']))
                  <div class="__ticks flex gap-1">
                    @for ($i = 0; $i < $item['ticks']; $i++)
                      <span class="h-6 flex-1 rounded-sm" style="--i: {{ $i }}"></span>
                    @endfor
                  </div>
                @endif
              </div>

              <div class="font-header text-[clamp(40px,4vw,58px)] leading-[1.1] !font-medium tracking-tight text-white tabular-nums lg:col-span-3 lg:text-right" {!! $countAttributes($item) !!}>{{ $item['number'] }}</div>
            </li>
          @endforeach
        </ul>
      @endif
    </div>

  @else
    {{-- A: panel wyników z wykresami --}}
    <div class="__wrapper c-main relative z-10">
      <div class="flex flex-col gap-10 lg:flex-row lg:items-center lg:justify-between">
        <div class="lg:w-8/12">
          @include('partials.profit-header')
        </div>

        <x-face-ring :image="$g_profit['face'] ?? null" :name="$g_profit['face_name'] ?? null" class="relative ml-3 size-16 shrink-0 text-primary lg:mr-8 lg:ml-0 lg:size-24" />
      </div>

      @if (!empty($r_profit))
        <ul class="__tiles mt-14 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:mt-10 lg:grid-cols-3 lg:gap-5">
          @foreach ($r_profit as $item)
            <li data-profit-reveal @class([
              '__tile relative flex min-h-[260px] flex-col overflow-hidden rounded-3xl border border-white/[0.07] p-6 lg:min-h-[320px] lg:p-8',
              'lg:col-span-2' => in_array($loop->index % 4, [0, 3]),
              'min-h-[380px]' => !empty($item['rings']),
            ])>
              <div class="flex items-start justify-between gap-6">
                <div class="max-w-[260px] text-sm text-white/55">{{ $item['note'] }}</div>
                @if (!empty($item['client']))
                  <span class="flex shrink-0 items-center gap-2 rounded-full border border-white/10 bg-white/[0.04] py-1 pl-2.5 pr-3 text-xs font-semibold tracking-wide text-white/80">
                    <span class="__live size-1.5 rounded-full bg-(--tone)" aria-hidden="true"></span>
                    {{ $item['client'] }}
                  </span>
                @else
                  <span class="__live mt-1 size-2 shrink-0 rounded-full bg-(--tone)" aria-hidden="true"></span>
                @endif
              </div>

              <div class="mt-4 flex items-center gap-4">
                <div class="font-header text-[clamp(44px,4.6vw,68px)] leading-[1.1] !font-medium tracking-tight text-white tabular-nums" {!! $countAttributes($item) !!}>{{ $item['number'] }}</div>
                @if (!empty($item['chart']))
                  <span class="__up grid size-9 shrink-0 place-items-center rounded-full bg-(--tone)/15 text-(--tone) ring-1 ring-(--tone)/30 lg:size-10" aria-hidden="true">
                    <x-icon.arrow-up class="size-3.5 -rotate-135" />
                  </span>
                @endif
              </div>

              @if (!empty($item['chart']))
                @php($gradient = wp_unique_id('profit-chart-'))
                <div class="mt-auto pt-10" aria-hidden="true">
                  <div class="relative h-32 lg:h-40">
                    {{-- siatka --}}
                    <div class="absolute inset-0 flex flex-col justify-between">
                      @for ($i = 0; $i < 5; $i++)
                        <span class="border-t border-white/[0.05]"></span>
                      @endfor
                    </div>

                    {{-- moment wdrożenia --}}
                    <div class="absolute inset-y-0 border-l border-dashed border-white/20" style="left: {{ round($item['chart']['start'] / 3, 2) }}%">
                      <span class="absolute -top-7 left-0 -translate-x-1/2 whitespace-nowrap rounded-full border border-white/10 bg-background-dark px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-white/60">wdrożenie</span>
                    </div>

                    {{-- poziom sprzed wdrożenia --}}
                    <div class="absolute inset-x-0 border-t border-dashed border-white/25" style="top: {{ $item['chart']['before'] }}%">
                      <span class="absolute -top-5 left-0 text-[10px] font-semibold uppercase tracking-wider text-white/35">wcześniej</span>
                    </div>

                    <div class="__plot absolute inset-0 [clip-path:inset(-24px_100%_-24px_-24px)] transition-[clip-path] delay-300 duration-1800 ease-[cubic-bezier(0.65,0,0.35,1)] in-[.is-visible]:[clip-path:inset(-24px)] motion-reduce:transition-none">
                      <svg class="__area absolute inset-0 size-full" viewBox="0 0 300 100" preserveAspectRatio="none">
                        <defs>
                          <linearGradient id="{{ $gradient }}-area" x1="0" x2="1" y1="0" y2="0">
                            <stop offset="0" style="stop-color: var(--tone); stop-opacity: 0.08" />
                            <stop offset="{{ round($item['chart']['start'] / 300, 2) }}" style="stop-color: var(--tone); stop-opacity: 0.12" />
                            <stop offset="1" style="stop-color: var(--tone); stop-opacity: 0.6" />
                          </linearGradient>
                        </defs>
                        <path d="{{ $item['chart']['area'] }}" fill="url(#{{ $gradient }}-area)" />
                      </svg>
                      <svg class="absolute inset-0 size-full overflow-visible drop-shadow-[0_0_10px_var(--tone)]" viewBox="0 0 300 100" preserveAspectRatio="none">
                        <defs>
                          <linearGradient id="{{ $gradient }}-line" x1="0" x2="1" y1="0" y2="0">
                            <stop offset="0" style="stop-color: var(--tone); stop-opacity: 0.3" />
                            <stop offset="{{ round($item['chart']['start'] / 300, 2) }}" style="stop-color: var(--tone); stop-opacity: 0.45" />
                            <stop offset="1" style="stop-color: var(--tone)" />
                          </linearGradient>
                        </defs>
                        <path class="fill-none" d="{{ $item['chart']['line'] }}" stroke="url(#{{ $gradient }}-line)" stroke-width="3" stroke-linecap="round" vector-effect="non-scaling-stroke" />
                      </svg>
                    </div>

                    {{-- skok: od poziomu sprzed wdrożenia do obecnego --}}
                    <span class="__gain absolute right-0 w-0.5 origin-bottom scale-y-0 rounded-full bg-linear-to-t from-(--tone)/0 to-(--tone) transition-transform delay-1800 duration-700 ease-out in-[.is-visible]:scale-y-100 motion-reduce:transition-none" style="top: {{ $item['chart']['end'] }}%; bottom: {{ 100 - $item['chart']['before'] }}%"></span>

                    {{-- aktualny poziom --}}
                    <span class="__dot absolute right-0 size-3.5 translate-x-1/2 -translate-y-1/2 scale-0 rounded-full border-2 border-white bg-(--tone) opacity-0 transition duration-500 delay-1900 in-[.is-visible]:scale-100 in-[.is-visible]:opacity-100 motion-reduce:transition-none" style="top: {{ $item['chart']['end'] }}%"></span>
                  </div>
                  <div class="mt-3 flex justify-between text-xs text-white/35">
                    <span>przed</span>
                    <span>po</span>
                  </div>
                </div>
              @elseif (!empty($item['rings']))
                {{-- lata współpracy jako słoje drzewa: jeden pierścień na rok --}}
                <div class="__rings pointer-events-none absolute -z-10 -bottom-40 -right-24 size-[380px] lg:-bottom-64 lg:-right-16 lg:size-[620px]" style="--n: {{ count($item['rings']['paths']) }}" aria-hidden="true">
                  <svg class="size-full overflow-visible" viewBox="0 0 200 200">
                    @foreach ($item['rings']['paths'] as $path)
                      <path d="{{ $path }}" pathLength="1" style="--i: {{ $loop->index }}" />
                    @endforeach
                  </svg>
                  <span class="__now absolute size-3.5 -translate-x-1/2 -translate-y-1/2 scale-0 rounded-full border-2 border-white bg-(--tone) opacity-0 transition duration-500 in-[.is-visible]:scale-100 in-[.is-visible]:opacity-100 motion-reduce:transition-none" style="left: {{ $item['rings']['now']['x'] }}%; top: {{ $item['rings']['now']['y'] }}%">
                    <span class="absolute bottom-full left-1/2 mb-2 -translate-x-1/2 whitespace-nowrap rounded-full border border-white/10 bg-background-dark px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-white/70">dziś</span>
                  </span>
                </div>
                <div class="relative mt-auto hidden pt-10 text-xs text-white/40 lg:block">każdy pierścień to rok współpracy</div>
              @endif
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  @endif
</section>

@endif
