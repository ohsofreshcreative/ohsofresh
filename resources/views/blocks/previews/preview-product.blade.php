<!--- product preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Produkt</div>
			<span class="acf-preview__slug">acf/product</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_product['header'] ?? null,
			'html' => $g_product['text'] ?? null,
			'buttons' => [$g_product['button1'] ?? null, $g_product['button2'] ?? null],
			'image' => $g_product['gallery'][0] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>
