<!--- statement preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Hasło ze szkłem</div>
			<span class="acf-preview__slug">acf/statement</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_statement['subheader'] ?? null,
			'header' => trim(($g_statement['header'] ?? '') . ' ' . ($g_statement['header_accent'] ?? '')),
			'image' => $g_statement['image'] ?? null,
			'html' => $g_statement['text'] ?? null,
			'buttons' => [$g_statement['button'] ?? null],
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_statement ?? [],
			'previewLabel' => 'Punkty',
			'previewTextKey' => 'note',
		])
	</div>
</div>
