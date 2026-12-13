<!--- mission preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Nasza misja</div>
			<span class="acf-preview__slug">acf/mission</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_mission['header'] ?? null,
			'html' => $g_mission['txt'] ?? null,
			'buttons' => [$g_mission['button'] ?? null],
			'image' => $g_mission['image'] ?? null,
		]])
	</div>
</div>
