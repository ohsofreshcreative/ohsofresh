<!--- calc preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Kalkulator strat</div>
			<span class="acf-preview__slug">acf/calc</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_calc['subheader'] ?? null,
			'header' => trim(($g_calc['header'] ?? '') . ' ' . ($g_calc['header_accent'] ?? '')),
			'html' => $g_calc['text'] ?? null,
			'buttons' => [$g_calc['button'] ?? null],
		]])
	</div>
</div>
