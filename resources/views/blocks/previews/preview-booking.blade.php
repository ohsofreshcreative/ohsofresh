<!--- booking preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Kontakt z obietnicami</div>
			<span class="acf-preview__slug">acf/booking</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_booking['subheader'] ?? null,
			'header' => trim(($g_booking['header'] ?? '') . ' ' . ($g_booking['header_accent'] ?? '')),
			'html' => $g_booking['text'] ?? null,
			'lines' => [$g_booking['form_title'] ?? null, $g_booking['note'] ?? null],
			'image' => $g_booking['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_booking ?? [],
			'previewLabel' => 'Obietnice',
		])
	</div>
</div>
