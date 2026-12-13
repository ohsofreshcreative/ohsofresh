<!--- compare preview --->

@php
$compare_items = array_map(fn ($item) => [
	'title' => $item['header'] ?? null,
	'text' => implode(' → ', array_filter([$item['minus'] ?? null, $item['plus'] ?? null])),
], $r_compare ?: []);
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Porównanie przed / po</div>
			<span class="acf-preview__slug">acf/compare</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_compare['subheader'] ?? null,
			'header' => $g_compare['header'] ?? null,
			'html' => $g_compare['text'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $compare_items,
			'previewLabel' => 'Obszary',
		])
	</div>
</div>
