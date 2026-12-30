<!--- case --->

@if (!empty($block->preview))
@include('blocks.previews.preview-case')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-case relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main">
		{{-- nagłówek tylko dla czytników ekranu: numery i nagłówki części mówią wystarczająco --}}
		@if (!empty($g_case['header']))
		<h2 class="sr-only">{{ $g_case['header'] }}</h2>
		@endif

		@if (!empty($sections))
		@php
		$pair = count($sections) === 2;
		// Pełne nazwy klas (nie sklejane), żeby Tailwind je wykrył przy buildzie.
		$spans = $pair ? ['lg:col-span-5', 'lg:col-span-6'] : [];
		@endphp
		<div @class(['__parts grid grid-cols-1 gap-10', 'lg:grid-cols-12 lg:gap-0' => $pair, 'lg:grid-cols-3 lg:gap-16' => count($sections) >= 3])>
			@foreach ($sections as $section)
			@if ($pair && $loop->last)
			{{-- łącznik „wyzwanie → rozwiązanie” --}}
			<div class="__link relative flex justify-center lg:col-span-1" aria-hidden="true">
				<span class="__circle relative z-10 flex size-14 items-center justify-center rounded-full lg:mt-16">
					<svg class="size-5 rotate-90 lg:rotate-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
				</span>
			</div>
			@endif

			<div data-gsap-element="txt" @class(['__part', $spans[$loop->index] ?? ''])>
				<div class="__num text-h1">{{ sprintf('%02d', $loop->iteration) }}</div>
				@if (!empty($section['header']))
				<h3 class="text-h3 mt-4 text-white">{{ $section['header'] }}</h3>
				@endif
				@if (!empty($section['text']))
				<div class="__txt mt-6 space-y-4">{!! $section['text'] !!}</div>
				@endif
			</div>
			@endforeach
		</div>
		@endif

		@php
		$note = $confidential && (!empty($scroll) || !empty($g_case['image']) || !empty($g_case['image2']));
		@endphp

		@if ($note)
		<div data-gsap-element="txt" class="__note mt-14 flex w-full flex-col gap-5 radius px-5 py-5 lg:flex-row lg:items-center lg:justify-between lg:px-6">
			<div class="flex flex-col items-start gap-4 lg:flex-row lg:items-center">
				<span class="__lock flex size-10 shrink-0 items-center justify-center rounded-full" aria-hidden="true">
					<svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4" /></svg>
				</span>
				<div>
					<div class="font-header font-semibold text-white">Chronimy poufność klienta</div>
					<p class="m-0 text-white/70">Ekrany odwzorowują funkcje systemu. Dane i wygląd zmieniliśmy ze względu na poufność.</p>
				</div>
			</div>
			<x-button :href="$contact_url" variant="underline" class="shrink-0 self-start lg:self-auto">Umów bezpłatną konsultację →</x-button>
		</div>
		@endif

		@if (!empty($scroll))
		{{-- animacja: strona przewija się w przeglądarce i równolegle w telefonie --}}
		<div data-case-scroll data-gsap-element="img" @class(['__scroll relative overflow-hidden radius-img px-[5%] pt-[5%] pb-20 md:pb-[7%]', $note ? 'mt-6' : 'mt-14'])>
			<div @class(['__browser relative overflow-hidden rounded-lg md:rounded-2xl', 'md:w-[88%]' => !empty($scroll_mobile)])>
				<div class="__bar flex h-6 items-center gap-1.5 px-3 md:h-11 md:gap-2 md:px-5" aria-hidden="true">
					<span class="__dot size-1.5 rounded-full md:size-3"></span>
					<span class="__dot size-1.5 rounded-full md:size-3"></span>
					<span class="__dot size-1.5 rounded-full md:size-3"></span>
				</div>
				<div data-case-view class="__view relative aspect-[16/10] overflow-hidden">
					@if (!empty($g_case['scroll_video']['url']))
					<video
						data-case-video
						src="{{ $g_case['scroll_video']['url'] }}"
						poster="{{ $scroll['url'] }}"
						aria-label="{{ $scroll['alt'] ?: 'Strona główna – ' . get_the_title() }}"
						muted
						loop
						playsinline
						preload="none"
						class="block size-full object-cover object-top"></video>
					@else
					<img
						data-case-page
						src="{{ $scroll['url'] }}"
						width="{{ $scroll['width'] }}"
						height="{{ $scroll['height'] }}"
						alt="{{ $scroll['alt'] ?: 'Strona główna – ' . get_the_title() }}"
						loading="lazy"
						decoding="async"
						class="block h-auto w-full max-w-none">
					<span data-case-thumb class="__thumb absolute top-0 right-1 h-[10%] w-1 rounded-full md:w-1.5" aria-hidden="true"></span>
					@endif
				</div>
			</div>

			@if (!empty($scroll_mobile))
			<div class="__phone absolute right-[5%] bottom-10 w-[25%] md:bottom-[5%] md:w-[19%]">
				<div data-case-view class="__view relative aspect-[390/844] overflow-hidden">
					@if (!empty($g_case['scroll_mobile_video']['url']))
					<video
						data-case-video
						src="{{ $g_case['scroll_mobile_video']['url'] }}"
						poster="{{ $scroll_mobile['url'] }}"
						aria-label="{{ $scroll_mobile['alt'] ?: 'Wersja mobilna – ' . get_the_title() }}"
						muted
						loop
						playsinline
						preload="none"
						class="block size-full object-cover object-top"></video>
					@else
					<img
						data-case-page
						src="{{ $scroll_mobile['url'] }}"
						width="{{ $scroll_mobile['width'] }}"
						height="{{ $scroll_mobile['height'] }}"
						alt="{{ $scroll_mobile['alt'] ?: 'Wersja mobilna – ' . get_the_title() }}"
						loading="lazy"
						decoding="async"
						class="block h-auto w-full max-w-none">
					@endif
				</div>
				<span class="__island absolute left-1/2 -translate-x-1/2 rounded-full" aria-hidden="true"></span>
			</div>
			@endif

			<button type="button" data-case-toggle hidden class="__toggle absolute bottom-5 left-[5%] size-11 cursor-pointer place-items-center rounded-full text-white" aria-label="Zatrzymaj animację">
				<svg class="__pause size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="5" y="4" width="5" height="16" rx="1" /><rect x="14" y="4" width="5" height="16" rx="1" /></svg>
				<svg class="__play size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 4l13 8-13 8z" /></svg>
			</button>
		</div>
		@endif

		@if (!empty($g_case['image']))
		<x-picture :image="$g_case['image']" data-gsap-element="img" :figureClass="'__img m-0 overflow-hidden radius-img ' . ($note ? 'mt-6' : 'mt-14')" class="h-auto w-full object-cover" />
		@endif

		@if (!empty($g_case['image2']))
		<x-picture :image="$g_case['image2']" data-gsap-element="img" :figureClass="'__img m-0 overflow-hidden radius-img ' . ($note && empty($g_case['image']) ? 'mt-6' : 'mt-14')" class="h-auto w-full object-cover" />
		@endif
	</div>
</section>

@endif
