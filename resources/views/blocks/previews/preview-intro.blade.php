<!--- intro preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Hero ze statystykami</div>
			<span class="acf-preview__slug">acf/intro</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_intro['subheader'] ?? null,
			'header' => trim(($g_intro['header'] ?? '') . ' ' . ($g_intro['header_accent'] ?? '')),
			'html' => $g_intro['text'] ?? null,
			'buttons' => [$g_intro['button1'] ?? null, $g_intro['button2'] ?? null],
			'image' => $g_intro['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_intro ?? [],
			'previewLabel' => 'Statystyki',
			'previewTextKey' => 'label',
		])
	</div>
</div>
