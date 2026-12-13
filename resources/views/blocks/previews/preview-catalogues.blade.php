<!--- catalogues preview --->

@php
$catalogue_groups = array_map(fn ($group) => [
	'title' => $group['group_title'] ?? null,
	'text' => 'Katalogi: ' . count($group['group_items'] ?: []),
], $r_catalogues ?: []);
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Katalogi</div>
			<span class="acf-preview__slug">acf/catalogues</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $catalogues_header ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $catalogue_groups,
			'previewLabel' => 'Grupy katalogów',
		])
	</div>
</div>
