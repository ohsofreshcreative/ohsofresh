<!--- ticker -->

@if (!empty($block->preview))
@include('blocks.previews.preview-ticker')
@else

<section
  data-gsap-anim="section"
  @if (!empty($section_id)) id="{{ $section_id }}" @endif
  @class([ 'b-ticker relative -smt',
  $sectionClass => filled($sectionClass),
  $section_class => filled($section_class),
  $background => filled($background) && $background !== 'none',
  ])>

  @if (!empty($r_ticker))
    <div class="__band overflow-hidden border-y border-white/10 bg-background-dark py-7">
      <div class="__track flex w-max">
        {{-- 4 kopie: animacja przesuwa o połowę toru, więc pasek nie kończy się na szerokich ekranach --}}
        @for ($copy = 0; $copy < 4; $copy++)
          <ul class="__list flex shrink-0 items-center" @if ($copy) aria-hidden="true" @endif>
            @foreach ($r_ticker as $item)
              <li class="__item flex items-center whitespace-nowrap font-header text-h6 font-semibold text-white">
                <span class="px-10">{{ $item['header'] }}</span>
                <span class="__dot size-2.5 rounded-full bg-primary" aria-hidden="true"></span>
              </li>
            @endforeach
          </ul>
        @endfor
      </div>
    </div>
  @endif
</section>

@endif
