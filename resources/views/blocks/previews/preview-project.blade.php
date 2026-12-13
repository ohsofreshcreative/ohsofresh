<!--- project preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Projekt</div>
			<span class="acf-preview__slug">acf/project</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_project['header'] ?? null,
			'html' => $g_project['text'] ?? null,
			'image' => $g_project['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_project ?? [],
			'previewLabel' => 'Rezultaty',
		])
	</div>
</div>
