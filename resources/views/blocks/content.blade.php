<!--- content -->

@if (!empty($block->preview))
@include('blocks.previews.preview-content')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-content relative -smt' ,
	'overflow-hidden' => !$showcase,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if ($bgshape)
		<img class="__bg-shape absolute inset-y-0 right-0 w-auto pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/bg-shape.svg" alt="">
	@endif

	<div class="__wrapper c-main relative">

		<div class="__col grid grid-cols-1 lg:grid-cols-2 items-center gap-8 lg:gap-20">
			@if (!empty($g_content['image']) && $showcase)
			<div data-content-scene class="__scene relative isolate order1">
				<div class="__halo absolute inset-0" aria-hidden="true"></div>
				<div class="__frame relative radius-img p-0.5">
					<x-picture :image="$g_content['image']" figureClass="__img relative m-0 overflow-hidden radius-img" class="h-72 sm:h-[504px] w-full object-cover object-[75%_50%]" />
					<div class="__shine pointer-events-none absolute inset-0 radius-img" aria-hidden="true"></div>
				</div>
			</div>
			@elseif (!empty($g_content['image']))
			<x-picture :image="$g_content['image']" data-gsap-element="img" figureClass="__img h-full order1" class="radius-img h-52 sm:h-[504px] max-h-[504px] w-full object-cover" />
			@endif

			<div class="__content order2">
				@if ($showcase)
				@php($words = preg_split('/\s+/u', trim($g_content['header'] ?? ''), -1, PREG_SPLIT_NO_EMPTY))
				<h2 data-content-header class="__header text-h2" style="--words: {{ count($words) }}">
					@foreach ($words as $word)
					<span class="__word" style="--i: {{ $loop->index }}">{{ $word }}</span>
					@endforeach
				</h2>
				@else
				<h2 data-gsap-element="header" class="text-h3">{{ $g_content['header'] }}</h2>
				@endif

				<div data-gsap-element="txt" class="__txt m-header">
					{!! $g_content['text'] !!}
				</div>

				@if (!empty($g_content['button1']) || !empty($g_content['button2']))
				<div class="inline-buttons m-btn">
					@if (!empty($g_content['button1']))
					<x-button
						:href="$g_content['button1']['url']"
						variant="primary"
						class=""
						data-gsap-element="btn">
						{{ $g_content['button1']['title'] }}
					</x-button>
					@endif

					@if (!empty($g_content['button2']))
					<x-button
						:href="$g_content['button2']['url']"
						variant="secondary"
						class=""
						data-gsap-element="btn">
						{{ $g_content['button2']['title'] }}
					</x-button>
					@endif
				</div>
				@endif

			</div>

		</div>
	</div>

</section>

@endif
