<!--- solutions preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Rozwiązania</div>
			<span class="acf-preview__slug">acf/solutions</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_solutions['header'] ?? null,
			'text' => $g_solutions['text'] ?? null,
			'buttons' => [$g_solutions['button'] ?? null],
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_solutions ?? [],
			'previewLabel' => 'Kafelki',
		])
	</div>
</div>
