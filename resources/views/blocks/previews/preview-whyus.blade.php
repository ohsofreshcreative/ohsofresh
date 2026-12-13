<!--- whyus preview --->

@php
$whyus_items = array_filter([
	['title' => $tile_1['title'] ?? null, 'image' => $tile_1['icon'] ?? null],
	['title' => $tile_2['header'] ?? null, 'text' => $tile_2['text'] ?? null, 'image' => $tile_2['image'] ?? null],
	['title' => $tile_3['stat'] ?? null, 'text' => $tile_3['label_top'] ?? null],
	['title' => $tile_4['author_name'] ?? null, 'text' => $tile_4['quote'] ?? null],
	['title' => $tile_5['card_title'] ?? null, 'image' => $tile_5['image'] ?? null],
], fn ($item) => count(array_filter($item)) > 0);
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Dlaczego my?</div>
			<span class="acf-preview__slug">acf/whyus</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-items', [
			'previewItems' => $whyus_items,
			'previewLabel' => 'Kafelki',
		])
	</div>
</div>
