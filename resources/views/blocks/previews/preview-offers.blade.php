<!--- offers preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Kafelki oferty</div>
			<span class="acf-preview__slug">acf/offers</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_offers['header'] ?? null,
			'text' => $g_offers['text'] ?? null,
			'buttons' => [$g_offers['button'] ?? null],
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_offers ?? [],
			'previewLabel' => 'Kafelki',
		])
	</div>
</div>
