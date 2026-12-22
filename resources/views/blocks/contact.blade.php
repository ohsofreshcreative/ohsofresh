<!--- contact --->

@if (!empty($block->preview))
@include('blocks.previews.preview-contact')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-contact  relative ' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if (!empty($g_contact_1['image']['url']))
		<x-picture :image="$g_contact_1['image']" figureClass="absolute inset-0 m-0 z-0" class="w-full h-full object-cover object-right" />
		@endif

	<div class="__overlay absolute inset-0 z-1 pointer-events-none" aria-hidden="true"></div>

	<div class="__wrapper c-main relative z-2 pt-32 pb-32 md:pt-48 md:pb-32">

		<div class="relative grid grid-cols-1 lg:grid-cols-2 items-center gap-10 z-10">
			<div class="__content flex flex-col justify-between">
				<h2 data-gsap-element="header" class="text-white m-header">{!! $g_contact_1['header'] !!}</h2>
				<a data-gsap-element="txt" class="__phone flex items-center !text-white hover:!text-primary-200 !text-xl w-max mt-6" href="tel:{{ $g_contact_1['phone'] }}">{{ $g_contact_1['phone'] }}</a>
				<a data-gsap-element="txt" class="__mail flex items-center !text-white hover:!text-primary-200 !text-xl w-max mt-4" href="mailto:{{ $g_contact_1['mail'] }}">{{ $g_contact_1['mail'] }}</a>
				<div data-gsap-element="txt" class="__address text-white mt-4">{!! $g_contact_1['address'] !!}</div>

				@if (!empty($g_contact_1['r_contact']))
				<div class="__socials flex flex-wrap items-center gap-3 mt-10">
					@foreach ($g_contact_1['r_contact'] as $social)
						@if (!empty($social['image']) && !empty($social['link']))
						<a
							data-gsap-element="stagger"
							href="{{ $social['link'] }}"
							target="_blank"
							rel="noopener noreferrer"
							class="block rounded-full transition-transform duration-300 hover:scale-110">
							<img
								class=""
								src="{{ $social['image']['url'] }}"
								@if (!empty($social['image']['width'])) width="{{ $social['image']['width'] }}" @endif
								@if (!empty($social['image']['height'])) height="{{ $social['image']['height'] }}" @endif
								alt="{{ $social['image']['alt'] ?: 'Social media' }}"
								loading="lazy"
								decoding="async">
						</a>
						@endif
					@endforeach
				</div>
				@endif
			</div>

			<div data-gsap-element="form" class="relative">
				{{-- „wiszące” zdjęcie: na mobile nad tytułem, od lg po prawej stronie tytułu --}}
				<x-face-ring :image="$g_contact_2['face'] ?? null" :name="$g_contact_2['face_name'] ?? null" class="relative mb-8 ml-3 size-16 text-primary lg:absolute lg:-right-12 lg:-top-20 lg:m-0 lg:size-24" />

				<h4 class="!text-primary mb-4">{!! $g_contact_2['title'] !!}</h4>
				<p class="block pb-8">{!! $g_contact_2['text'] !!}</p>
				{!! do_shortcode($g_contact_2['shortcode']) !!}
			</div>
		</div>
	</div>

</section>

@endif
