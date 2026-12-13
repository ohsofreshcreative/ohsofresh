<!--- checks preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Tekst oraz zdjęcie + lista</div>
			<span class="acf-preview__slug">acf/checks</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_checks['header'] ?? null,
			'html' => $g_checks['text'] ?? null,
			'buttons' => [$g_checks['button1'] ?? null, $g_checks['button2'] ?? null],
			'image' => $g_checks['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_checks ?? [],
			'previewLabel' => 'Kafelki',
		])
	</div>
</div>
