<!--- match preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Dopasowanie</div>
			<span class="acf-preview__slug">acf/match</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_match['subheader'] ?? null,
			'header' => trim(($g_match['header'] ?? '') . ' ' . ($g_match['header_accent'] ?? '')),
			'html' => $g_match['text'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_match ?? [],
			'previewLabel' => 'Sytuacje',
			'previewTitleKey' => 'header',
		])
	</div>
</div>
