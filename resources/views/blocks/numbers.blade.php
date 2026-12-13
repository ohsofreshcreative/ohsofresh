@if (!empty($block->preview))
@include('blocks.previews.preview-numbers')
@else

@php
// Pełne nazwy klas (nie sklejane), żeby Tailwind je wykrył przy buildzie.
$gridClass = match (min(count($r_numbers ?? []), 5)) {
	1 => 'grid-cols-1',
	2 => 'grid-cols-1 sm:grid-cols-2',
	3 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
	5 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-5',
	default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
};
@endphp

<!--- numbers -->

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-numbers relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main">
		@if (!empty($header))
		<h2 data-gsap-element="header" class="text-h2">{{ $header }}</h2>
		@endif

		@if (!empty($r_numbers))
		<div class="grid {{ $gridClass }} gap-6 mt-14">
			@foreach ($r_numbers as $item)
			<div data-gsap-element="stagger" class="__card relative isolate overflow-hidden radius border border-white/10 bg-background-dark p-8 lg:p-10">
				@if (!empty($item['title']))
				<p class="__value font-header font-semibold text-h2">{{ $item['title'] }}</p>
				@endif
				@if (!empty($item['txt']))
				<p class="__txt mt-6">{{ $item['txt'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
		@endif
	</div>

</section>

@endif
