<!--- jobs preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Jobs</div>
			<span class="acf-preview__slug">acf/jobs</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_jobs['subheader'] ?? null,
			'header' => $g_jobs['header'] ?? null,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_jobs ?? [],
			'previewLabel' => 'Oferty pracy',
		])
	</div>
</div>
