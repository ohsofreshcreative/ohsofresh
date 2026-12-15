<!--- profit preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Strona, która zarabia</div>
			<span class="acf-preview__slug">acf/profit</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_profit['subheader'] ?? null,
			'header' => trim(($g_profit['header'] ?? '') . ' ' . ($g_profit['header_accent'] ?? '')),
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_profit ?? [],
			'previewLabel' => 'Liczby',
			'previewTitleKey' => 'number',
			'previewTextKey' => 'note',
		])
	</div>
</div>
