<!--- scope preview --->

@php
$scope_items = array_map(fn ($tab) => [
	'title' => $tab['title'],
	'text' => implode(', ', array_column($tab['services'], 'title')),
], $tabs ?? []);
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">SCOPE</div>
			<span class="acf-preview__slug">acf/scope</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_scope['header'] ?? null,
			'html' => $g_scope['text'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $scope_items,
			'previewLabel' => 'Zakładki',
		])
	</div>
</div>
