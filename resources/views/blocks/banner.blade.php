<!-- banner --->

@if (!empty($block->preview))
@include('blocks.previews.preview-banner')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-banner relative -spt overflow-visible' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if (!empty($g_banner['image']))
	<x-picture :image="$g_banner['image']" figureClass="absolute inset-x-0 top-0 w-full h-[40svh] sm:h-full z-0 m-0" class="w-full h-full object-cover" />
	@endif

	@if (!empty($g_banner['video']) || !empty($g_banner['image']))
	<div class="__overlay absolute inset-x-0 top-0 h-[40svh] sm:h-full z-1 pointer-events-none" aria-hidden="true"></div>
	@endif

<!-- 	@if (!empty($g_banner['video']) || !empty($g_banner['image']))
	<div class="absolute inset-0 z-1 pointer-events-none" style="background: linear-gradient(0deg, rgba(21, 25, 35, 0.85) 0%, rgba(21, 25, 35, 0) 60%), linear-gradient(90deg, rgba(21, 25, 35, 1) 0%, rgba(21, 25, 35, 0) 100%);"></div>
	@endif -->

	<div class=" __wrapper c-main relative z-10">
        <div class="__content relative flex flex-col justify-center w-full md:w-10/12 lg:w-6/12 z-20 pt-16 sm:pt-48 pb-48 sm:pb-62">
			{{-- w realizacjach nazwa firmy na żółto --}}
			<p data-gsap-element="header" @class(['text-h6', '!text-brand-yellow' => is_singular('works'), 'text-white/20' => !is_singular('works')])>
				{{ $g_banner['title'] }}
			</p>
			<h1 data-gsap-element="header" class="text-h2 text-white mt-2">
				{{ $g_banner['header'] }}
			</h1>
			@if (!empty($g_banner['text']))
            {{-- w realizacjach opis w kolorze tekstu strony (jak w bloku project), gdzie indziej biały --}}
            <div data-gsap-element="text" @class(['mt-4', 'text-white' => !is_singular('works')])>
                {!! $g_banner['text'] !!}
            </div>
			@endif

			<div class="inline-buttons m-btn">
				@if (!empty($g_banner['button1']))
				<x-button
					:href="$g_banner['button1']['url']"
					:target="$g_banner['button1']['target'] ?? '_self'"
					:rel="($g_banner['button1']['target'] ?? '') === '_blank' ? 'noopener noreferrer' : null"
					variant="primary"
					class=""
					data-gsap-element="btn">
					{{ $g_banner['button1']['title'] }}
				</x-button>
				@endif

				@if (!empty($g_banner['button2']))
				<x-button
					:href="$g_banner['button2']['url']"
					:target="$g_banner['button2']['target'] ?? '_self'"
					:rel="($g_banner['button2']['target'] ?? '') === '_blank' ? 'noopener noreferrer' : null"
					variant="outline"
					class=""
					data-gsap-element="btn">
					{{ $g_banner['button2']['title'] }}
				</x-button>
				@endif
			</div>
		</div>
	</div>

</section>

@endif
