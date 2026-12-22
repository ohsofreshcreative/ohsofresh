<!--- vision preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Misja i wizja</div>
			<span class="acf-preview__slug">acf/vision</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_vision['subheader'] ?? null,
			'header' => trim(($g_vision['header'] ?? '') . ' ' . ($g_vision['header_accent'] ?? '')),
			'html' => $g_vision['text'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_vision ?? [],
			'previewLabel' => 'Panele',
		])
		@include('partials.block-preview-items', [
			'previewItems' => $r_gains ?? [],
			'previewLabel' => $g_vision['gains_header'] ?? 'Korzyści',
		])
	</div>
</div>
