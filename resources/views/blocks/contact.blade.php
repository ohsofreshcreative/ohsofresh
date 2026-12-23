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

		<div class="relative grid grid-cols-1 lg:grid-cols-2 items-start gap-10 z-10">
			<div class="__content">
				@if (!empty($g_contact_1['header']))
				<h2 data-gsap-element="header" class="text-h4 max-w-lg text-white m-title">{!! $g_contact_1['header'] !!}</h2>
				@endif

				@if (!empty($g_contact_3['r_steps']))
				<div class="__steps mt-8">
					@if (!empty($g_contact_3['header']))
					<x-eyebrow data-gsap-element="header" class="mb-6">{{ $g_contact_3['header'] }}</x-eyebrow>
					@endif

					<ol class="grid max-w-lg gap-5">
						@foreach ($g_contact_3['r_steps'] as $step)
						<li data-gsap-element="stagger" class="__step relative flex gap-4">
							<span class="__num relative z-1 flex size-7 shrink-0 items-center justify-center rounded-full border border-primary bg-page text-xs font-semibold text-primary" aria-hidden="true">{{ $loop->iteration }}</span>
							<div class="pt-0.5 text-sm">
								@if (!empty($step['header']))
								<strong class="block text-white">{{ $step['header'] }}</strong>
								@endif
								@if (!empty($step['text']))
								<div class="__txt text-white/60">{!! $step['text'] !!}</div>
								@endif
							</div>
						</li>
						@endforeach
					</ol>
				</div>
				@endif

				@if (!empty($g_contact_1['phone']) || !empty($g_contact_1['mail']))
				<div class="__direct mt-10 max-w-lg border-t border-white/15 pt-10">
					@if (!empty($g_contact_1['call']))
					<div data-gsap-element="txt" class="mb-5 font-header text-lg font-semibold text-white">{{ $g_contact_1['call'] }}</div>
					@endif

					<div class="flex flex-wrap gap-x-10 gap-y-4">
						@if (!empty($g_contact_1['phone']))
						<a data-gsap-element="txt" class="__phone flex items-center !text-white hover:!text-primary-200 !text-lg w-max" href="tel:{{ $g_contact_1['phone'] }}">{{ $g_contact_1['phone'] }}</a>
						@endif
						@if (!empty($g_contact_1['mail']))
						<a data-gsap-element="txt" class="__mail flex items-center !text-white hover:!text-primary-200 !text-lg w-max" href="mailto:{{ $g_contact_1['mail'] }}">{{ $g_contact_1['mail'] }}</a>
						@endif
					</div>
				</div>
				@endif
			</div>

			<div data-gsap-element="form" class="relative">
				{{-- „wiszące” zdjęcie: na mobile nad tytułem, od lg po prawej stronie tytułu --}}
				<x-face-ring :image="$g_contact_2['face'] ?? null" :name="$g_contact_2['face_name'] ?? null" class="relative mb-8 ml-3 size-16 text-primary lg:absolute lg:-right-12 lg:-top-20 lg:m-0 lg:size-24" />

				<h4 class="!text-primary mb-6">{!! $g_contact_2['title'] !!}</h4>
				@if (!empty($g_contact_2['text']))
				<p class="block pb-8">{!! $g_contact_2['text'] !!}</p>
				@endif
				{!! do_shortcode($g_contact_2['shortcode']) !!}
			</div>
		</div>

		@if (!empty($g_contact_1['address']) || !empty($g_contact_1['company']))
		<div class="__company relative z-10 mt-20 border-t border-white/15 pt-12 lg:mt-28">
			<div class="grid grid-cols-1 gap-8 text-white sm:grid-cols-2 lg:grid-cols-3 lg:items-center lg:gap-0">
				@php($companyLogo = $logo_footer ?: $logo)
				@if (!empty($companyLogo['url']))
				<div data-gsap-element="stagger" class="sm:col-span-2 lg:col-span-1 lg:pr-10">
					<img
						class="h-12 w-auto"
						src="{{ $companyLogo['url'] }}"
						@if (!empty($companyLogo['width'])) width="{{ $companyLogo['width'] }}" @endif
						@if (!empty($companyLogo['height'])) height="{{ $companyLogo['height'] }}" @endif
						alt="{{ $companyLogo['alt'] ?: get_bloginfo('name') }}"
						loading="lazy"
						decoding="async">
				</div>
				@endif

				@if (!empty($g_contact_1['address']))
				<div data-gsap-element="stagger" class="__col lg:border-l lg:border-white/15 lg:pl-10">{!! $g_contact_1['address'] !!}</div>
				@endif

				@if (!empty($g_contact_1['company']))
				<div data-gsap-element="stagger" class="__col sm:border-l sm:border-white/15 sm:pl-8 lg:pl-10">{!! $g_contact_1['company'] !!}</div>
				@endif
			</div>
		</div>
		@endif
	</div>

</section>

@endif
