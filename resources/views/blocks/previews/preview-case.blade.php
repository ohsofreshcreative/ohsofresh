<!--- case preview --->

@php
$case_items = array_filter([
	['title' => $g_case['header1'] ?? null, 'text' => $g_case['text1'] ?? null],
	['title' => $g_case['header2'] ?? null, 'text' => $g_case['text2'] ?? null],
], fn ($item) => filled($item['title']) || filled($item['text']));
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Case</div>
			<span class="acf-preview__slug">acf/case</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_case['header'] ?? null,
			'html' => $g_case['text'] ?? null,
			'image' => $g_case['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $case_items,
			'previewLabel' => 'Sekcje',
		])
	</div>
</div>
