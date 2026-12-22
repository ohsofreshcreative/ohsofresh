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
		$note = $confidential && (!empty($g_case['image']) || !empty($g_case['image2']));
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

		@if (!empty($g_case['image']))
		<x-picture :image="$g_case['image']" data-gsap-element="img" :figureClass="'__img m-0 overflow-hidden radius-img ' . ($note ? 'mt-6' : 'mt-14')" class="h-auto w-full object-cover" />
		@endif

		@if (!empty($g_case['image2']))
		<x-picture :image="$g_case['image2']" data-gsap-element="img" :figureClass="'__img m-0 overflow-hidden radius-img ' . ($note && empty($g_case['image']) ? 'mt-6' : 'mt-14')" class="h-auto w-full object-cover" />
		@endif
	</div>
</section>

@endif
