<!--- timeline preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Oś czasu</div>
			<span class="acf-preview__slug">acf/timeline</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_timeline['subheader'] ?? null,
			'header' => $g_timeline['header'] ?? null,
			'html' => $g_timeline['text'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_timeline ?? [],
			'previewLabel' => 'Kroki',
		])
	</div>
</div>
