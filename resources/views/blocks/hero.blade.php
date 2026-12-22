<!-- hero --->

@if (!empty($block->preview))
@include('blocks.previews.preview-hero')
@else

@php($hero_uid = wp_unique_id('hero-'))

<section
    data-gsap-anim="section"
    @if(!empty($section_id)) id="{{ $section_id }}" @endif
    @class([ 'b-hero relative min-h-svh -spt overflow-visible lg:h-screen' ,
    $sectionClass=> filled($sectionClass),
    $section_class => filled($section_class),
    $background => filled($background) && $background !== 'none',
    ])>

    @if (!empty($g_hero['video']) || !empty($g_hero['image']))
    <div class="__video-wrapper absolute inset-x-0 top-0 h-[40svh] sm:h-full overflow-hidden z-0" id="{{ $hero_uid }}-video-wrapper">

        @if (!empty($g_hero['video']))
        <video class="absolute inset-0 w-full h-full object-cover" id="{{ $hero_uid }}-video" autoplay loop muted playsinline>
            <source src="{{ $g_hero['video'] }}" type="video/mp4">
        </video>
        @endif

        @if (!empty($g_hero['image']))
        <x-picture
            :image="$g_hero['image']"
            class="video-fallback absolute inset-0 w-full h-full object-cover transition-[opacity,visibility] duration-300 ease-in-out"
            loading="eager"
            fetchpriority="high" />
        @endif

    </div>
    @endif


    {{-- treść i filary wyśrodkowane razem, filary na pełną szerokość kontenera --}}
    <div class=" __wrapper c-main relative z-10 flex h-full flex-col justify-center">
        <div class="__content relative flex flex-col w-full md:w-10/12 lg:w-6/12 z-20">
			{{-- H1 z pola „Treść” na górze, „Tytuł” pod nim jako lead --}}
			@if (!empty($g_hero['text']))
            <div data-gsap-element="header" class="text-white">
                {!! $g_hero['text'] !!}
            </div>
			@endif
			@if (!empty($g_hero['title']))
            <p data-gsap-element="text" class="mt-5 text-white/75 lg:w-10/12">
                {{ $g_hero['title'] }}
            </p>
			@endif

            <div class="inline-buttons m-btn">
                @if (!empty($g_hero['button1']))
                <x-button
                    :href="$g_hero['button1']['url']"
                    variant="primary"
                    class=""
                    data-gsap-element="btn">
                    {{ $g_hero['button1']['title'] }}
                </x-button>
                @endif

                @if (!empty($g_hero['button2']))
                <x-button
                    :href="$g_hero['button2']['url']"
                    variant="outline"
                    class=""
                    data-gsap-element="btn">
                    {{ $g_hero['button2']['title'] }}
                </x-button>
                @endif
            </div>
        </div>

        @if (!empty($r_hero))
        <ol data-gsap-element="text" class="__pillars relative z-20 mt-12 grid grid-cols-2 gap-x-6 gap-y-6 pt-6 lg:mt-20 lg:grid-cols-4 lg:gap-x-10">
            @foreach ($r_hero as $item)
            <li>
                <x-eyebrow>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</x-eyebrow>
                @if (!empty($item['header']))
                <span class="text-h7 mt-1 block text-white">{{ $item['header'] }}</span>
                @endif
                @if (!empty($item['note']))
                <span class="mt-1 block text-white/60">{{ $item['note'] }}</span>
                @endif
            </li>
            @endforeach
        </ol>
        @endif
    </div>

    @if (!empty($g_hero['video']))
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const video   = document.getElementById('{{ $hero_uid }}-video');
        const wrapper = document.getElementById('{{ $hero_uid }}-video-wrapper');
        if (!video || !wrapper) return;

        const markPlaying = () => wrapper.classList.add('is-playing');
        video.addEventListener('canplay', markPlaying, { once: true });
        video.addEventListener('playing', markPlaying, { once: true });

        const tryPlay = video.play?.();
        if (tryPlay && typeof tryPlay.catch === 'function') {
            tryPlay.catch(() => {});
        }
    });
    </script>
    @endif

</section>

@endif
