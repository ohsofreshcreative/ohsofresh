<!--- goals preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Cele biznesowe</div>
			<span class="acf-preview__slug">acf/goals</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_goals['subheader'] ?? null,
			'header' => $g_goals['header'] ?? null,
			'html' => $g_goals['text'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_goals ?? [],
			'previewLabel' => 'Cele',
		])
	</div>
</div>
