<!--- pillars preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Numerowane karty</div>
			<span class="acf-preview__slug">acf/pillars</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_pillars['subheader'] ?? null,
			'header' => trim(($g_pillars['header'] ?? '') . ' ' . ($g_pillars['header_accent'] ?? '')),
			'html' => $g_pillars['text'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_pillars ?? [],
			'previewLabel' => 'Karty',
		])
	</div>
</div>
