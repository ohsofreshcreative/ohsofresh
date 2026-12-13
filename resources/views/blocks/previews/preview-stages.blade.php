<!--- stages preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Etapy współpracy</div>
			<span class="acf-preview__slug">acf/stages</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_stages['subheader'] ?? null,
			'header' => trim(($g_stages['header'] ?? '') . ' ' . ($g_stages['header_accent'] ?? '')),
			'html' => $g_stages['text'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_stages ?? [],
			'previewLabel' => 'Etapy',
			'previewTitleKey' => 'header',
		])
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_destination['subheader'] ?? null,
			'header' => $g_destination['header'] ?? null,
			'html' => $g_destination['text'] ?? null,
			'buttons' => [$g_destination['button'] ?? null],
			'image' => $g_destination['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>
