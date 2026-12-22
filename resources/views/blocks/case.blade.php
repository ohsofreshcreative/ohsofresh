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

		@if (!empty($g_case['image']))
		<x-picture :image="$g_case['image']" data-gsap-element="img" figureClass="__img m-0 mt-14 overflow-hidden radius-img" class="h-auto w-full object-cover" />
		@endif

		@if (!empty($g_case['image2']))
		<x-picture :image="$g_case['image2']" data-gsap-element="img" figureClass="__img m-0 mt-14 overflow-hidden radius-img" class="h-auto w-full object-cover" />
		@endif
	</div>
</section>

@endif
